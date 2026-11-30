@extends('layouts.user')

@section('title', 'Detail Pengerjaan - IT Helpdesk Gateway')

@section('styles')
<style>
    .top-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        margin-bottom: 20px;
    }

    .back {
        color: #2563eb;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        transition: .2s ease;
    }

    .back:hover {
        transform: translateX(-3px);
    }

    .btn-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #2563eb;
        color: white;
        padding: 10px 16px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        box-shadow: 0 4px 9px rgba(37, 99, 235, .20),
                    0 9px 18px rgba(37, 99, 235, .10);
        transition: .2s ease;
    }

    .btn-create:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 7px 14px rgba(37, 99, 235, .25),
                    0 13px 25px rgba(37, 99, 235, .14);
    }

    .detail-btn {
        display: inline-block;
        background: #dbeafe;
        color: #2563eb;
        padding: 7px 12px;
        border-radius: 7px;
        text-decoration: none;
        font-size: 12px;
        font-weight: bold;
        box-shadow: 0 2px 5px rgba(37, 99, 235, .08),
                    0 5px 10px rgba(37, 99, 235, .05);
        transition: .2s ease;
    }

    .detail-btn:hover {
        background: #bfdbfe;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(37, 99, 235, .12),
                    0 8px 15px rgba(37, 99, 235, .08);
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 7px rgba(0, 0, 0, .03),
                    0 8px 18px rgba(0, 0, 0, .05),
                    0 16px 35px rgba(0, 0, 0, .06),
                    0 25px 55px rgba(37, 99, 235, .07);
        border: 1px solid rgba(229, 231, 235, .8);
    }

    .card h2 {
        font-size: 22px;
        margin-bottom: 6px;
    }

    .description {
        color: #6b7280;
        font-size: 14px;
        margin-bottom: 25px;
        line-height: 1.6;
    }

    .success {
        background: #dcfce7;
        color: #166534;
        padding: 12px 15px;
        border-radius: 7px;
        margin-bottom: 20px;
        font-size: 14px;
        box-shadow: 0 3px 7px rgba(22, 101, 52, .06),
                    0 7px 15px rgba(22, 101, 52, .04);
    }

    .table-wrapper {
        overflow-x: auto;
        border-radius: 9px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .03),
                    0 7px 15px rgba(0, 0, 0, .04),
                    0 14px 28px rgba(0, 0, 0, .035);
    }

    table {
        width: 100%;
        border-collapse: collapse;
        background: white;
    }

    th {
        background: #f8fafc;
        color: #374151;
        font-size: 12px;
        text-align: left;
        padding: 15px 13px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    td {
        padding: 14px 13px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 13px;
        transition: background .2s ease, box-shadow .2s ease;
    }

    tr:hover td {
        background: #f9fafb;
        box-shadow: inset 0 2px 0 rgba(37, 99, 235, .025),
                    inset 0 -2px 0 rgba(37, 99, 235, .025);
    }

    .ticket-number {
        color: #2563eb;
        font-weight: bold;
        text-shadow: 0 1px 2px rgba(37, 99, 235, .08);
        white-space: nowrap;
    }

    .badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .05),
                    0 4px 8px rgba(0, 0, 0, .025);
    }

    .priority-low {
        background: #dcfce7;
        color: #166534;
    }

    .priority-medium {
        background: #fef3c7;
        color: #92400e;
    }

    .priority-high {
        background: #fee2e2;
        color: #991b1b;
    }

    .priority-critical {
        background: #7f1d1d;
        color: white;
        box-shadow: 0 3px 7px rgba(127, 29, 29, .18),
                    0 6px 12px rgba(127, 29, 29, .10);
    }

    .status-open {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-in_progress {
        background: #fef3c7;
        color: #92400e;
    }

    .status-reopen {
        background: #ffedd5;
        color: #c2410c;
    }

    .status-waiting {
        background: #f3e8ff;
        color: #7e22ce;
    }

    .status-resolved {
        background: #dcfce7;
        color: #166534;
    }

    .status-closed {
        background: #e5e7eb;
        color: #374151;
    }

    .empty {
        text-align: center;
        padding: 40px 20px;
        color: #6b7280;
        box-shadow: inset 0 0 20px rgba(0, 0, 0, .015);
    }

    .empty p {
        margin-bottom: 15px;
        line-height: 1.6;
    }

    @media (max-width: 700px) {
        .top-area {
            flex-direction: column;
            align-items: flex-start;
        }

        .card {
            padding: 18px;
        }

        .table-wrapper table {
            min-width: 850px;
        }
    }
</style>
@endsection

@section('content')

    <div class="top-area">

        <a href="{{ route('user.dashboard') }}" class="back">
            ← Kembali ke Dashboard
        </a>

        <a href="{{ route('tickets.create') }}" class="btn-create">
            + Buat Tiket
        </a>

    </div>

    <div class="card">

        <h2>Detail Pengerjaan</h2>

        <p class="description">
            Daftar tiket aktif yang sedang menunggu penanganan atau dalam proses pengerjaan oleh IT Support.
        </p>

        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        @if ($tickets->count() > 0)

            <div class="table-wrapper">

                <table>

                    <thead>
                        <tr>
                            <th>No. Tiket</th>
                            <th>Judul Masalah</th>
                            <th>Kategori</th>
                            <th>Prioritas</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach ($tickets as $ticket)

                            <tr>

                                <td>
                                    <span class="ticket-number">
                                        {{ $ticket->ticket_number }}
                                    </span>
                                </td>

                                <td>
                                    {{ $ticket->subject }}
                                </td>

                                <td>
                                    {{ $ticket->category->name ?? '-' }}
                                </td>

                                <td>
                                    @if ($ticket->priority === 'low')
                                        <span class="badge priority-low">Rendah</span>
                                    @elseif ($ticket->priority === 'medium')
                                        <span class="badge priority-medium">Sedang</span>
                                    @elseif ($ticket->priority === 'high')
                                        <span class="badge priority-high">Tinggi</span>
                                    @elseif ($ticket->priority === 'critical')
                                        <span class="badge priority-critical">Kritis</span>
                                    @else
                                        <span class="badge" style="background:#f3f4f6; color:#6b7280;">
                                            Belum Ditentukan
                                        </span>
                                    @endif
                                </td>

                                <td>

                                    @php
                                        $statusClass = match(true) {
                                            $ticket->status === 'open' => 'status-open',
                                            $ticket->status === 'assigned' => 'status-in_progress',
                                            $ticket->status === 'in_progress' && $ticket->reopen_reason => 'status-reopen',
                                            $ticket->status === 'in_progress' => 'status-in_progress',
                                            $ticket->status === 'waiting' => 'status-waiting',
                                            $ticket->status === 'resolved' => 'status-resolved',
                                            $ticket->status === 'closed' => 'status-closed',
                                            default => 'status-closed',
                                        };

                                        $statusLabel = match(true) {
                                            $ticket->status === 'open' => 'Baru',
                                            $ticket->status === 'assigned' => 'Ditugaskan',
                                            $ticket->status === 'in_progress' && $ticket->reopen_reason => 'Perbaikan Ulang',
                                            $ticket->status === 'in_progress' => 'Diproses',
                                            $ticket->status === 'waiting' => 'Menunggu',
                                            $ticket->status === 'resolved' => 'Menunggu Konfirmasi',
                                            $ticket->status === 'closed' => 'Ditutup',
                                            default => ucfirst(str_replace('_', ' ', $ticket->status)),
                                        };
                                    @endphp

                                    <span class="badge {{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>

                                </td>

                                <td>
                                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <a
                                        href="{{ route('tickets.show', $ticket->id) }}"
                                        class="detail-btn"
                                    >
                                        Lihat Detail
                                    </a>
                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="empty">

                <p>
                    Belum ada tiket aktif saat ini.
                </p>

                <a href="{{ route('tickets.create') }}" class="btn-create">
                    Buat Tiket Baru
                </a>

            </div>

        @endif

    </div>

@endsection
