@extends('layouts.user')

@section('title', 'Dashboard User - IT Helpdesk Gateway')

@section('styles')
<style>
    /* KONTEN UTAMA */

    .welcome {
        margin-bottom: 24px;
    }

    .welcome h2 {
        margin: 0 0 7px;
        color: #172033;
        font-size: 27px;
        letter-spacing: -.4px;
    }

    .welcome p {
        margin: 0;
        color: #6b7280;
        font-size: 14px;
        line-height: 1.6;
    }

    /* STATISTIK */

    .stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 16px;
        margin-bottom: 24px;
    }

    .stat-card {
        min-width: 0;
        padding: 22px;
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 16px;
        box-shadow: 0 3px 15px rgba(15, 23, 42, .045);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .08);
    }

    .stat-card .label {
        margin-bottom: 10px;
        color: #6b7280;
        font-size: 13px;
    }

    .stat-card .number {
        color: #2563eb;
        font-size: 30px;
        font-weight: bold;
        overflow-wrap: anywhere;
    }

    /* ANTRIAN TIKET */

    .queue-card {
        margin-bottom: 24px;
        padding: 24px;
        background: #ffffff;
        border: 1px solid #dbeafe;
        border-left: 4px solid #2563eb;
        border-radius: 16px;
        box-shadow: 0 3px 15px rgba(15, 23, 42, .035);
    }

    .queue-card .label {
        margin-bottom: 12px;
        color: #6b7280;
        font-size: 14px;
        font-weight: 600;
    }

    .queue-number {
        margin: 0 0 10px;
        color: #2563eb;
        font-size: 38px;
        font-weight: 700;
        line-height: 1.3;
    }

    .queue-empty {
        margin: 0 0 10px;
        color: #2563eb;
        font-size: 22px;
        font-weight: 700;
    }

    .queue-description {
        color: #6b7280;
        font-size: 13px;
        line-height: 1.7;
    }

    /* KARTU AKSI */

    .action-section {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 18px;
        align-items: stretch;
    }

    .action-card {
        display: flex;
        flex-direction: column;
        min-width: 0;
        min-height: 220px;
        padding: 26px;
        background: #ffffff;
        border: 1px solid #eef2f7;
        border-radius: 16px;
        box-shadow: 0 3px 15px rgba(15, 23, 42, .045);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .action-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(15, 23, 42, .08);
    }

    .action-card h3 {
        margin: 0 0 12px;
        color: #172033;
        font-size: 20px;
        line-height: 1.4;
    }

    .action-card p {
        margin: 0 0 20px;
        color: #64748b;
        font-size: 14px;
        line-height: 1.75;
    }

    .action-card a {
        align-self: flex-start;
        margin-top: auto;
    }

    /* TOMBOL */

    .btn-primary,
    .btn-secondary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 145px;
        min-height: 48px;
        padding: 11px 22px;
        border: none;
        border-radius: 10px;
        text-align: center;
        text-decoration: none;
        font-size: 14px;
        font-weight: bold;
        line-height: 1.4;
        cursor: pointer;
        transition: background .2s ease, transform .2s ease, box-shadow .2s ease;
    }

    .btn-primary {
        background: #2563eb;
        color: #ffffff;
        box-shadow: 0 4px 10px rgba(37, 99, 235, .16);
    }

    .btn-primary:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 7px 15px rgba(37, 99, 235, .22);
    }

    .btn-secondary {
        background: #e5edff;
        color: #2563eb;
    }

    .btn-secondary:hover {
        background: #dbe7ff;
        transform: translateY(-2px);
    }

    /* RESPONSIVE TABLET */

    @media (max-width: 900px) {
        .container {
            padding: 0 20px;
        }
    }

    /* RESPONSIVE SMARTPHONE */

    @media (max-width: 600px) {
        .container {
            margin: 23px auto 35px;
            padding: 0 15px;
        }

        .welcome {
            margin-bottom: 19px;
        }

        .welcome h2 {
            font-size: 21px;
            line-height: 1.4;
        }

        .welcome p {
            font-size: 12px;
        }

        .stats {
            gap: 8px;
            margin-bottom: 18px;
        }

        .stat-card {
            padding: 14px 9px;
            border-radius: 12px;
        }

        .stat-card .label {
            margin-bottom: 7px;
            font-size: 10px;
            line-height: 1.4;
        }

        .stat-card .number {
            font-size: 23px;
        }

        .queue-card {
            margin-bottom: 20px;
            padding: 17px;
        }

        .queue-card .label {
            font-size: 12px;
        }

        .queue-number {
            font-size: 31px;
        }

        .queue-empty {
            font-size: 18px;
        }

        .queue-description {
            font-size: 12px;
        }

        .action-section {
            grid-template-columns: 1fr;
            gap: 13px;
        }

        .action-card {
            min-height: auto;
            padding: 20px;
            border-radius: 14px;
        }

        .action-card h3 {
            font-size: 17px;
        }

        .action-card p {
            font-size: 12px;
            line-height: 1.7;
        }

        .action-card a {
            align-self: stretch;
        }

        .btn-primary,
        .btn-secondary {
            width: 100%;
            min-height: 45px;
            font-size: 13px;
        }
    }

    @media (max-width: 360px) {
        .stat-card {
            padding: 12px 7px;
        }

        .stat-card .label {
            font-size: 9px;
        }

        .stat-card .number {
            font-size: 20px;
        }
    }
