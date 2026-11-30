<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\MaintenanceSchedule;
use App\Models\TicketHandlingHistory;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ITSupportController extends Controller
{
    // ==========================================
    // DASHBOARD
    // ==========================================

    public function dashboard()
    {
        // ==========================================
        // STATISTIK TIKET AKTIF
        // ==========================================

        $totalTickets = Ticket::whereIn('status', [
            'open',
            'assigned',
            'in_progress',
        ])->count();


        // ==========================================
        // TIKET BARU
        // ==========================================

        $openTickets = Ticket::where(
            'status',
            'open'
        )->count();


        // ==========================================
        // TIKET SEDANG DIPROSES
        // HANYA IN_PROGRESS BIASA
        // BUKAN PERBAIKAN ULANG
        // ==========================================

        $inProgressTickets = Ticket::where(
            'status',
            'in_progress'
        )
        ->whereNull('reopen_reason')
        ->count();


        // ==========================================
        // TIKET SELESAI
        // HANYA YANG SELESAI DALAM 24 JAM TERAKHIR
        // ==========================================

        $resolvedTickets = Ticket::where(
            'status',
            'resolved'
        )
        ->whereNotNull('resolved_at')
        ->where(
            'resolved_at',
            '>=',
            now()->subHours(24)
        )
        ->count();


        // ==========================================
        // TIKET PERBAIKAN ULANG
        // ==========================================

        $reopenedTickets = Ticket::where(
            'status',
            'in_progress'
        )
        ->whereNotNull('reopen_reason')
        ->count();


        // ==========================================
        // TIKET TERBARU / TIKET MASUK
        // HANYA TIKET AKTIF
        // ==========================================

        $latestTickets = Ticket::with([
            'category',
            'user'
        ])
        ->whereIn('status', [
            'open',
            'assigned',
            'in_progress',
        ])
        ->latest()
        ->take(5)
        ->get();


        // ==========================================
        // JADWAL MAINTENANCE
        // ==========================================

        $maintenanceSchedules = MaintenanceSchedule::with([
            'asset',
            'office'
        ])
        ->latest('scheduled_date')
        ->take(10)
        ->get();


        // ==========================================
        // TAMPILKAN DASHBOARD
        // ==========================================

        return view(
            'it-support.dashboard',
             compact(
                'totalTickets',
                'openTickets',
                'inProgressTickets',
                'resolvedTickets',
                'reopenedTickets',
                'latestTickets',
                'maintenanceSchedules'
            )
        );
    }


    // ==========================================
    // SEMUA TIKET AKTIF
    // ==========================================


    public function tickets(Request $request)
    {
        // MENENTUKAN FILTER PERIODE
        $period = $request->query('period', 'today');

        if (!in_array($period, ['today', 'this_week', 'month', 'all'])) {
            $period = 'today';
        }

        // MENENTUKAN BULAN YANG DIPILIH
        $selectedMonth = now()->startOfMonth();

        if ($period === 'month') {

            $requestedMonth = $request->query('month');

            if (
                $requestedMonth &&
                preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $requestedMonth)
            ) {
                $selectedMonth = Carbon::parse(
                    $requestedMonth . '-01'
                )->startOfMonth();
            }

            // Tidak boleh memilih bulan masa depan
            if ($selectedMonth->greaterThan(now()->startOfMonth())) {
                $selectedMonth = now()->startOfMonth();
            }
        }

        // MENENTUKAN BATAS TANGGAL
        if ($period === 'today') {

            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();

        } elseif ($period === 'this_week') {

            // Senin sampai Jumat
            $startDate = now()->startOfWeek(Carbon::MONDAY);

            $endDate = $startDate->copy()
                ->addDays(4)
                ->endOfDay();

        } elseif ($period === 'month') {

            $startDate = $selectedMonth->copy()->startOfMonth();
            $endDate = $selectedMonth->copy()->endOfMonth();
        }

        // ANTREAN 1: MENUNGGU PENILAIAN PRIORITAS
        // Tidak dibatasi tanggal
        $pendingPriorityTickets = Ticket::with([
            'category',
            'user',
        ])
            ->where('status', 'open')
            ->whereNull('priority')
            ->orderBy('created_at', 'asc')
            ->get();

        // ANTREAN 2: BERDASARKAN PRIORITAS
        // Tidak dibatasi tanggal
        $priorityQueueTickets = Ticket::with([
            'category',
            'user',
        ])
            ->whereNotNull('priority')
            ->whereIn('status', ['open', 'assigned'])
            ->orderByRaw("
                CASE priority
                    WHEN 'critical' THEN 1
                    WHEN 'high' THEN 2
                    WHEN 'medium' THEN 3
                    WHEN 'low' THEN 4
                    ELSE 5
                END
            ")
            ->orderBy('created_at', 'asc')
            ->get();

        // ANTREAN 3: SEDANG DIKERJAKAN
        // Mengikuti filter periode
        $inProgressQuery = Ticket::with([
            'category',
            'user',
        ])
            ->where('status', 'in_progress');

        // Jika bukan Semua Periode, terapkan batas tanggal
        if ($period !== 'all') {
            $inProgressQuery->whereBetween('created_at', [
                $startDate,
                $endDate,
            ]);
        }

        $inProgressTickets = $inProgressQuery
            ->orderBy('created_at', 'asc')
            ->get();

        // INFORMASI NAVIGASI BULAN
        $monthLabel = ucfirst(
            $selectedMonth->locale('id')->translatedFormat('F Y')
        );

        $monthValue = $selectedMonth->format('Y-m');

        $previousMonth = $selectedMonth->copy()
            ->subMonth()
            ->format('Y-m');

        $nextMonth = $selectedMonth->copy()
            ->addMonth()
            ->format('Y-m');

        $canGoNextMonth = $selectedMonth->lessThan(
            now()->startOfMonth()
        );

        return view('it-support.tickets.index', compact(
            'pendingPriorityTickets',
            'priorityQueueTickets',
            'inProgressTickets',
            'period',
            'monthLabel',
            'monthValue',
            'previousMonth',
            'nextMonth',
            'canGoNextMonth'
        ));
    }



    public function history(Request $request)
    {
        // MENENTUKAN FILTER PERIODE
        $period = $request->query('period', 'today');

        if (!in_array($period, ['today', 'this_week', 'month', 'all'])) {
            $period = 'today';
        }

        // MENENTUKAN BULAN YANG DIPILIH
        $selectedMonth = now()->startOfMonth();

        if ($period === 'month') {

            $requestedMonth = $request->query('month');

            if (
                $requestedMonth &&
                preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $requestedMonth)
            ) {
                $selectedMonth = Carbon::parse(
                    $requestedMonth . '-01'
                )->startOfMonth();
            }

            // Tidak boleh memilih bulan masa depan
            if ($selectedMonth->greaterThan(now()->startOfMonth())) {
                $selectedMonth = now()->startOfMonth();
            }
        }

        // MENENTUKAN BATAS TANGGAL
        if ($period === 'today') {

            $startDate = now()->startOfDay();
            $endDate = now()->endOfDay();

        } elseif ($period === 'this_week') {

            // Senin sampai Jumat
            $startDate = now()->startOfWeek(Carbon::MONDAY);

            $endDate = $startDate->copy()
                ->addDays(4)
                ->endOfDay();

        } elseif ($period === 'month') {

            $startDate = $selectedMonth->copy()->startOfMonth();
            $endDate = $selectedMonth->copy()->endOfMonth();
        }

        // RIWAYAT TIKET
        // Hanya status resolved dan closed
        // Mengikuti filter periode
        $ticketsQuery = Ticket::with([
            'category',
            'user',
        ])
            ->whereIn('status', [
                'resolved',
                'closed',
            ]);

        // Jika bukan Semua Periode, terapkan batas tanggal
        if ($period !== 'all') {
            $ticketsQuery->whereBetween('created_at', [
                $startDate,
                $endDate,
            ]);
        }

        $tickets = $ticketsQuery
            ->latest()
            ->get();

        // INFORMASI NAVIGASI BULAN
        $monthLabel = ucfirst(
            $selectedMonth->locale('id')->translatedFormat('F Y')
        );

        $monthValue = $selectedMonth->format('Y-m');

        $previousMonth = $selectedMonth->copy()
            ->subMonth()
            ->format('Y-m');

        $nextMonth = $selectedMonth->copy()
            ->addMonth()
            ->format('Y-m');

        $canGoNextMonth = $selectedMonth->lessThan(
            now()->startOfMonth()
        );

        return view(
            'it-support.tickets.history',
            compact(
                'tickets',
                'period',
                'monthLabel',
                'monthValue',
                'previousMonth',
                'nextMonth',
                'canGoNextMonth'
            )
        );
    }


    // ==========================================
    // DETAIL TIKET
    // ==========================================

    public function show(Ticket $ticket)
    {
        $ticket->load([
            'category',
            'user',
            'office',
            'department',
            'asset'
        ]);


        return view(
            'it-support.tickets.show',
            compact('ticket')
        );
    }


    // ==========================================
    // AMBIL TIKET
    // ==========================================

  public function take(Ticket $ticket)
    {
        $result = DB::transaction(function () use ($ticket) {
            $lockedTicket = Ticket::whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTicket->status !== 'open') {
                return [
                    'success' => false,
                    'message' => 'Tiket ini sudah tidak tersedia untuk diambil.',
                ];
            }

            if ($lockedTicket->priority === null) {
                return [
                    'success' => false,
                    'message' => 'Tentukan prioritas tiket terlebih dahulu.',
                ];
            }

            if (
                $lockedTicket->assigned_to !== null &&
                (int) $lockedTicket->assigned_to !== (int) auth()->id()
            ) {
                return [
                    'success' => false,
                    'message' => 'Tiket ini sudah ditugaskan kepada IT Support lain.',
                ];
            }

            $lockedTicket->update([
                'assigned_to' => auth()->id(),
                'status' => 'assigned',
                'assigned_at' => $lockedTicket->assigned_at ?? now(),
            ]);

            return [
                'success' => true,
                'message' => 'Tiket berhasil diambil.',
            ];
        });

        return redirect()
            ->route('it-support.tickets.show', $ticket)
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }

    // ==========================================
    // MULAI MENANGANI TIKET
    // ==========================================


    public function start(Ticket $ticket)
    {
        $result = DB::transaction(function () use ($ticket) {
            $lockedTicket = Ticket::whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! in_array($lockedTicket->status, ['open', 'assigned'])) {
                return [
                    'success' => false,
                    'message' => 'Tiket ini tidak dapat dimulai.',
                ];
            }

            if ($lockedTicket->priority === null) {
                return [
                    'success' => false,
                    'message' => 'Tentukan prioritas tiket terlebih dahulu.',
                ];
            }

            if (
                $lockedTicket->assigned_to !== null &&
                (int) $lockedTicket->assigned_to !== (int) auth()->id()
            ) {
                return [
                    'success' => false,
                    'message' => 'Tiket ini sudah ditugaskan kepada IT Support lain.',
                ];
            }

            $lockedTicket->update([
                'assigned_to' => auth()->id(),
                'assigned_at' => $lockedTicket->assigned_at ?? now(),
                'status' => 'in_progress',
            ]);

            return [
                'success' => true,
                'message' => 'Tiket berhasil mulai ditangani.',
            ];
        });

        return redirect()
            ->route('it-support.tickets')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }
    // ==========================================
    // UBAH METODE PENANGANAN TIKET
    // ==========================================

    public function changeHandlingMethod(Request $request, Ticket $ticket)
    {
        $request->validate([
            'handling_method' => 'required|in:in_person,remote',
        ]);

        // Pastikan tiket ditangani oleh IT Support yang sedang login
        if ($ticket->assigned_to !== auth()->id()) {
            return back()->with(
                'error',
                'Anda tidak memiliki akses untuk mengubah metode penanganan tiket ini.'
            );
        }

        // Tiket yang sudah selesai atau ditutup tidak dapat diubah
        if (in_array($ticket->status, ['resolved', 'closed'])) {
            return back()->with(
                'error',
                'Metode penanganan tidak dapat diubah karena tiket sudah selesai.'
            );
        }

        if (!in_array($ticket->status, ['assigned', 'in_progress', 'waiting'])) {
            return back()->with(
                'error',
                'Status tiket tidak memungkinkan perubahan metode penanganan.'
            );
        }

        $newMethod = $request->handling_method;

        // Tidak perlu menyimpan perubahan jika metodenya sama
        if ($ticket->handling_method === $newMethod) {
            return back()->with(
                'info',
                'Metode penanganan tiket tidak mengalami perubahan.'
            );
        }

        DB::transaction(function () use ($ticket, $newMethod) {

            $currentTicket = Ticket::whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousMethod = $currentTicket->handling_method;
            $previousStatus = $currentTicket->status;

            // Jika tiket sedang menunggu informasi User,
            // ambil status sebelum tiket masuk status waiting.
            $resumeStatus = $previousStatus;

            if ($previousStatus === 'waiting') {
                $previousHistory = TicketHandlingHistory::where(
                    'ticket_id',
                    $currentTicket->id
                )
                    ->where('new_status', 'waiting')
                    ->latest()
                    ->first();

                $resumeStatus = $previousHistory?->resume_status
                    ?? 'assigned';
            }

            $newStatus = $resumeStatus;

            // Jika metode diubah menjadi Remote,
            // periksa apakah informasi Remote sudah tersedia.
            if ($newMethod === 'remote') {

                $remoteInformationIncomplete =
                    blank($currentTicket->remote_application) ||
                    blank($currentTicket->remote_address) ||
                    blank($currentTicket->remote_password);

                if ($remoteInformationIncomplete) {
                    $newStatus = 'waiting';
                }
            }

            // Simpan perubahan metode dan status tiket
            $currentTicket->update([
                'handling_method' => $newMethod,
                'status' => $newStatus,
            ]);

            // Catat riwayat perubahan metode
            TicketHandlingHistory::create([
                'ticket_id' => $currentTicket->id,
                'previous_method' => $previousMethod,
                'new_method' => $newMethod,
                'previous_status' => $previousStatus,
                'new_status' => $newStatus,
                'resume_status' => $resumeStatus,
                'changed_by' => auth()->id(),
            ]);
        });

        return redirect()
            ->route('it-support.tickets.show', $ticket)
            ->with(
                'success',
                $newMethod === 'remote'
                    ? 'Metode penanganan berhasil diubah menjadi Remote.'
                    : 'Metode penanganan berhasil diubah menjadi Offline.'
            );
    }

    // ==========================================
    // SELESAIKAN TIKET
    // ==========================================

    public function resolve(
        Request $request,
        Ticket $ticket
    ) {
        if ($ticket->assigned_to !== auth()->id()) {

            return redirect()
                ->route(
                    'it-support.tickets.show',
                    $ticket
                )
                ->with(
                    'error',
                    'Anda tidak memiliki akses untuk menyelesaikan tiket ini.'
                );
        }


        if ($ticket->status !== 'in_progress') {

            return redirect()
                ->route(
                    'it-support.tickets.show',
                    $ticket
                )
                ->with(
                    'error',
                    'Tiket belum dalam proses.'
                );
        }


        $request->validate([
            'resolution_notes' => 'required|string',

            'evidence' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png,pdf',
                'max:2048',
            ],
        ]);


        $evidencePath = $request
            ->file('evidence')
            ->store(
                'evidence',
                'public'
            );


        $ticket->update([
            'resolution_notes' => $request->resolution_notes,
            'evidence' => $evidencePath,
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);


        return redirect()
            ->route(
                'it-support.tickets.show',
                $ticket
            )
            ->with(
                'success',
                'Tiket berhasil diselesaikan.'
            );
    }


    // ==========================================
    // TENTUKAN PRIORITAS TIKET
    // ==========================================


    public function setPriority(Request $request, Ticket $ticket)
    {
        if (
            $ticket->status !== 'open'
            || $ticket->assigned_to !== null
            || $ticket->priority !== null
        )
        {
        return redirect()
            ->route('it-support.tickets')
            ->with('error', 'Tiket ini sudah dinilai atau tidak dapat dinilai lagi.');
        }

        $request->validate([
            'priority' => ['required', 'in:low,medium,high,critical'],
        ]);

         $ticket->update([
            'priority' => $request->priority,
        ]);

        return redirect()
            ->route('it-support.tickets')
            ->with('success', 'Penilaian prioritas berhasil disimpan.');
    }
}
