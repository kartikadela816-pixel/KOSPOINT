<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi - KosLoka</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f8f5;
            color: #263b2d;
            padding: 30px 20px;
        }

        .container {
            max-width: 900px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #246b45;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #718078;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            border: none;
            border-radius: 8px;
            padding: 11px 16px;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .btn-green {
            background: #26734d;
            color: white;
        }

        .btn-green:hover {
            background: #1d593b;
        }

        .btn-light {
            background: #e3f1e8;
            color: #246b45;
        }

        .notification-card {
            background: white;
            border: 1px solid #e1eae3;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 15px;
        }

        .notification-card.unread {
            border-left: 5px solid #26734d;
            background: #fafffb;
        }

        .notification-content {
            flex: 1;
        }

        .notification-content h3 {
            color: #285c3e;
            font-size: 16px;
            margin-bottom: 8px;
        }

        .notification-content p {
            color: #5e6e63;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 10px;
        }

        .notification-meta {
            color: #8a978e;
            font-size: 12px;
        }

        .status {
            display: inline-block;
            background: #e3f1e8;
            color: #26734d;
            padding: 5px 9px;
            border-radius: 20px;
            font-size: 11px;
            margin-bottom: 8px;
        }

        .empty {
            background: white;
            padding: 45px 20px;
            text-align: center;
            border-radius: 12px;
            color: #829087;
        }

        .empty h3 {
            color: #45634f;
            margin-bottom: 8px;
        }

        .success {
            background: #e3f5e8;
            color: #246b45;
            padding: 13px 16px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        @media (max-width: 600px) {
            .notification-card {
                flex-direction: column;
            }

            .header {
                align-items: flex-start;
            }
        }
    </style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>Notifikasi</h1>
            <p class="subtitle">
                Informasi terbaru mengenai aktivitas akun KosLoka.
            </p>
        </div>

        <a href="{{ url('/dashboard') }}" class="btn btn-light">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="header">
        <p class="subtitle">
            {{ $jumlahBelumDibaca }} notifikasi belum dibaca
        </p>

        @if ($jumlahBelumDibaca > 0)
            <form action="{{ route('notifications.readAll') }}" method="POST">
                @csrf
                @method('PATCH')

                <button type="submit" class="btn btn-green">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @forelse ($notifications as $notification)
        <div class="notification-card {{ !$notification->sudah_dibaca ? 'unread' : '' }}">

            <div class="notification-content">

                @if (!$notification->sudah_dibaca)
                    <span class="status">Belum dibaca</span>
                @else
                    <span class="status">Sudah dibaca</span>
                @endif

                <h3>{{ $notification->judul }}</h3>

                <p>{{ $notification->pesan }}</p>

                <span class="notification-meta">
                    Jenis: {{ ucfirst($notification->jenis_notifikasi ?? 'Informasi') }}
                    |
                    {{ $notification->created_at?->format('d M Y, H:i') ?? '-' }}
                </span>

            </div>

            @if (!$notification->sudah_dibaca)
                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-light">
                        Tandai Dibaca
                    </button>
                </form>
            @endif

        </div>
    @empty
        <div class="empty">
            <h3>Belum Ada Notifikasi</h3>
            <p>Notifikasi aktivitas akunmu akan muncul di halaman ini.</p>
        </div>
    @endforelse

</div>
</body>
</html>