</style>
@endsection

@section('content')

    <!-- SAPAAN -->
    <section class="welcome">
        <h2>Selamat Datang, {{ auth()->user()->name }} 👋</h2>

        <p>
            Laporkan masalah IT dan pantau proses penyelesaiannya.
        </p>
    </section>

    <!-- STATISTIK TIKET -->
    <section class="stats">

        <div class="stat-card">
            <div class="label">Total Tiket</div>
            <div class="number">{{ $totalTickets }}</div>
        </div>

        <div class="stat-card">
            <div class="label">Tiket Diproses</div>
            <div class="number">{{ $processingTickets }}</div>
        </div>

        <div class="stat-card">
            <div class="label">Tiket Selesai</div>
            <div class="number">{{ $resolvedTickets }}</div>
        </div>

    </section>

    <!-- ANTRIAN TIKET HARI INI -->
    <section class="queue-card">

        <div class="label">Antrian Tiket Hari Ini</div>

        @if (!$todayQueueTicket)

            <div class="queue-empty">
                Belum Ada Antrian
            </div>

            <div class="queue-description">
                Anda belum membuat tiket hari ini.
                Buat tiket baru melalui menu Buat Tiket Baru di bawah.
            </div>

        @elseif ($todayQueueTicket->status === 'open' || $todayQueueTicket->status === 'assigned')

            <div class="queue-number">
                A-{{ str_pad($todayQueueTicket->queue_number, 3, '0', STR_PAD_LEFT) }}
            </div>

            <div class="queue-description">

                @if ($todayQueueTicket->status === 'open')
                    Tiket Anda sedang menunggu penilaian dan penanganan dari IT Support.
                @else
                    Tiket Anda sudah ditugaskan dan menunggu proses pengerjaan oleh IT Support.
                @endif

                <br><br>

                Total {{ $todayQueueTotal }} tiket dari seluruh cabang hari ini.

                <br>

                {{ $ticketsBeforeMe }} tiket memiliki nomor antrian lebih dahulu.

            </div>

        @elseif ($todayQueueTicket->status === 'in_progress')

            <div class="queue-empty">
                Tiket Sedang Ditangani
            </div>

            <div class="queue-description">
                Tiket Anda sedang ditangani oleh tim IT Support.
                Silakan pantau perkembangan pengerjaannya melalui Detail Pengerjaan.
            </div>

        @elseif ($todayQueueTicket->status === 'resolved')

            <div class="queue-empty">
                Menunggu Konfirmasi Anda
            </div>

            <div class="queue-description">
                IT Support telah menyelesaikan tiket Anda.
                Silakan periksa hasil pengerjaan dan konfirmasi melalui halaman detail tiket.
            </div>

        @elseif ($todayQueueTicket->status === 'closed')

            <div class="queue-empty">
                Tiket Telah Ditutup
            </div>

            <div class="queue-description">
                Tiket Anda telah ditutup.
                Terima kasih telah menggunakan IT Helpdesk Gateway.
            </div>

        @else

            <div class="queue-empty">
                Informasi Tiket
            </div>

            <div class="queue-description">
                Silakan buka Detail Pengerjaan untuk melihat status tiket Anda.
            </div>

        @endif

    </section>
    <!-- AKHIR ANTRIAN TIKET -->

    <!-- KARTU AKSI -->
    <section class="action-section">

        <div class="action-card">
            <h3>🎫 Buat Tiket Baru</h3>

            <p>
                Laporkan masalah komputer, software,
                jaringan, printer, server, atau masalah IT lainnya.
            </p>

            <a href="{{ route('tickets.create') }}" class="btn-primary">
                Buat Tiket
            </a>
        </div>

        <div class="action-card">
            <h3>📋 Detail Pengerjaan</h3>

            <p>
                Lihat daftar tiket aktif yang sedang menunggu
                atau dalam proses penanganan IT Support.
            </p>

            <a href="{{ route('tickets.index') }}" class="btn-secondary">
                Lihat Detail Pengerjaan
            </a>
        </div>

    </section>
    <!-- AKHIR KARTU AKSI -->

@endsection
