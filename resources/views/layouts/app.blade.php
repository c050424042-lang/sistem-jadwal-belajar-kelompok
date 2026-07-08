<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Jadwal Belajar Kelompok - Poliban')</title>
    
    <!-- FONT PROFESIONAL -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Poppins:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- BOOTSTRAP & ICONS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', 'Poppins', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f0f2f5;
            color: #1a1a2e;
        }
        h1, h2, h3, h4, h5, h6 {
            font-family: 'Poppins', 'Inter', sans-serif;
            font-weight: 600;
        }
        
        /* ============================================
           NAVBAR SUPER PROFESIONAL
        ============================================ */
        .navbar-super {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            padding: 12px 0;
            box-shadow: 0 4px 30px rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        
        .navbar-super .navbar-brand {
            font-family: 'Poppins', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            color: white;
            letter-spacing: -0.3px;
        }
        
        .navbar-super .navbar-brand .brand-icon {
            background: linear-gradient(135deg, #667eea, #764ba2);
            padding: 8px 12px;
            border-radius: 10px;
            margin-right: 10px;
            display: inline-block;
            box-shadow: 0 4px 15px rgba(102,126,234,0.3);
        }
        
        .navbar-super .navbar-brand .brand-icon i {
            font-size: 0.9rem;
        }
        
        .navbar-super .navbar-brand .brand-text {
            background: linear-gradient(135deg, #ffffff, #a8b5ff);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .navbar-super .navbar-brand .brand-text span {
            color: #667eea;
            -webkit-text-fill-color: #667eea;
        }
        
        .navbar-super .nav-link {
            color: rgba(255,255,255,0.6);
            font-weight: 500;
            font-size: 0.85rem;
            padding: 8px 16px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
            letter-spacing: 0.3px;
        }
        
        .navbar-super .nav-link:hover {
            color: white;
            background: rgba(255,255,255,0.08);
        }
        
        .navbar-super .nav-link.active {
            color: white;
            background: rgba(255,255,255,0.12);
            box-shadow: inset 0 2px 0 #667eea;
        }
        
        .navbar-super .nav-link i {
            margin-right: 6px;
            font-size: 0.8rem;
        }
        
        .navbar-super .dropdown-toggle::after {
            color: rgba(255,255,255,0.4);
        }
        
        .navbar-super .dropdown-menu {
            background: rgba(26,26,46,0.98);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.05);
            border-radius: 12px;
            padding: 8px 0;
            box-shadow: 0 20px 60px rgba(0,0,0,0.5);
        }
        
        .navbar-super .dropdown-item {
            color: rgba(255,255,255,0.7);
            font-size: 0.85rem;
            padding: 10px 20px;
            transition: all 0.3s ease;
            font-family: 'Inter', sans-serif;
        }
        
        .navbar-super .dropdown-item:hover {
            background: rgba(102,126,234,0.15);
            color: white;
        }
        
        .navbar-super .dropdown-item i {
            width: 20px;
            color: #667eea;
        }
        
        /* ============================================
           USER PROFILE DROPDOWN
        ============================================ */
        .user-dropdown .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255,255,255,0.2);
            margin-right: 8px;
        }
        
        .user-dropdown .user-name {
            color: white;
            font-weight: 500;
            font-size: 0.85rem;
            font-family: 'Inter', sans-serif;
        }
        
        .user-dropdown .user-role-badge {
            background: rgba(102,126,234,0.2);
            color: #667eea;
            font-size: 0.55rem;
            padding: 2px 10px;
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        /* ============================================
           NOTIFICATION DROPDOWN
        ============================================ */
        .notification-dropdown-menu {
            width: 480px;
            max-height: 500px;
            padding: 0;
            border: none;
            border-radius: 16px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            background: rgba(26,26,46,0.98);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.05);
        }

        .notification-item {
            padding: 14px 20px;
            transition: all 0.3s ease;
            cursor: pointer;
            border-left: 4px solid transparent;
            text-decoration: none;
            color: rgba(255,255,255,0.8);
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .notification-item:hover {
            background: rgba(255,255,255,0.05);
        }

        .notification-item.unread {
            background: rgba(102,126,234,0.1);
            border-left-color: #667eea;
        }

        .notification-item .notif-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .notification-item .notif-icon.reminder { background: rgba(37,99,235,0.2); color: #60a5fa; }
        .notification-item .notif-icon.schedule_created { background: rgba(5,150,105,0.2); color: #34d399; }
        .notification-item .notif-icon.schedule_updated { background: rgba(217,119,6,0.2); color: #fbbf24; }
        .notification-item .notif-icon.schedule_cancelled { background: rgba(220,38,38,0.2); color: #f87171; }
        .notification-item .notif-icon.dosen_comment { background: rgba(124,58,237,0.2); color: #a78bfa; }
        .notification-item .notif-icon.member_joined { background: rgba(37,99,235,0.2); color: #60a5fa; }
        .notification-item .notif-icon.announcement { background: rgba(233,30,99,0.2); color: #f472b6; }

        .dropdown-header-custom {
            padding: 16px 20px;
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            border-radius: 16px 16px 0 0;
        }

        .dropdown-footer-custom {
            padding: 12px 20px;
            background: rgba(255,255,255,0.03);
            border-radius: 0 0 16px 16px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }

        .notification-scroll::-webkit-scrollbar {
            width: 4px;
        }

        .notification-scroll::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.05);
        }

        .notification-scroll::-webkit-scrollbar-thumb {
            background: #667eea;
            border-radius: 10px;
        }

        /* ============================================
           ALERT ANIMATION
        ============================================ */
        .alert {
            animation: slideDown 0.5s ease-out;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ============================================
           TOAST NOTIFICATION
        ============================================ */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .toast-notification {
            background: rgba(26,26,46,0.95);
            backdrop-filter: blur(20px);
            border-radius: 12px;
            padding: 15px 20px;
            margin-bottom: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            min-width: 300px;
            max-width: 400px;
            animation: slideInRight 0.5s ease, fadeOut 0.5s ease 4.5s forwards;
            border-left: 4px solid #667eea;
            color: white;
        }
        .toast-notification .toast-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .toast-notification .toast-icon.success { background: rgba(5,150,105,0.2); color: #34d399; }
        .toast-notification .toast-icon.warning { background: rgba(217,119,6,0.2); color: #fbbf24; }
        .toast-notification .toast-icon.info { background: rgba(37,99,235,0.2); color: #60a5fa; }
        .toast-notification .toast-icon.danger { background: rgba(220,38,38,0.2); color: #f87171; }

        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; transform: translateX(0); }
            to { opacity: 0; transform: translateX(100%); }
        }

        @media (max-width: 768px) {
            .navbar-super .navbar-brand { font-size: 0.9rem; }
            .navbar-super .navbar-brand .brand-icon { padding: 5px 8px; }
            .navbar-super .nav-link { font-size: 0.8rem; padding: 6px 12px; }
            .notification-dropdown-menu { width: 340px; }
        }
        footer {
            margin-top: 50px;
        }
        footer .badge {
            font-size: 0.7rem;
            padding: 4px 10px;
        }
        
        .badge.bg-danger {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
    </style>
</head>
<body>
    @auth
    <nav class="navbar navbar-expand-lg navbar-super">
        <div class="container">
            <!-- BRAND -->
            <a class="navbar-brand" href="{{ url('/dashboard') }}">
                <span class="brand-icon"><i class="fas fa-users"></i></span>
                <span class="brand-text">Sistem <span>Jadwal</span> Belajar</span>
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon" style="filter: brightness(0) invert(1);"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <!-- MENU -->
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
                           href="{{ route('dashboard') }}">
                            <i class="fas fa-th-large"></i> Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('groups.*') ? 'active' : '' }}" 
                           href="{{ route('groups.index') }}">
                            <i class="fas fa-users"></i> Kelompok
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('schedules.*') ? 'active' : '' }}" 
                           href="{{ route('schedules.index') }}">
                            <i class="fas fa-calendar-alt"></i> Jadwal
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('courses.*') || request()->routeIs('rooms.*') ? 'active' : '' }}" 
                           href="#" id="masterDataDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-database"></i> Master Data
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('courses.*') ? 'active' : '' }}" 
                                   href="{{ route('courses.index') }}">
                                    <i class="fas fa-book"></i> Mata Kuliah
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item {{ request()->routeIs('rooms.*') ? 'active' : '' }}" 
                                   href="{{ route('rooms.index') }}">
                                    <i class="fas fa-door-open"></i> Ruangan
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>

                <!-- RIGHT SIDE -->
                <ul class="navbar-nav align-items-center">
                    <!-- NOTIFICATION -->
                    <li class="nav-item dropdown">
                        <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="padding: 8px 12px;">
                            <i class="fas fa-bell" style="font-size: 1.1rem;"></i>
                            @php
                                $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                                      style="font-size: 9px; padding: 3px 6px; margin-top: -2px; animation: pulse 1.5s infinite;">
                                    {{ $unreadCount }}
                                </span>
                            @endif
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg notification-dropdown-menu">
                            <!-- HEADER -->
                            <li class="dropdown-header-custom d-flex justify-content-between align-items-center">
                                <span style="font-weight: 700; font-size: 1rem;">
                                    <i class="fas fa-bell me-2"></i>Notifikasi
                                </span>
                                @if($unreadCount > 0)
                                    <a href="{{ route('notifications.read-all') }}" 
                                       class="text-white small" 
                                       style="text-decoration: none; background: rgba(255,255,255,0.15); padding: 4px 14px; border-radius: 20px; font-size: 0.7rem;"
                                       onclick="event.preventDefault(); document.getElementById('mark-all-read-form').submit();">
                                        <i class="fas fa-check-double me-1"></i> Tandai Semua
                                    </a>
                                    <form id="mark-all-read-form" action="{{ route('notifications.read-all') }}" method="POST" class="d-none">
                                        @csrf
                                        @method('PUT')
                                    </form>
                                @endif
                            </li>
                            
                            <!-- LIST -->
                            <li style="padding: 0; max-height: 350px; overflow-y: auto;" class="notification-scroll">
                                @php
                                    $latestNotifications = Auth::user()->notifications()->latest()->limit(10)->get();
                                @endphp
                                
                                @if($latestNotifications->isEmpty())
                                    <li class="text-center py-5 text-white-50" style="font-size: 0.9rem;">
                                        <i class="fas fa-bell-slash fa-3x d-block mb-3" style="opacity: 0.3;"></i>
                                        Tidak ada notifikasi
                                    </li>
                                @else
                                    @foreach($latestNotifications as $notif)
                                    <li>
                                        <a class="dropdown-item notification-item {{ $notif->is_read ? '' : 'unread' }}" 
                                           href="{{ route('notifications.read', $notif->id) }}" 
                                           onclick="event.preventDefault(); window.location.href='{{ route('schedules.show', $notif->schedule_id ?? '#') }}'"
                                           style="padding: 14px 20px; border-bottom: 1px solid rgba(255,255,255,0.05); display: flex; align-items: flex-start; gap: 12px;">
                                            
                                            <span class="notif-icon {{ $notif->type }}">
                                                @if($notif->type == 'reminder') <i class="fas fa-clock"></i>
                                                @elseif($notif->type == 'schedule_created') <i class="fas fa-calendar-plus"></i>
                                                @elseif($notif->type == 'schedule_updated') <i class="fas fa-calendar-edit"></i>
                                                @elseif($notif->type == 'schedule_cancelled') <i class="fas fa-calendar-times"></i>
                                                @elseif($notif->type == 'dosen_comment') <i class="fas fa-chalkboard-teacher"></i>
                                                @elseif($notif->type == 'member_joined') <i class="fas fa-user-plus"></i>
                                                @elseif($notif->type == 'announcement') <i class="fas fa-bullhorn"></i>
                                                @else <i class="fas fa-bell"></i> @endif
                                            </span>
                                            
                                            <div class="flex-grow-1" style="min-width: 0;">
                                                <div class="d-flex justify-content-between align-items-start">
                                                    <div class="fw-bold small" style="{{ $notif->is_read ? 'color: rgba(255,255,255,0.4);' : 'color: white;' }}">
                                                        {{ $notif->title }}
                                                        @if(!$notif->is_read)
                                                            <span class="badge bg-primary ms-1" style="font-size: 0.45rem; padding: 2px 8px;">NEW</span>
                                                        @endif
                                                    </div>
                                                    <small class="text-white-50" style="font-size: 0.55rem; flex-shrink: 0; margin-left: 8px;">
                                                        {{ $notif->created_at->diffForHumans() }}
                                                    </small>
                                                </div>
                                                <div class="text-white-50 small" style="font-size: 0.7rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    {{ Str::limit($notif->body, 60) }}
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    @endforeach
                                @endif
                            </li>
                            
                            <!-- FOOTER -->
                            <li class="dropdown-footer-custom">
                                <a href="{{ route('notifications.index') }}" 
                                   class="btn btn-primary btn-sm w-100" 
                                   style="border-radius: 10px; font-weight: 600; padding: 10px; background: linear-gradient(135deg, #667eea, #764ba2); border: none;">
                                    <i class="fas fa-arrow-right me-2"></i> Lihat Semua Notifikasi
                                </a>
                            </li>
                        </ul>
                    </li>

                    <!-- USER PROFILE -->
                    <li class="nav-item dropdown user-dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" style="padding: 6px 12px;">
                            @php
                                $user = Auth::user();
                                $avatarUrl = $user->photo && file_exists(public_path('storage/photos/' . $user->photo)) 
                                    ? asset('storage/photos/' . $user->photo) 
                                    : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=667eea&color=fff&size=32&bold=true';
                            @endphp
                            <img src="{{ $avatarUrl }}" 
                                 alt="{{ $user->name }}" 
                                 class="user-avatar"
                                 onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=667eea&color=fff&size=32&bold=true'">
                            <span class="user-name">{{ $user->name }}</span>
                            <span class="user-role-badge ms-2">{{ $user->role }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile') }}"><i class="fas fa-user"></i> Profil</a></li>
                            <li><a class="dropdown-item" href="{{ route('notifications.index') }}"><i class="fas fa-bell"></i> Notifikasi</a></li>
                            <li><hr class="dropdown-divider" style="border-color: rgba(255,255,255,0.05);"></li>
                            <li>
                                <a class="dropdown-item text-danger" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                    <i class="fas fa-sign-out-alt"></i> Logout
                                </a>
                                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                    @csrf
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <main class="py-4">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('warning'))
                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                    <i class="fas fa-warning"></i> {{ session('warning') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle"></i> {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @yield('content')
        </div>
    </main>

    <!-- TOAST NOTIFICATION CONTAINER -->
    <div class="toast-container" id="toastContainer"></div>

    <!-- FOOTER -->
    <footer class="bg-dark text-center py-3 mt-5 border-top border-secondary" style="border-color: rgba(255,255,255,0.05) !important;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-md-start">
                    <small class="text-secondary">
                        <i class="fas fa-copyright"></i> {{ date('Y') }} 
                        <strong class="text-white-50">Sistem Jadwal Belajar Kelompok</strong>
                        <br>
                        <span style="font-size:0.65rem; color: rgba(255,255,255,0.3);">Politeknik Negeri Banjarmasin</span>
                    </small>
                </div>
                <div class="col-md-6 text-md-end">
                    <small class="text-secondary">
                        <i class="fas fa-laptop-code"></i> Developed by 
                        <strong class="text-primary">Noris</strong> 
                        <span class="badge bg-primary">C050424042</span>
                        <span class="badge bg-info">SIKC</span>
                    </small>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });

        function showToast(title, body, type = 'info') {
            const container = document.getElementById('toastContainer');
            const colors = {
                success: { bg: 'rgba(5,150,105,0.2)', text: '#34d399', icon: 'fa-check-circle', border: '#34d399' },
                warning: { bg: 'rgba(217,119,6,0.2)', text: '#fbbf24', icon: 'fa-exclamation-triangle', border: '#fbbf24' },
                info: { bg: 'rgba(37,99,235,0.2)', text: '#60a5fa', icon: 'fa-info-circle', border: '#60a5fa' },
                danger: { bg: 'rgba(220,38,38,0.2)', text: '#f87171', icon: 'fa-times-circle', border: '#f87171' }
            };
            const color = colors[type] || colors.info;

            const toast = document.createElement('div');
            toast.className = 'toast-notification';
            toast.style.borderLeftColor = color.border;
            toast.innerHTML = `
                <div class="d-flex align-items-start gap-3">
                    <div class="toast-icon ${type}">
                        <i class="fas ${color.icon}"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">${title}</div>
                        <div class="text-secondary">${body}</div>
                    </div>
                    <button class="btn-close btn-close-white" onclick="this.closest('.toast-notification').remove()"></button>
                </div>
            `;
            
            container.appendChild(toast);
            
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 5000);
        }

        function playNotificationSound() {
            try {
                const audio = new Audio('data:audio/wav;base64,UklGRlQAAABXQVZFZm10IBAAAAABAAEAQB8AAEAfAAABAAgAZGF0YQwAAACAgICAgICAsLCwsLCwsEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEBAQEA=');
                audio.volume = 0.3;
                audio.play().catch(() => {});
            } catch(e) {}
        }

        let lastCheck = 0;
        setInterval(function() {
            $.ajax({
                url: "{{ route('notifications.unread') }}",
                type: 'GET',
                success: function(response) {
                    const badge = $('.badge.bg-danger');
                    if (response.count > lastCheck) {
                        playNotificationSound();
                        if (response.data.length > 0) {
                            const latest = response.data[0];
                            showToast(latest.title, latest.body, 'info');
                        }
                    }
                    lastCheck = response.count;
                    if (response.count > 0) {
                        badge.text(response.count).show();
                    } else {
                        badge.hide();
                    }
                }
            });
        }, 30000);
    </script>
    
    @yield('scripts')
</body>
</html>