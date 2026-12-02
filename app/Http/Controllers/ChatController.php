<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    private const ROLE = 'pelanggan';

    // ===== CUSTOMER =====
    public function customerFetch(Request $request)
    {
        $this->pastikanPelanggan();

        $customerId = auth()->id();

        $pesan = Chat::where('customer_id', $customerId)
            ->when($request->after, fn ($q, $after) => $q->where('id', '>', $after))
            ->orderBy('id')
            ->get();

        if ($request->boolean('baca')) {
            $this->tandaiDibaca($customerId, 'admin');
        }

        $unread = Chat::where('customer_id', $customerId)
            ->where('sender', 'admin')
            ->where('is_read', false)
            ->count();

        return response()->json(['pesan' => $pesan, 'unread' => $unread]);
    }

    public function customerSend(Request $request)
    {
        $this->pastikanPelanggan();

        $request->validate(['pesan' => 'required|string|max:1000']);

        $chat = Chat::create([
            'customer_id' => auth()->id(),
            'sender'      => 'customer',
            'pesan'       => $request->pesan,
        ]);

        return $request->expectsJson()
            ? response()->json($chat, 201)
            : back();
    }

    // ===== ADMIN =====
    public function adminIndex(?User $customer = null)
    {
        if ($customer) {
            abort_if($customer->role !== self::ROLE, 404);
        }

        $daftarPelanggan = User::whereHas('chats')
            ->withCount(['chats as unread_count' => fn ($q) =>
                $q->where('sender', 'customer')->where('is_read', false)
            ])
            ->withMax('chats as terakhir', 'created_at')
            ->orderByDesc('terakhir')
            ->get();

        $pesan = collect();

        if ($customer) {
            $pesan = Chat::where('customer_id', $customer->id)->orderBy('id')->get();
            $this->tandaiDibaca($customer->id, 'customer');
        }

        return view('admin.chat.index', compact('daftarPelanggan', 'pesan', 'customer'));
    }

    public function adminSend(Request $request, User $customer)
    {
        abort_if($customer->role !== self::ROLE, 404);

        $request->validate(['pesan' => 'required|string|max:1000']);

        $chat = Chat::create([
            'customer_id' => $customer->id,
            'admin_id'    => auth()->id(),
            'sender'      => 'admin',
            'pesan'       => $request->pesan,
        ]);

        return $request->expectsJson()
            ? response()->json($chat, 201)
            : back();
    }

    public function adminFetch(Request $request, User $customer)
    {
        abort_if($customer->role !== self::ROLE, 404);

        $pesan = Chat::where('customer_id', $customer->id)
            ->when($request->after, fn ($q, $after) => $q->where('id', '>', $after))
            ->orderBy('id')
            ->get();

        $this->tandaiDibaca($customer->id, 'customer');

        return response()->json($pesan);
    }

    // ===== HELPER =====
    private function pastikanPelanggan(): void
    {
        abort_if(auth()->user()->role !== self::ROLE, 403);
    }

    // tandai pesan dari $pengirim di percakapan ini sebagai sudah dibaca
    private function tandaiDibaca(int $customerId, string $pengirim): void
    {
        Chat::where('customer_id', $customerId)
            ->where('sender', $pengirim)
            ->where('is_read', false)
            ->update(['is_read' => true]);
    }
}