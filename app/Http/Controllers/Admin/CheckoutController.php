<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Produk;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Midtrans\Config;
use Midtrans\Notification;
use Midtrans\Snap;

class CheckoutController extends Controller
{

    private const PENGIRIMAN = [
        'reguler' => ['harga' => 15000],
        'express' => ['harga' => 30000],
    ];

    public function __construct()
    {
        Config::$serverKey    = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized  = config('midtrans.is_sanitized');
        Config::$is3ds        = config('midtrans.is_3ds');
    }

    public function index()
    {
        $items = $this->ambilItemKeranjang();

        if ($items->isEmpty()) {
            return redirect()->route('keranjang.index');
        }

        $promo    = session('promo');
        $subtotal = $this->hitungSubtotal($items);
        $diskon   = $this->hitungDiskon($subtotal);
        $ongkir   = self::PENGIRIMAN['reguler']['harga'];

        return view('checkout.index', [
            'user'            => auth()->user(),
            'items'           => $items,
            'promo'           => $promo,
            'opsiPengiriman'  => self::PENGIRIMAN,
            'subtotal'        => $subtotal,
            'ongkir'          => $ongkir,
            'diskon'          => $diskon,
            'total'           => max($subtotal + $ongkir - $diskon, 0),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'nama'       => ['required', 'string', 'max:100'],
            'telepon'    => ['required', 'string', 'regex:/^[0-9+\-\s]{8,16}$/'],
            'alamat'     => ['required', 'string', 'max:255'],
            'kota'       => ['required', 'string', 'max:100'],
            'kode_pos'   => ['required', 'digits:5'],
            'pengiriman' => ['required', 'in:' . implode(',', array_keys(self::PENGIRIMAN))],
        ]);

        $items = $this->ambilItemKeranjang();

        if ($items->isEmpty()) {
            return response()->json(['message' => 'Keranjang kosong.'], 409);
        }

        $subtotal = $this->hitungSubtotal($items);
        $diskon   = $this->hitungDiskon($subtotal);
        $ongkir   = self::PENGIRIMAN[$data['pengiriman']]['harga'];
        $total    = max($subtotal + $ongkir - $diskon, 0);

        try {
            $order = DB::transaction(function () use ($data, $items, $subtotal, $diskon, $ongkir, $total) {
                $order = Order::create([
                    'kode'              => 'AF-' . now()->format('ymd') . '-' . Str::upper(Str::random(6)),
                    'user_id'           => auth()->id(),
                    'nama'              => $data['nama'],
                    'telepon'           => $data['telepon'],
                    'alamat'            => $data['alamat'],
                    'kota'              => $data['kota'],
                    'kode_pos'          => $data['kode_pos'],
                    'metode_pengiriman' => $data['pengiriman'],
                    'kode_promo'        => session('promo.kode'),
                    'subtotal'          => $subtotal,
                    'ongkir'            => $ongkir,
                    'diskon'            => $diskon,
                    'total'             => $total,
                    'status'            => Order::STATUS_PENDING,
                ]);

                foreach ($items as $item) {
                    $order->items()->create([
                        'produk_id' => $item['produk']->id,
                        'nama'      => $item['produk']->nama,
                        'harga'     => $item['produk']->harga,
                        'qty'       => $item['qty'],
                    ]);
                }

                return $order;
            });

            $itemDetails = $order->items->map(fn ($i) => [
                'id'       => (string) $i->produk_id,
                'price'    => (int) $i->harga,
                'quantity' => (int) $i->qty,
                'name'     => Str::limit($i->nama, 50, ''),
            ])->all();

            $itemDetails[] = [
                'id' => 'ONGKIR', 'price' => (int) $ongkir, 'quantity' => 1,
                'name' => 'Biaya Pengiriman ' . ucfirst($data['pengiriman']),
            ];

            if ($diskon > 0) {
                $itemDetails[] = [
                    'id' => 'PROMO', 'price' => -1 * (int) $diskon, 'quantity' => 1,
                    'name' => 'Diskon Promo',
                ];
            }

            $snapToken = Snap::getSnapToken([
                'transaction_details' => [
                    'order_id'     => $order->kode,
                    'gross_amount' => (int) $total,
                ],
                'item_details'     => $itemDetails,
                'customer_details' => [
                    'first_name'       => $data['nama'],
                    'email'            => auth()->user()->email,
                    'phone'            => $data['telepon'],
                    'shipping_address' => [
                        'first_name'   => $data['nama'],
                        'phone'        => $data['telepon'],
                        'address'      => $data['alamat'],
                        'city'         => $data['kota'],
                        'postal_code'  => $data['kode_pos'],
                        'country_code' => 'IDN',
                    ],
                ],
                'callbacks' => [
                    'finish' => route('checkout.selesai', $order),
                ],
            ]);

            $order->update(['snap_token' => $snapToken]);

            return response()->json([
                'snap_token' => $snapToken,
                'order_kode' => $order->kode,
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout gagal: ' . $e->getMessage(), ['user_id' => auth()->id()]);

            return response()->json(['message' => 'Gagal membuat transaksi.'], 500);
        }
    }

    public function selesai(Order $order)
    {
        abort_unless($order->user_id === auth()->id(), 403);

        if ($order->status !== Order::STATUS_FAILED) {
            session()->forget(['keranjang', 'promo']);
        }

        return view('checkout.selesai', ['order' => $order->load('items')]);
    }

    public function notification(Request $request)
    {
        try {

            $notif = new Notification();
        } catch (\Throwable $e) {
            Log::warning('Notifikasi Midtrans tidak valid: ' . $e->getMessage());

            return response()->json(['message' => 'invalid'], 400);
        }

        $order = Order::where('kode', $notif->order_id)->first();

        if (! $order) {
            return response()->json(['message' => 'order not found'], 404);
        }

        if ((int) $notif->gross_amount !== (int) $order->total) {
            Log::warning("Nominal tidak cocok untuk {$order->kode}");

            return response()->json(['message' => 'amount mismatch'], 400);
        }

        if ($order->status === Order::STATUS_PAID) {
            return response()->json(['message' => 'ok']);
        }

        $status = match ($notif->transaction_status) {
            'capture'    => ($notif->fraud_status ?? 'accept') === 'accept'
                                ? Order::STATUS_PAID : Order::STATUS_PENDING,
            'settlement' => Order::STATUS_PAID,
            'pending'    => Order::STATUS_PENDING,
            'deny'       => Order::STATUS_FAILED,
            'cancel'     => Order::STATUS_CANCELLED,
            'expire'     => Order::STATUS_EXPIRED,
            default      => $order->status,
        };

        $order->update([
            'status'       => $status,
            'payment_type' => $notif->payment_type ?? $order->payment_type,
            'paid_at'      => $status === Order::STATUS_PAID ? now() : $order->paid_at,
        ]);

        return response()->json(['message' => 'ok']);
    }

    private function ambilItemKeranjang()
    {
        $keranjang = collect(session('keranjang', []));

        if ($keranjang->isEmpty()) {
            return collect();
        }

        $produk = Produk::whereIn('id', $keranjang->keys())->get()->keyBy('id');

        return $keranjang->map(function ($v, $id) use ($produk) {
            if (! $produk->has($id)) {
                return null;
            }

            return [
                'produk' => $produk[$id],
                'qty'    => max((int) (is_array($v) ? ($v['qty'] ?? 1) : $v), 1),
            ];
        })->filter()->values();
    }

    private function hitungSubtotal($items): int
    {
        return (int) $items->sum(fn ($i) => $i['produk']->harga * $i['qty']);
    }

    private function hitungDiskon(int $subtotal): int
    {
        return min((int) session('promo.diskon', 0), $subtotal);
    }
}