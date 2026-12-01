<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Chat;
use App\Models\User;

class ChatController extends Controller
{
    // ===== CUSTOMER =====
    public function customerIndex()
    {
        $customerId = auth()->id();

        $pesan = Chat::where('customer_id', $customerId)->orderBy('id')->get();

        Chat::where('customer_id', $customerId)
            ->where('sender', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return view('chat.index', compact('pesan'));
    }

    public function customerSend(Request $request)
    {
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

    public function customerFetch(Request $request)
    {
        $customerId = auth()->id();

        $pesan = Chat::where('customer_id', $customerId)
            ->when($request->after, fn ($q, $after) => $q->where('id', '>', $after))
            ->orderBy('id')
            ->get();

        Chat::where('customer_id', $customerId)
            ->where('sender', 'admin')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($pesan);
    }

    // ===== ADMIN =====
    public function adminIndex(User $customer = null)
    {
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

            Chat::where('customer_id', $customer->id)
                ->where('sender', 'customer')
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('admin.chat.index', compact('daftarPelanggan', 'pesan', 'customer'));
    }

    public function adminSend(Request $request, User $customer)
    {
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
        $pesan = Chat::where('customer_id', $customer->id)
            ->when($request->after, fn ($q, $after) => $q->where('id', '>', $after))
            ->orderBy('id')
            ->get();

        Chat::where('customer_id', $customer->id)
            ->where('sender', 'customer')
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json($pesan);
    }
}