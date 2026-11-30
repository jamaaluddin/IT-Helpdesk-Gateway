@extends('layouts.user')

@section('title', 'Detail Tiket - IT Helpdesk Gateway')

@section('styles')
<style>
    /* MAIN */
    .container {
        max-width: 1050px;
    }

    .top-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        margin-bottom: 25px;
    }

    .top-title h2 {
        font-size: 25px;
        color: #172033;
        letter-spacing: -0.4px;
        margin-bottom: 7px;
    }

    .top-title p {
        font-size: 14px;
        color: #6b7280;
        line-height: 1.6;
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        background: #dbeafe;
        color: #2563eb;
        padding: 11px 17px;
        border-radius: 10px;
        border: 1px solid #bfdbfe;
        font-size: 13px;
        font-weight: bold;
        white-space: nowrap;
        box-shadow: 0 3px 6px rgba(37,99,235,.08),
                    0 8px 16px rgba(37,99,235,.06);
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .back-btn:hover {
        background: #bfdbfe;
        transform: translateY(-2px);
        box-shadow: 0 5px 10px rgba(37,99,235,.13),
                    0 12px 22px rgba(37,99,235,.09);
    }

    /* CARD */
    .card {
        background: rgba(255,255,255,.98);
        padding: 32px;
        border-radius: 20px;
        border: 1px solid #eef2f7;
        box-shadow: 0 3px 7px rgba(0,0,0,.03),
                    0 8px 18px rgba(0,0,0,.05),
                    0 16px 35px rgba(0,0,0,.06),
                    0 25px 60px rgba(37,99,235,.08);
        transition: box-shadow .25s ease;
    }

    .card:hover {
        box-shadow: 0 5px 10px rgba(0,0,0,.04),
                    0 12px 25px rgba(0,0,0,.06),
                    0 22px 45px rgba(0,0,0,.07),
                    0 32px 70px rgba(37,99,235,.11);
    }

    .card-title {
        font-size: 20px;
        color: #172033;
        padding-bottom: 18px;
        margin-bottom: 24px;
        border-bottom: 1px solid #eef2f7;
    }

    /* MESSAGES */
    .success-message {
        background: linear-gradient(145deg,#f0fdf4,#dcfce7);
        color: #166534;
        padding: 14px 17px;
        border-radius: 11px;
        margin-bottom: 22px;
        font-size: 13px;
        font-weight: bold;
        border: 1px solid #bbf7d0;
        box-shadow: 0 4px 10px rgba(22,101,52,.06);
    }

    .error-message {
        background: linear-gradient(145deg,#fff5f5,#fee2e2);
        color: #991b1b;
        padding: 14px 17px;
        border-radius: 11px;
        margin-bottom: 20px;
        font-size: 13px;
        border: 1px solid #fecaca;
        box-shadow: 0 4px 10px rgba(220,38,38,.06);
    }

    /* INFORMATION */
    .info-grid {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 18px;
        margin-bottom: 24px;
    }

    .info-box {
        background: linear-gradient(145deg,#fff,#fafbfc);
        border: 1px solid #edf0f5;
        border-radius: 13px;
        padding: 17px 18px;
        min-height: 84px;
        box-shadow: 0 2px 5px rgba(0,0,0,.025),
                    0 6px 14px rgba(0,0,0,.035);
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .info-box:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,.04),
                    0 10px 20px rgba(0,0,0,.06);
    }

    .label {
        font-size: 11px;
        color: #6b7280;
        margin-bottom: 7px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .3px;
    }

    .value {
        font-size: 15px;
        font-weight: 600;
        color: #1f2937;
        line-height: 1.5;
    }

    .ticket-number {
        color: #2563eb;
        font-weight: bold;
        text-shadow: 0 1px 2px rgba(37,99,235,.1);
    }

    /* BADGES */
    .badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: bold;
        white-space: nowrap;
        box-shadow: 0 2px 5px rgba(0,0,0,.05),
                    0 5px 10px rgba(0,0,0,.025);
    }

    .priority-low { background: #dcfce7; color: #166534; }
    .priority-medium { background: #fef3c7; color: #92400e; }
    .priority-high { background: #fee2e2; color: #991b1b; }
    .priority-critical { background: #7f1d1d; color: white; }

    .status-open { background: #dbeafe; color: #1d4ed8; }
    .status-assigned { background: #e0e7ff; color: #3730a3; }
    .status-waiting { background: #ffedd5; color: #c2410c; }
    .status-in_progress { background: #fef3c7; color: #92400e; }
    .status-resolved { background: #dcfce7; color: #166534; }
    .status-closed { background: #e5e7eb; color: #374151; }

    /* CONTENT */
    .row {
        margin-bottom: 23px;
    }

    .row:last-child {
        margin-bottom: 0;
    }

    .description {
        background: linear-gradient(145deg,#fafbfc,#f7f8fa);
        padding: 17px 18px;
        border-radius: 12px;
        border: 1px solid #edf0f5;
        line-height: 1.7;
        font-size: 14px;
        color: #374151;
        white-space: pre-line;
        box-shadow: inset 0 1px 3px rgba(0,0,0,.025),
                    0 3px 8px rgba(0,0,0,.025);
    }

    .reopen-reason {
        background: linear-gradient(145deg,#fffaf5,#fff7ed);
        border: 1px solid #fed7aa;
        color: #9a3412;
        box-shadow: inset 0 1px 3px rgba(154,52,18,.025),
                    0 4px 10px rgba(154,52,18,.04);
    }

    /* PROBLEM IMAGE */
    .problem-image-box {
        background: linear-gradient(145deg,#fafbfc,#f7f8fa);
        padding: 18px;
        border-radius: 13px;
        border: 1px solid #edf0f5;
        text-align: center;
        box-shadow: inset 0 1px 3px rgba(0,0,0,.025),
                    0 4px 10px rgba(0,0,0,.025);
    }

    .problem-image {
        display: block;
        max-width: 550px;
        width: 100%;
        max-height: 500px;
        object-fit: contain;
        margin: 0 auto;
        border-radius: 11px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 8px rgba(0,0,0,.06),
                    0 10px 22px rgba(0,0,0,.08);
    }

    /* TIMELINE */
    .timeline {
        position: relative;
        margin-top: 10px;
        padding-left: 8px;
    }

    .timeline-item {
        position: relative;
        display: flex;
        gap: 15px;
        padding-bottom: 25px;
    }

    .timeline-item:last-child {
        padding-bottom: 0;
    }

    .timeline-marker {
        position: relative;
        z-index: 1;
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #e5e7eb;
        color: #6b7280;
        font-size: 15px;
        border: 3px solid #f3f4f6;
    }

    .timeline-item:not(:last-child)::after {
        content: "";
        position: absolute;
        left: 16px;
        top: 34px;
        bottom: 0;
        width: 2px;
        background: #e5e7eb;
    }

    .timeline-item.completed .timeline-marker {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .timeline-item.completed:not(:last-child)::after {
        background: #93c5fd;
    }

    .timeline-content {
        flex: 1;
        min-width: 0;
        padding-top: 3px;
    }

    .timeline-title {
        font-size: 14px;
        font-weight: bold;
        color: #1f2937;
        margin-bottom: 5px;
    }

    .timeline-description {
        font-size: 13px;
        color: #6b7280;
        line-height: 1.6;
    }

    .timeline-date {
        display: inline-block;
        margin-top: 7px;
        font-size: 12px;
        color: #2563eb;
        font-weight: 600;
    }

    /* REMOTE INFORMATION */
    .remote-info-box {
        margin-bottom: 24px;
        padding: 23px;
        background: linear-gradient(145deg,#eff6ff,#f8fbff);
        border: 1px solid #bfdbfe;
        border-radius: 15px;
        box-shadow: 0 5px 14px rgba(37,99,235,.06);
    }

    .remote-info-title {
        font-size: 17px;
        font-weight: bold;
        color: #1e40af;
        margin-bottom: 10px;
    }

    .remote-info-description {
        font-size: 13px;
        line-height: 1.7;
        color: #4b5563;
        margin-bottom: 18px;
    }

    .remote-form-group {
        margin-bottom: 17px;
    }

    .remote-form-group label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: bold;
        color: #374151;
    }

    .remote-form-group input,
    .remote-form-group select {
        width: 100%;
        padding: 12px 13px;
        border: 1px solid #d1d5db;
        border-radius: 9px;
        background: #fff;
        color: #1f2937;
        font-family: Arial,sans-serif;
        font-size: 13px;
        outline: none;
        transition: border .2s ease, box-shadow .2s ease;
    }

    .remote-form-group input:focus,
    .remote-form-group select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .remote-form-help {
        display: block;
        margin-top: 7px;
        font-size: 12px;
        color: #6b7280;
        line-height: 1.5;
    }

    /* LIVE CHAT */
    .chat-section {
        margin-top: 28px;
        margin-bottom: 28px;
        padding: 22px;
        background: #fff;
        border: 1px solid #dbeafe;
        border-radius: 15px;
        box-shadow: 0 5px 15px rgba(37,99,235,.06);
    }

    .chat-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 17px;
    }

    .chat-title {
        font-size: 17px;
        font-weight: bold;
        color: #1e3a8a;
    }

    .chat-status {
        font-size: 11px;
        font-weight: bold;
        padding: 6px 10px;
        border-radius: 20px;
        background: #dcfce7;
        color: #166534;
    }

    .chat-status.readonly {
        background: #f3f4f6;
        color: #6b7280;
    }

    .chat-messages {
        height: 350px;
        overflow-y: auto;
        padding: 16px;
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        gap: 13px;
    }

    .chat-empty {
        margin: auto;
        text-align: center;
        color: #9ca3af;
        font-size: 13px;
    }

    .chat-message {
        display: flex;
        flex-direction: column;
        max-width: 80%;
    }

    .chat-message.mine {
        align-self: flex-end;
        align-items: flex-end;
    }

    .chat-message.other {
        align-self: flex-start;
        align-items: flex-start;
    }

    .chat-sender {
        font-size: 11px;
        font-weight: bold;
        color: #6b7280;
        margin-bottom: 5px;
    }

    .chat-bubble {
        padding: 11px 14px;
        border-radius: 13px;
        font-size: 13px;
        line-height: 1.6;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    .chat-message.mine .chat-bubble {
        background: #2563eb;
        color: #fff;
        border-bottom-right-radius: 4px;
    }

    .chat-message.other .chat-bubble {
        background: #fff;
        color: #374151;
        border: 1px solid #e5e7eb;
        border-bottom-left-radius: 4px;
    }

    .chat-time {
        margin-top: 5px;
        font-size: 10px;
        color: #9ca3af;
    }

    .chat-form {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }

    .chat-input {
        flex: 1;
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        font-family: Arial,sans-serif;
        font-size: 13px;
        outline: none;
    }

    .chat-input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .chat-send-btn {
        padding: 12px 19px;
        border: none;
        border-radius: 10px;
        background: #2563eb;
        color: white;
        font-weight: bold;
        cursor: pointer;
    }

    .chat-send-btn:hover {
        background: #1d4ed8;
    }

    .chat-send-btn:disabled,
    .chat-input:disabled {
        opacity: .6;
        cursor: not-allowed;
    }

    .chat-error {
        margin-top: 10px;
        color: #dc2626;
        font-size: 12px;
    }

    /* RESOLUTION */
    .resolution-box {
        background: linear-gradient(145deg,#f3fff7,#f0fdf4);
        border: 1px solid #bbf7d0;
        padding: 19px;
        border-radius: 13px;
        line-height: 1.7;
        font-size: 14px;
        color: #166534;
        box-shadow: inset 0 1px 3px rgba(22,101,52,.025),
                    0 5px 14px rgba(22,101,52,.05);
    }

    .resolution-title {
        font-size: 14px;
        font-weight: bold;
        color: #166534;
    }

    .resolution-text {
        margin-top: 8px;
        color: #374151;
        white-space: pre-line;
    }

    .evidence-area {
        margin-top: 18px;
        padding-top: 16px;
        border-top: 1px solid #bbf7d0;
    }

    .evidence-title {
        font-weight: bold;
        color: #166534;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .evidence-link {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        color: #2563eb;
        text-decoration: none;
        font-weight: bold;
        font-size: 13px;
        padding: 8px 11px;
        border-radius: 8px;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        box-shadow: 0 3px 7px rgba(37,99,235,.06);
        transition: transform .2s ease, background .2s ease, box-shadow .2s ease;
    }

    .evidence-link:hover {
        background: #dbeafe;
        transform: translateY(-2px);
        box-shadow: 0 5px 10px rgba(37,99,235,.1);
    }

    /* CONFIRMATION */
    .confirm-box {
        margin-top: 30px;
        padding: 23px;
        background: linear-gradient(145deg,#f5f9ff,#eff6ff);
        border-radius: 15px;
        border: 1px solid #bfdbfe;
        box-shadow: inset 0 1px 3px rgba(37,99,235,.025),
                    0 6px 16px rgba(37,99,235,.06);
    }

    .confirm-title {
        font-size: 17px;
        font-weight: bold;
        color: #1e3a8a;
        margin-bottom: 10px;
    }

    .confirm-box p {
        font-size: 14px;
        margin-bottom: 18px;
        line-height: 1.7;
        color: #374151;
    }

    .action-area {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        align-items: flex-start;
    }

    .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 48px;
        padding: 11px 19px;
        background: #2563eb;
        color: white;
        text-decoration: none;
        border-radius: 10px;
        font-weight: bold;
        border: none;
        cursor: pointer;
        font-size: 13px;
        box-shadow: 0 4px 8px rgba(37,99,235,.2),
                    0 10px 20px rgba(37,99,235,.11);
        transition: transform .2s ease, box-shadow .2s ease, background .2s ease;
    }

    .action-btn:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 7px 13px rgba(37,99,235,.26),
                    0 14px 25px rgba(37,99,235,.15);
    }

    .action-btn:active {
        transform: translateY(0);
    }

    /* REOPEN */
    .reopen-form {
        width: 100%;
        margin-top: 5px;
        padding-top: 17px;
        border-top: 1px solid #bfdbfe;
    }

    .reopen-label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        font-weight: bold;
        color: #374151;
    }

    .reopen-form textarea {
        width: 100%;
        min-height: 110px;
        padding: 13px 14px;
        border: 1px solid #d1d5db;
        border-radius: 10px;
        resize: vertical;
        font-family: Arial,sans-serif;
        font-size: 13px;
        line-height: 1.6;
        outline: none;
        background: white;
        box-shadow: inset 0 1px 3px rgba(0,0,0,.025),
                    0 2px 5px rgba(0,0,0,.025);
        transition: border .2s ease, box-shadow .2s ease;
    }

    .reopen-form textarea:focus {
        border-color: #93c5fd;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1),
                    0 4px 10px rgba(37,99,235,.06);
    }

    .reopen-btn {
        margin-top: 10px;
        background: #dc2626;
        box-shadow: 0 4px 8px rgba(220,38,38,.2),
                    0 10px 20px rgba(220,38,38,.1);
    }

    .reopen-btn:hover {
        background: #b91c1c;
        box-shadow: 0 7px 13px rgba(220,38,38,.25),
                    0 14px 25px rgba(220,38,38,.14);
    }

    /* BOTTOM */
    .bottom-area {
        margin-top: 28px;
        padding-top: 24px;
        border-top: 1px solid #eef2f7;
    }

    @media (max-width: 800px) {
        .info-grid {
            grid-template-columns: 1fr;
        }

        .card {
            padding: 25px;
        }
    }

    @media (max-width: 700px) {
        .top-bar {
            flex-direction: column;
            align-items: flex-start;
        }

        .top-title h2 {
            font-size: 22px;
        }

        .back-btn {
            width: 100%;
        }

        .card {
            padding: 20px;
            border-radius: 16px;
        }

        .confirm-box {
            padding: 18px;
        }
    }

    @media (max-width: 600px) {
        .chat-section {
            padding: 16px;
        }

        .chat-messages {
            height: 300px;
            padding: 11px;
        }

        .chat-message {
            max-width: 90%;
        }

        .chat-form {
            flex-direction: column;
        }

        .chat-send-btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .timeline-item {
            gap: 11px;
        }

        .timeline-title {
            font-size: 13px;
        }

        .card-title {
            font-size: 18px;
        }

        .action-btn {
            width: 100%;
        }

        .reopen-form {
            width: 100%;
        }
    }
</style>
@endsection

@section('content')

<div class="top-bar">
    <div class="top-title">
        <h2>🎫 Detail Tiket</h2>
        <p>Pantau proses penanganan dan hasil perbaikan tiket Anda.</p>
    </div>

    <a href="{{ route('tickets.index') }}" class="back-btn">
        ← Detail Pengerjaan
    </a>
</div>

<div class="card">

    @if (session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error-message">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card-title">Informasi Tiket</div>

    <div class="info-grid">

        <div class="info-box">
            <div class="label">Nomor Tiket</div>
            <div class="value ticket-number">
                {{ $ticket->ticket_number }}
            </div>
        </div>

        <div class="info-box">
            <div class="label">Pelapor</div>
            <div class="value">
                {{ $ticket->user->name ?? '-' }}
            </div>
        </div>

        <div class="info-box">
            <div class="label">Masalah</div>
            <div class="value">
                {{ $ticket->subject }}
            </div>
        </div>

        <div class="info-box">
            <div class="label">Komputer</div>
            <div class="value">
                @if ($ticket->asset)
                    {{ $ticket->asset->asset_code }}
                    <br>
                    <span style="font-size:13px;color:#6b7280;font-weight:normal;">
                        {{ $ticket->asset->name }}
                    </span>
                @else
                    <span style="color:#9ca3af;font-weight:normal;">
                        Tidak ada komputer yang dipilih
                    </span>
                @endif
            </div>
        </div>

        <div class="info-box">
            <div class="label">Cabang</div>
            <div class="value">
                {{ $ticket->office->name ?? '-' }}
            </div>
        </div>

        <div class="info-box">
            <div class="label">Departemen</div>
            <div class="value">
                {{ $ticket->department->name ?? '-' }}
            </div>
        </div>

        @if ($ticket->handling_method)
            <div class="info-box">
                <div class="label">Metode Penanganan</div>
                <div class="value">
                    @if ($ticket->handling_method === 'remote')
                        🌐 Remote
                    @elseif ($ticket->handling_method === 'in_person')
                        🧑‍💻 Tatap Muka (Offline)
                    @endif
                </div>
            </div>
        @endif

        <div class="info-box">
            <div class="label">Prioritas</div>
            <div class="value">
                @if ($ticket->priority === 'low')
                    <span class="badge priority-low">Rendah</span>
                @elseif ($ticket->priority === 'medium')
                    <span class="badge priority-medium">Sedang</span>
                @elseif ($ticket->priority === 'high')
                    <span class="badge priority-high">Tinggi</span>
                @elseif ($ticket->priority === 'critical')
                    <span class="badge priority-critical">Kritis</span>
                @else
                    <span class="badge" style="background:#f3f4f6;color:#6b7280;">
                        Belum Ditentukan
                    </span>
                @endif
            </div>
        </div>

        <div class="info-box">
            <div class="label">Status</div>
            <div class="value">
                @if ($ticket->status === 'open')
                    <span class="badge status-open">Baru</span>
                @elseif ($ticket->status === 'assigned')
                    <span class="badge status-assigned">Ditugaskan</span>
                @elseif ($ticket->status === 'waiting')
                    <span class="badge status-waiting">Menunggu Informasi User</span>
                @elseif ($ticket->status === 'in_progress' && $ticket->reopen_reason)
                    <span class="badge status-in_progress">Perbaikan Ulang</span>
                @elseif ($ticket->status === 'in_progress')
                    <span class="badge status-in_progress">Diproses</span>
                @elseif ($ticket->status === 'resolved')
                    <span class="badge status-resolved">Menunggu Konfirmasi</span>
                @elseif ($ticket->status === 'closed')
                    <span class="badge status-closed">Ditutup</span>
                @endif
            </div>
        </div>

    </div>

    {{-- FORM INFORMASI REMOTE UNTUK USER --}}
    @if ($ticket->status === 'waiting' && $ticket->handling_method === 'remote')
        <div class="remote-info-box">

            <div class="remote-info-title">
                🌐 Informasi Remote Dibutuhkan
            </div>

            <div class="remote-info-description">
                IT Support memilih metode penanganan Remote untuk tiket Anda.
                Silakan lengkapi informasi akses di bawah ini agar IT Support
                dapat melanjutkan proses penanganan.
            </div>

            <form action="{{ route('tickets.remote-information', $ticket) }}" method="POST">
                @csrf

                <div class="remote-form-group">
                    <label for="remote_application">Aplikasi Remote</label>
                    <select name="remote_application" id="remote_application" required>
                        <option value="">Pilih Aplikasi Remote</option>

                        <option value="anydesk"
                            {{ old('remote_application', $ticket->remote_application) === 'anydesk' ? 'selected' : '' }}>
                            AnyDesk
                        </option>

                        <option value="teamviewer"
                            {{ old('remote_application', $ticket->remote_application) === 'teamviewer' ? 'selected' : '' }}>
                            TeamViewer
                        </option>

                        <option value="ultraviewer"
                            {{ old('remote_application', $ticket->remote_application) === 'ultraviewer' ? 'selected' : '' }}>
                            UltraViewer
                        </option>
                    </select>
                </div>

                <div class="remote-form-group">
                    <label for="remote_address">Remote Address / ID</label>
                    <input
                        type="text"
                        name="remote_address"
                        id="remote_address"
                        value="{{ old('remote_address', $ticket->remote_address) }}"
                        placeholder="Masukkan ID atau alamat Remote"
                        maxlength="255"
                        required
                    >
                </div>

                <div class="remote-form-group">
                    <label for="remote_password">Remote Password</label>
                    <input
                        type="password"
                        name="remote_password"
                        id="remote_password"
                        placeholder="Masukkan password Remote"
                        maxlength="255"
                        required
                    >

                    <small class="remote-form-help">
                        Informasi ini hanya digunakan oleh IT Support
                        untuk melakukan koneksi jarak jauh.
                    </small>
                </div>

                <button type="submit" class="action-btn">
                    📤 Kirim Informasi Remote
                </button>
            </form>
        </div>
    @endif

    @if ($ticket->reopen_reason)
        <div class="row">
            <div class="label">Alasan Perbaikan Ulang</div>
            <div class="description reopen-reason">
                {{ $ticket->reopen_reason }}
            </div>
        </div>
    @endif

    <div class="row">
        <div class="label">Deskripsi Masalah</div>
        <div class="description">
            {{ $ticket->description }}
        </div>
    </div>

    @if ($ticket->problem_image)
        <div class="row">
            <div class="label">Foto / Bukti Masalah</div>
            <div class="problem-image-box">
                <img
                    src="{{ asset('storage/' . $ticket->problem_image) }}"
                    alt="Foto masalah"
                    class="problem-image"
                >
            </div>
        </div>
    @endif

    <div class="row">
        <div class="label">Tanggal Laporan</div>
        <div class="value">
            {{ $ticket->created_at->format('d/m/Y H:i') }}
        </div>
    </div>

    {{-- TIMELINE PENANGANAN TIKET --}}
    <div class="row">

        <div class="label">Timeline Penanganan</div>

        <div class="description" style="margin-bottom:16px;">
            Pantau tahapan laporan dan proses penanganan tiket Anda.
        </div>

        <div class="timeline">

            {{-- 1. TIKET DILAPORKAN --}}
            <div class="timeline-item completed">
                <div class="timeline-marker">✓</div>

                <div class="timeline-content">
                    <div class="timeline-title">Tiket Dilaporkan</div>

                    <div class="timeline-description">
                        Laporan masalah berhasil dibuat dan masuk ke sistem IT Helpdesk.
                    </div>

                    @if ($ticket->created_at)
                        <div class="timeline-date">
                            {{ $ticket->created_at->format('d/m/Y H:i') }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- 2. PRIORITAS DITENTUKAN --}}
            <div class="timeline-item {{ $ticket->priority ? 'completed' : '' }}">
                <div class="timeline-marker">
                    {{ $ticket->priority ? '✓' : '2' }}
                </div>

                <div class="timeline-content">
                    <div class="timeline-title">Prioritas Tiket</div>

                    <div class="timeline-description">
                        @if ($ticket->priority)
                            IT Support telah menentukan prioritas
                            <strong>{{ ucfirst($ticket->priority) }}</strong>.
                        @else
                            Tiket masih menunggu penilaian prioritas dari IT Support.
                        @endif
                    </div>
                </div>
            </div>

            {{-- 3. MULAI PENANGANAN --}}
            <div class="timeline-item {{ $ticket->assigned_at ? 'completed' : '' }}">
                <div class="timeline-marker">
                    {{ $ticket->assigned_at ? '✓' : '3' }}
                </div>

                <div class="timeline-content">
                    <div class="timeline-title">Penanganan IT Support</div>

                    <div class="timeline-description">
                        @if ($ticket->status === 'waiting')
                            IT Support sedang menunggu informasi akses Remote
                            dari Anda agar penanganan dapat dilanjutkan.
                        @elseif ($ticket->assigned_at)
                            Tiket mulai ditangani oleh IT Support.
                        @else
                            Tiket belum mulai ditangani oleh IT Support.
                        @endif
                    </div>

                    @if ($ticket->assigned_at)
                        <div class="timeline-date">
                            {{ \Illuminate\Support\Carbon::parse($ticket->assigned_at)->format('d/m/Y H:i') }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- 4. PENANGANAN SELESAI --}}
            <div class="timeline-item {{ $ticket->resolved_at ? 'completed' : '' }}">
                <div class="timeline-marker">
                    {{ $ticket->resolved_at ? '✓' : '4' }}
                </div>

                <div class="timeline-content">
                    <div class="timeline-title">Hasil Penanganan</div>

                    <div class="timeline-description">
                        @if ($ticket->resolved_at)
                            IT Support telah menyelesaikan penanganan tiket.
                        @elseif ($ticket->status === 'in_progress')
                            IT Support sedang melakukan penanganan terhadap masalah Anda.
                        @else
                            Hasil penanganan akan ditampilkan setelah IT Support menyelesaikan pekerjaan.
                        @endif
                    </div>

                    @if ($ticket->resolved_at)
                        <div class="timeline-date">
                            {{ \Illuminate\Support\Carbon::parse($ticket->resolved_at)->format('d/m/Y H:i') }}
                        </div>
                    @endif
                </div>
            </div>

            {{-- 5. TIKET DITUTUP --}}
            <div class="timeline-item {{ $ticket->closed_at ? 'completed' : '' }}">
                <div class="timeline-marker">
                    {{ $ticket->closed_at ? '✓' : '5' }}
                </div>

                <div class="timeline-content">
                    <div class="timeline-title">Konfirmasi Selesai</div>

                    <div class="timeline-description">
                        @if ($ticket->closed_at)
                            Tiket telah dikonfirmasi selesai dan ditutup.
                        @else
                            Tiket akan selesai setelah hasil perbaikan dikonfirmasi oleh User.
                        @endif
                    </div>

                    @if ($ticket->closed_at)
                        <div class="timeline-date">
                            {{ \Illuminate\Support\Carbon::parse($ticket->closed_at)->format('d/m/Y H:i') }}
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- LIVE CHAT USER --}}
    @if (in_array($ticket->status, ['in_progress', 'waiting', 'resolved']))
        <div
            class="chat-section"
            id="ticket-chat"
            data-ticket-id="{{ $ticket->id }}"
            data-chat-url="{{ route('tickets.chat.index', $ticket) }}"
            data-send-url="{{ route('tickets.chat.store', $ticket) }}"
            data-user-id="{{ auth()->id() }}"
            data-can-send="{{ in_array($ticket->status, ['in_progress', 'waiting']) ? '1' : '0' }}"
        >

            <div class="chat-header">
                <div class="chat-title">💬 Live Chat IT Support</div>

                @if (in_array($ticket->status, ['in_progress', 'waiting']))
                    <span class="chat-status">Chat Aktif</span>
                @else
                    <span class="chat-status readonly">Hanya Riwayat</span>
                @endif
            </div>

            <div class="chat-messages" id="chatMessages">
                <div class="chat-empty">Memuat percakapan...</div>
            </div>

            @if (in_array($ticket->status, ['in_progress', 'waiting']))
                <form class="chat-form" id="chatForm">
                    @csrf

                    <input
                        type="text"
                        id="chatInput"
                        class="chat-input"
                        placeholder="Ketik pesan untuk IT Support..."
                        maxlength="2000"
                        autocomplete="off"
                        required
                    >

                    <button type="submit" class="chat-send-btn" id="chatSendBtn">
                        Kirim
                    </button>
                </form>
            @else
                <p style="font-size:12px;color:#6b7280;margin-top:12px;">
                    Tiket sudah selesai ditangani. Anda hanya dapat
                    membaca riwayat percakapan.
                </p>
            @endif

            <div class="chat-error" id="chatError"></div>
        </div>
    @endif

    {{-- HASIL PENANGANAN IT --}}
    @if ($ticket->status === 'resolved' || $ticket->status === 'closed')
        <div class="row">
            <div class="label">Hasil Penanganan IT</div>

            <div class="resolution-box">
                <div class="resolution-title">
                    ✅ Hasil Pekerjaan / Perbaikan
                </div>

                <div class="resolution-text">
                    {{ $ticket->resolution_notes }}
                </div>

                @if ($ticket->evidence)
                    <div class="evidence-area">
                        <div class="evidence-title">📎 Bukti Perbaikan</div>

                        <a
                            href="{{ asset('storage/' . $ticket->evidence) }}"
                            target="_blank"
                            class="evidence-link"
                        >
                            📎 Lihat Bukti Perbaikan
                        </a>
                    </div>
                @endif
            </div>
        </div>
    @endif

    {{-- KONFIRMASI HASIL PERBAIKAN --}}
    @if ($ticket->status === 'resolved')
        <div class="confirm-box">

            <div class="confirm-title">
                🔍 Konfirmasi Hasil Perbaikan
            </div>

            <p>
                IT Support telah menyelesaikan penanganan tiket ini.
                Silakan periksa hasil perbaikan dan bukti yang diberikan.
                Jika masalah sudah benar-benar selesai, pilih
                <strong>Konfirmasi Selesai</strong>.
                Jika masalah masih terjadi, pilih
                <strong>Perbaikan Ulang</strong>.
            </p>

            <div class="action-area">

                <form action="{{ route('tickets.close', $ticket) }}" method="POST">
                    @csrf

                    <button type="submit" class="action-btn">
                        ✅ Konfirmasi Selesai
                    </button>
                </form>

                <form
                    action="{{ route('tickets.reopen', $ticket) }}"
                    method="POST"
                    class="reopen-form"
                >
                    @csrf

                    <label for="reopen_reason" class="reopen-label">
                        🔄 Masalah masih terjadi?
                    </label>

                    <textarea
                        name="reopen_reason"
                        id="reopen_reason"
                        placeholder="Jelaskan kenapa masalah masih terjadi..."
                        required
                    ></textarea>

                    <button type="submit" class="action-btn reopen-btn">
                        🔄 Perbaikan Ulang
                    </button>
                </form>

            </div>
        </div>
    @endif

    <div class="bottom-area">
        <a href="{{ route('tickets.index') }}" class="back-btn">
            ← Kembali ke Detail Pengerjaan
        </a>
    </div>

</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const chat = document.getElementById('ticket-chat');

    if (!chat) {
        return;
    }

    const messagesBox = document.getElementById('chatMessages');
    const chatForm = document.getElementById('chatForm');
    const chatInput = document.getElementById('chatInput');
    const sendButton = document.getElementById('chatSendBtn');
    const errorBox = document.getElementById('chatError');

    const chatUrl = chat.dataset.chatUrl;
    const sendUrl = chat.dataset.sendUrl;
    const currentUserId = Number(chat.dataset.userId);
    const canSend = chat.dataset.canSend === '1';

    let lastMessageId = 0;
    let isFetching = false;
    let isSending = false;

    function renderMessages(messages) {

        const wasAtBottom =
            messagesBox.scrollHeight - messagesBox.scrollTop
            <= messagesBox.clientHeight + 50;

        messagesBox.innerHTML = '';

        if (messages.length === 0) {
            const empty = document.createElement('div');
            empty.className = 'chat-empty';
            empty.textContent = 'Belum ada percakapan. Silakan mulai chat.';
            messagesBox.appendChild(empty);
            return;
        }

        messages.forEach(function (message) {

            const mine = Number(message.user_id) === currentUserId;

            const wrapper = document.createElement('div');
            wrapper.className = 'chat-message ' + (mine ? 'mine' : 'other');

            const sender = document.createElement('div');
            sender.className = 'chat-sender';
            sender.textContent = mine ? 'Anda' : message.sender_name;

            const bubble = document.createElement('div');
            bubble.className = 'chat-bubble';
            bubble.textContent = message.message;

            const time = document.createElement('div');
            time.className = 'chat-time';
            time.textContent = message.created_at || '';

            wrapper.appendChild(sender);
            wrapper.appendChild(bubble);
            wrapper.appendChild(time);

            messagesBox.appendChild(wrapper);
        });

        if (wasAtBottom) {
            messagesBox.scrollTop = messagesBox.scrollHeight;
        }
    }

    async function loadMessages() {

        if (isFetching) {
            return;
        }

        isFetching = true;

        try {

            const response = await fetch(chatUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            if (!response.ok) {
                throw new Error('Gagal mengambil pesan chat.');
            }

            const data = await response.json();
            const messages = data.messages || [];

            renderMessages(messages);

            lastMessageId = messages.length
                ? Math.max(...messages.map(item => Number(item.id)))
                : 0;

            errorBox.textContent = '';

        } catch (error) {

            errorBox.textContent = error.message;

        } finally {

            isFetching = false;

        }
    }

    if (chatForm && canSend) {

        chatForm.addEventListener('submit', async function (event) {

            event.preventDefault();

            const message = chatInput.value.trim();

            if (!message || isSending) {
                return;
            }

            isSending = true;
            sendButton.disabled = true;
            chatInput.disabled = true;
            errorBox.textContent = '';

            try {

                const response = await fetch(sendUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': chatForm.querySelector(
                            'input[name="_token"]'
                        ).value,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    body: JSON.stringify({
                        message: message
                    })
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Pesan gagal dikirim.'
                    );
                }

                chatInput.value = '';

                await loadMessages();

                messagesBox.scrollTop = messagesBox.scrollHeight;

            } catch (error) {

                errorBox.textContent = error.message;

            } finally {

                isSending = false;
                sendButton.disabled = false;
                chatInput.disabled = false;
                chatInput.focus();

            }
        });
    }

    loadMessages();

    const pollingInterval = setInterval(loadMessages, 3000);

    document.addEventListener('visibilitychange', function () {
        if (!document.hidden) {
            loadMessages();
        }
    });

});
</script>
@endsection
