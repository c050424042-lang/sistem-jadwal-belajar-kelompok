@extends('layouts.app')

@section('title', 'Notifikasi')

@section('content')
<style>
    .notification-item {
        padding: 15px 20px;
        border-radius: 12px;
        margin-bottom: 10px;
        transition: all 0.3s ease;
        cursor: pointer;
        border-left: 4px solid transparent;
    }
    .notification-item:hover {
        transform: translateX(5px);
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    .notification-item.unread {
        background: #ebf4ff;
        border-left-color: #4facfe;
    }
    .notification-item.read {
        background: #f8fafc;
        border-left-color: #cbd5e0;
    }
    .notification-item .notif-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .notification-item .notif-icon.reminder { background: #dbeafe; color: #2563eb; }
    .notification-item .notif-icon.schedule_created { background: #d1fae5; color: #059669; }
    .notification-item .notif-icon.schedule_updated { background: #fef3c7; color: #d97706; }
    .notification-item .notif-icon.schedule_cancelled { background: #fee2e2; color: #dc2626; }
    .notification-item .notif-icon.dosen_comment { background: #ede9fe; color: #7c3aed; }
    .notification-item .notif-icon.member_joined { background: #dbeafe; color: #2563eb; }
    .notification-item .notif-icon.announcement { background: #fce4ec; color: #e91e63; }

    .filter-btn {
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .filter-btn:hover {
        transform: scale(1.05);
    }
    .filter-btn.active {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }
</style>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
        <h5>
            <i class="fas fa-bell"></i> Notifikasi
            @if($unreadCount > 0)
                <span class="badge bg-danger ms-2">{{ $unreadCount }} Baru</span>
            @endif
        </h5>
        <div class="d-flex gap-2 flex-wrap">
            <!-- Filter -->
            <div class="btn-group btn-group-sm">
                <button class="btn btn-outline-secondary filter-btn active" data-filter="all">Semua</button>
                <button class="btn btn-outline-secondary filter-btn" data-filter="reminder">Pengingat</button>
                <button class="btn btn-outline-secondary filter-btn" data-filter="dosen_comment">Dosen</button>
                <button class="btn btn-outline-secondary filter-btn" data-filter="announcement">Pengumuman</button>
            </div>
            
            @if($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST" class="d-inline">
                @csrf
                @method('PUT')
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-check-double"></i> Tandai Semua Dibaca
                </button>
            </form>
            @endif
            <form action="{{ route('notifications.destroy-all') }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus semua notifikasi?')">
                    <i class="fas fa-trash"></i> Hapus Semua
                </button>
            </form>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($notifications->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-bell-slash fa-4x text-muted mb-3" style="opacity:0.3;"></i>
                <p class="text-muted">Tidak ada notifikasi</p>
            </div>
        @else
            <div id="notificationList">
                @foreach($notifications as $notif)
                <div class="notification-item {{ $notif->is_read ? 'read' : 'unread' }}" data-type="{{ $notif->type }}">
                    <div class="d-flex align-items-start gap-3">
                        <div class="notif-icon {{ $notif->type }}">
                            @if($notif->type == 'reminder') <i class="fas fa-clock"></i>
                            @elseif($notif->type == 'schedule_created') <i class="fas fa-calendar-plus"></i>
                            @elseif($notif->type == 'schedule_updated') <i class="fas fa-calendar-edit"></i>
                            @elseif($notif->type == 'schedule_cancelled') <i class="fas fa-calendar-times"></i>
                            @elseif($notif->type == 'dosen_comment') <i class="fas fa-chalkboard-teacher"></i>
                            @elseif($notif->type == 'member_joined') <i class="fas fa-user-plus"></i>
                            @elseif($notif->type == 'announcement') <i class="fas fa-bullhorn"></i>
                            @else <i class="fas fa-bell"></i> @endif
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <div class="fw-bold {{ $notif->is_read ? 'text-muted' : '' }}">
                                        {{ $notif->title }}
                                        @if(!$notif->is_read)
                                            <span class="badge bg-primary ms-2" style="font-size:0.6rem;">NEW</span>
                                        @endif
                                    </div>
                                    <div class="text-muted small">{{ $notif->body }}</div>
                                    <div class="text-muted small mt-1">
                                        <i class="far fa-clock"></i> {{ $notif->created_at->format('d/m/Y H:i') }}
                                        ({{ $notif->created_at->diffForHumans() }})
                                    </div>
                                </div>
                                <div class="d-flex gap-1">
                                    @if(!$notif->is_read)
                                        <form action="{{ route('notifications.read', $notif->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-sm btn-primary" title="Tandai Dibaca">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($notif->schedule_id)
                                        <a href="{{ route('schedules.show', $notif->schedule_id) }}" class="btn btn-sm btn-outline-primary" title="Lihat Jadwal">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    @endif
                                    <form action="{{ route('notifications.destroy', $notif->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Hapus notifikasi?')" title="Hapus">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-3">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    $(document).ready(function() {
        // ============================================
        // FILTER NOTIFICATION BY TYPE
        // ============================================
        $('.filter-btn').click(function() {
            const filter = $(this).data('filter');
            
            // Update active button
            $('.filter-btn').removeClass('active');
            $(this).addClass('active');
            
            // Filter notifications
            $('#notificationList .notification-item').each(function() {
                if (filter === 'all') {
                    $(this).show();
                } else {
                    const type = $(this).data('type');
                    if (type === filter) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                }
            });
        });

        // ============================================
        // AUTO REFRESH UNREAD COUNT (SETIAP 30 DETIK)
        // ============================================
        setInterval(function() {
            $.ajax({
                url: "{{ route('notifications.unread') }}",
                type: 'GET',
                success: function(response) {
                    const badge = $('.badge.bg-danger');
                    if (response.count > 0) {
                        badge.text(response.count).show();
                    } else {
                        badge.hide();
                    }
                }
            });
        }, 30000);
    });
</script>
@endsection