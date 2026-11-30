<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketMessage;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TicketChatController extends Controller
{
    /**
     * Memeriksa apakah pengguna berhak mengakses chat tiket.
     */
    private function authorizeChatAccess(Ticket $ticket): void
    {
        $user = auth()->user();

        // User hanya boleh mengakses tiket miliknya.
        if (
            (int) $user->role_id === 1 &&
            (int) $ticket->user_id === (int) $user->id
        ) {
            return;
        }

        // IT Support hanya boleh mengakses tiket
        // yang ditugaskan kepadanya.
        if (
            (int) $user->role_id === 2 &&
            (int) $ticket->assigned_to === (int) $user->id
        ) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke chat tiket ini.');
    }

    /**
     * Mengambil pesan chat berdasarkan tiket.
     */
    public function index(Ticket $ticket): JsonResponse
    {
        $this->authorizeChatAccess($ticket);

        // Chat tersedia untuk dibaca pada status berikut.
        if (!in_array($ticket->status, [
            'in_progress',
            'waiting',
            'resolved',
        ])) {
            abort(403, 'Chat tidak tersedia untuk tiket ini.');
        }

        $messages = TicketMessage::with('user:id,name')
            ->where('ticket_id', $ticket->id)
            ->orderBy('id', 'asc')
            ->get()
            ->map(function ($message) {
                return [
                    'id' => $message->id,
                    'user_id' => $message->user_id,
                    'sender_name' => $message->user->name,
                    'message' => $message->message,
                    'created_at' => $message->created_at
                        ? $message->created_at->format('d/m/Y H:i')
                        : null,
                    'is_mine' => (int) $message->user_id
                        === (int) auth()->id(),
                ];
            });

        return response()->json([
            'messages' => $messages,
        ]);
    }

    /**
     * Mengirim pesan baru.
     */
    public function store(
        Request $request,
        Ticket $ticket
    ): JsonResponse {
        $this->authorizeChatAccess($ticket);

        // Hanya tiket yang sedang ditangani
        // atau menunggu informasi yang boleh menerima pesan.
        if (!in_array($ticket->status, [
            'in_progress',
            'waiting',
        ])) {
            abort(403, 'Tiket ini tidak dapat menerima pesan baru.');
        }

        $validated = $request->validate([
            'message' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $message = TicketMessage::create([
            'ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
        ]);

        $message->load('user:id,name');

        return response()->json([
            'success' => true,
            'message' => [
                'id' => $message->id,
                'user_id' => $message->user_id,
                'sender_name' => $message->user->name,
                'message' => $message->message,
                'created_at' => $message->created_at
                    ? $message->created_at->format('d/m/Y H:i')
                    : null,
                'is_mine' => true,
            ],
        ], 201);
    }
}
