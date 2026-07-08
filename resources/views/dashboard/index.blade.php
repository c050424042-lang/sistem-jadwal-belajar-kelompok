@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    /* ============================================
       COLORFUL DASHBOARD - VIBRANT
    ============================================ */
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Playfair+Display:wght@400;500;600;700;800;900&display=swap');

    :root {
        --card-blue: #4A6CF7;
        --card-green: #2ECC71;
        --card-purple: #9B59B6;
        --card-pink: #E84393;
        --card-orange: #F39C12;
        --card-red: #E74C3C;
        --card-teal: #1ABC9C;
        --card-gold: #C9A84C;
        --text-white: #FFFFFF;
        --text-dark: #1A1A2E;
        --shadow-card: 0 8px 30px rgba(0,0,0,0.08);
        --shadow-hover: 0 15px 50px rgba(0,0,0,0.12);
    }

    body {
        font-family: 'Inter', sans-serif;
        background: #F0F2F6;
        color: var(--text-dark);
    }

    /* ============================================
       ANIMASI
    ============================================ */
    @keyframes gradientShift {
        0% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
        100% { background-position: 0% 50%; }
    }

    @keyframes rainbowMove {
        0% { background-position: 0% 0%; }
        100% { background-position: 300% 0%; }
    }

    @keyframes spinRing {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    @keyframes fadeInColorful {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }

    @keyframes pulseDot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.4; transform: scale(0.8); }
    }

    .animate-colorful {
        animation: fadeInColorful 0.7s ease forwards;
    }

    .animate-colorful:nth-child(1) { animation-delay: 0.05s; }
    .animate-colorful:nth-child(2) { animation-delay: 0.1s; }
    .animate-colorful:nth-child(3) { animation-delay: 0.15s; }
    .animate-colorful:nth-child(4) { animation-delay: 0.2s; }

    /* ============================================
       HEADER
    ============================================ */
    .header-colorful {
        background: linear-gradient(135deg, #0A1628 0%, #1A2A4A 40%, #0F3460 100%);
        border-radius: 20px;
        padding: 0;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(201,168,76,0.08);
        box-shadow: 0 10px 40px rgba(0,0,0,0.15);
        min-height: 200px;
    }

    .header-colorful .campus-image {
        position: absolute;
        right: 0;
        top: 0;
        width: 55%;
        height: 100%;
        z-index: 0;
        object-fit: cover;
        opacity: 0.06;
        border-radius: 0 20px 20px 0;
        filter: grayscale(0.2) brightness(0.5) sepia(0.1);
    }

    .header-colorful .campus-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .header-colorful .rainbow-line {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #4A6CF7, #2ECC71, #F39C12, #E84393, #9B59B6, #4A6CF7);
        background-size: 300% 100%;
        animation: rainbowMove 4s linear infinite;
        z-index: 2;
    }

    .header-colorful .header-content {
        position: relative;
        z-index: 2;
        padding: 32px 40px;
    }

    .header-colorful .student-avatar {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        border: 4px solid #4A6CF7;
        object-fit: cover;
        padding: 3px;
        box-shadow: 0 4px 30px rgba(74,108,247,0.2);
        background: #0A1628;
        transition: all 0.3s ease;
    }

    .header-colorful .student-avatar:hover {
        transform: scale(1.05);
        border-color: #E84393;
        box-shadow: 0 8px 40px rgba(232,67,147,0.2);
    }

    .header-colorful .avatar-ring {
        position: absolute;
        top: -6px;
        left: -6px;
        right: -6px;
        bottom: -6px;
        border-radius: 50%;
        border: 2px solid transparent;
        background: linear-gradient(135deg, #4A6CF7, #E84393, #F39C12, #2ECC71) border-box;
        -webkit-mask: linear-gradient(#fff 0 0) padding-box, linear-gradient(#fff 0 0);
        -webkit-mask-composite: xor;
        mask-composite: exclude;
        animation: spinRing 6s linear infinite;
    }

    .header-colorful .greeting-text {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 2.4rem;
        color: #FFFFFF;
        letter-spacing: 0.5px;
        line-height: 1.2;
    }

    .header-colorful .greeting-text .colorful-name {
        background: linear-gradient(135deg, #4A6CF7, #E84393, #F39C12, #2ECC71);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-size: 300% 300%;
        animation: gradientShift 4s ease-in-out infinite;
        background-clip: text;
        font-size: 2.6rem;
    }

    .header-colorful .greeting-sub {
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        font-size: 0.95rem;
        color: rgba(255,255,255,0.5);
        margin-top: 2px;
        letter-spacing: 0.3px;
    }

    .header-colorful .greeting-sub i {
        color: #4A6CF7;
    }

    .header-colorful .info-badge {
        padding: 4px 16px;
        border-radius: 30px;
        font-size: 0.75rem;
        font-weight: 500;
        color: rgba(255,255,255,0.6);
        display: inline-block;
    }

    .header-colorful .badge-blue { background: rgba(74,108,247,0.12); border: 1px solid rgba(74,108,247,0.05); }
    .header-colorful .badge-green { background: rgba(46,204,113,0.12); border: 1px solid rgba(46,204,113,0.05); }
    .header-colorful .badge-purple { background: rgba(155,89,182,0.12); border: 1px solid rgba(155,89,182,0.05); }
    .header-colorful .badge-gold { background: rgba(201,168,76,0.15); border: 1px solid rgba(201,168,76,0.05); color: #C9A84C; font-weight: 600; }

    .header-colorful .avatar-wrapper {
        position: relative;
        display: inline-block;
        flex-shrink: 0;
    }

    /* ============================================
       STATISTIK CARDS
    ============================================ */
    .stat-colorful {
        border-radius: 16px;
        padding: 28px 30px;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        height: 100%;
        position: relative;
        overflow: hidden;
        color: #FFFFFF;
        box-shadow: var(--shadow-card);
    }

    .stat-colorful:hover {
        transform: translateY(-8px) scale(1.01);
        box-shadow: var(--shadow-hover);
    }

    .stat-colorful .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        margin-bottom: 14px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        transition: all 0.4s ease;
        border: 1px solid rgba(255,255,255,0.1);
    }

    .stat-colorful:hover .stat-icon {
        transform: scale(1.05) rotate(-5deg);
        background: rgba(255,255,255,0.25);
    }

    .stat-colorful .stat-number {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 2.8rem;
        color: #FFFFFF;
        line-height: 1;
        text-shadow: 0 2px 20px rgba(0,0,0,0.05);
    }

    .stat-colorful .stat-label {
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        font-size: 0.95rem;
        color: rgba(255,255,255,0.85);
        margin-top: 4px;
        opacity: 0.9;
    }

    .stat-colorful .stat-change {
        font-size: 0.7rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        margin-top: 8px;
        font-family: 'Inter', sans-serif;
        padding: 3px 14px;
        border-radius: 20px;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.05);
        color: #FFFFFF;
    }

    .stat-colorful .stat-trend {
        position: absolute;
        right: 16px;
        top: 16px;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 3px 14px;
        border-radius: 20px;
        font-family: 'Inter', sans-serif;
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.05);
        color: #FFFFFF;
    }

    .stat-colorful .motif-icon {
        position: absolute;
        right: 10px;
        bottom: 10px;
        font-size: 4rem;
        opacity: 0.06;
        z-index: 0;
        color: #FFFFFF;
    }

    .stat-colorful .pattern-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
        pointer-events: none;
        opacity: 0.03;
        background-image: 
            repeating-linear-gradient(45deg, 
                transparent, transparent 20px,
                rgba(255,255,255,0.03) 20px, rgba(255,255,255,0.03) 21px
            ),
            repeating-linear-gradient(-45deg, 
                transparent, transparent 20px,
                rgba(255,255,255,0.03) 20px, rgba(255,255,255,0.03) 21px
            );
        background-size: 20px 20px, 20px 20px;
    }

    .stat-colorful.bg-blue { background: linear-gradient(135deg, #4A6CF7, #6C8AF8); }
    .stat-colorful.bg-green { background: linear-gradient(135deg, #2ECC71, #58D68D); }
    .stat-colorful.bg-purple { background: linear-gradient(135deg, #9B59B6, #AF7AC5); }
    .stat-colorful.bg-pink { background: linear-gradient(135deg, #E84393, #F06292); }

    /* ============================================
       STATISTIK MINI
    ============================================ */
    .stat-mini-colorful {
        border-radius: 14px;
        padding: 20px 24px;
        text-align: center;
        box-shadow: var(--shadow-card);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        height: 100%;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        color: #FFFFFF;
    }

    .stat-mini-colorful:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-hover);
    }

    .stat-mini-colorful .stat-number {
        font-family: 'Playfair Display', serif;
        font-weight: 800;
        font-size: 2.2rem;
        color: #FFFFFF;
        position: relative;
        z-index: 1;
    }

    .stat-mini-colorful .stat-label {
        font-family: 'Inter', sans-serif;
        font-weight: 500;
        font-size: 0.75rem;
        color: rgba(255,255,255,0.85);
        margin-top: 4px;
        position: relative;
        z-index: 1;
    }

    .stat-mini-colorful .stat-icon {
        font-size: 1.5rem;
        margin-bottom: 6px;
        color: rgba(255,255,255,0.85);
        position: relative;
        z-index: 1;
    }

    .stat-mini-colorful .mini-motif {
        position: absolute;
        right: 5px;
        bottom: 5px;
        font-size: 2.5rem;
        opacity: 0.06;
        color: #FFFFFF;
        z-index: 0;
    }

    .stat-mini-colorful .pattern-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        z-index: 0;
        pointer-events: none;
        opacity: 0.03;
        background-image: 
            repeating-linear-gradient(45deg, 
                transparent, transparent 15px,
                rgba(255,255,255,0.03) 15px, rgba(255,255,255,0.03) 16px
            ),
            repeating-linear-gradient(-45deg, 
                transparent, transparent 15px,
                rgba(255,255,255,0.03) 15px, rgba(255,255,255,0.03) 16px
            );
        background-size: 15px 15px, 15px 15px;
    }

    .stat-mini-colorful.bg-blue { background: linear-gradient(135deg, #4A6CF7, #6C8AF8); }
    .stat-mini-colorful.bg-green { background: linear-gradient(135deg, #2ECC71, #58D68D); }
    .stat-mini-colorful.bg-orange { background: linear-gradient(135deg, #F39C12, #F7DC6F); }
    .stat-mini-colorful.bg-purple { background: linear-gradient(135deg, #9B59B6, #AF7AC5); }

    /* ============================================
       CARD
    ============================================ */
    .card-colorful {
        background: #FFFFFF;
        border-radius: 16px;
        box-shadow: var(--shadow-card);
        border: 1px solid rgba(0,0,0,0.04);
        transition: all 0.3s ease;
        overflow: hidden;
    }

    .card-colorful:hover {
        box-shadow: var(--shadow-hover);
        border-color: rgba(74,108,247,0.05);
    }

    .card-colorful .card-header {
        background: transparent;
        border-bottom: 1px solid rgba(0,0,0,0.04);
        padding: 18px 24px;
        font-weight: 700;
        font-size: 1.1rem;
        color: var(--text-dark);
        font-family: 'Inter', sans-serif;
    }

    .card-colorful .card-header .header-icon {
        width: 36px;
        height: 36px;
        border-radius: 12px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 12px;
        font-size: 1rem;
        color: #FFFFFF;
    }

    .card-colorful .card-header .header-icon.blue { background: #4A6CF7; }
    .card-colorful .card-header .header-icon.green { background: #2ECC71; }
    .card-colorful .card-header .header-icon.gold { background: #C9A84C; }
    .card-colorful .card-header .header-icon.purple { background: #9B59B6; }

    .card-colorful .card-body { padding: 24px; }

    /* ============================================
       JADWAL ITEM
    ============================================ */
    .schedule-colorful {
        padding: 16px 20px;
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 10px;
        background: #F8FAFC;
        border: 1px solid rgba(0,0,0,0.04);
        border-left: 4px solid transparent;
    }

    .schedule-colorful:hover {
        background: #F0F4FF;
        transform: translateX(4px);
    }

    .schedule-colorful .fw-bold {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 1.05rem;
        color: var(--text-dark);
    }

    .schedule-colorful .text-muted {
        color: #6B7A8A !important;
        font-size: 0.8rem;
        font-weight: 500;
    }

    .schedule-colorful.status-upcoming { border-left-color: #4A6CF7; }
    .schedule-colorful.status-ongoing { border-left-color: #F39C12; }
    .schedule-colorful.status-done { border-left-color: #2ECC71; }
    .schedule-colorful.status-cancelled { border-left-color: #E74C3C; }

    /* ============================================
       NOTIFIKASI
    ============================================ */
    .notification-colorful {
        padding: 14px 18px;
        border-radius: 12px;
        transition: all 0.3s ease;
        cursor: pointer;
        margin-bottom: 8px;
        background: #F8FAFC;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .notification-colorful:hover {
        background: #F0F4FF;
        transform: translateX(4px);
    }

    .notification-colorful.unread {
        background: #EEF2FF;
        border-left: 3px solid #4A6CF7;
    }

    .notification-colorful .fw-bold {
        font-weight: 700;
        font-size: 0.95rem;
        color: var(--text-dark);
    }

    .notification-colorful .text-muted {
        font-size: 0.75rem;
        font-weight: 500;
        color: #6B7A8A;
    }

    /* ============================================
       TOP KELOMPOK
    ============================================ */
    .top-colorful {
        text-align: center;
        padding: 18px 12px;
        border-radius: 14px;
        background: #F8FAFC;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
        border: 1px solid rgba(0,0,0,0.04);
    }

    .top-colorful:hover {
        transform: translateY(-4px);
        border-color: #4A6CF7;
        box-shadow: var(--shadow-hover);
        background: #EEF2FF;
    }

    .top-colorful .group-name {
        font-family: 'Inter', sans-serif;
        font-weight: 700;
        font-size: 0.8rem;
        color: var(--text-dark);
    }

    .top-colorful .group-stats {
        font-size: 0.65rem;
        font-weight: 500;
        color: #6B7A8A;
        font-family: 'Inter', sans-serif;
    }

    .chart-container { position: relative; height: 320px; width: 100%; }

    @media (max-width: 768px) {
        .header-colorful .greeting-text { font-size: 1.6rem; }
        .header-colorful .greeting-text .colorful-name { font-size: 1.8rem; }
        .header-colorful .header-content { padding: 20px; }
        .header-colorful .campus-image { width: 100%; opacity: 0.03; }
        .header-colorful .student-avatar { width: 60px; height: 60px; }
        .header-colorful .info-badge { font-size: 0.65rem; padding: 3px 10px; }
        .stat-colorful .stat-number { font-size: 2.2rem; }
        .stat-colorful { padding: 20px; }
        .chart-container { height: 200px; }
        .header-colorful .greeting-sub { font-size: 0.8rem; }
    }
</style>

<!-- ============================================ -->
<!-- HEADER - AVATAR SEJAJAR DENGAN TEKS -->
<!-- ============================================ -->
<div class="header-colorful animate-colorful">
    <div class="campus-image">
        <img src="https://images.unsplash.com/photo-1562774053-701939374585?w=1600&h=400&fit=crop&q=80" 
             alt="Politeknik Negeri Banjarmasin"
             onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%221600%22 height=%22400%22%3E%3Crect fill=%22%230A1628%22 width=%221600%22 height=%22400%22/%3E%3Ctext x=%22800%22 y=%22200%22 text-anchor=%22middle%22 fill=%22%234A6CF7%22 font-size=%2224%22 font-family=%22Inter%22%3E🏛️ Politeknik Negeri Banjarmasin%3C/text%3E%3C/svg%3E'">
    </div>

    <div class="rainbow-line"></div>

    <div class="header-content">
        <div class="row align-items-center">
            <div class="col-md-12">
                <div class="d-flex align-items-center gap-4 flex-wrap">
                    @php
                        $user = Auth::user();
                        $avatarUrl = $user->photo && file_exists(public_path('storage/photos/' . $user->photo)) 
                            ? asset('storage/photos/' . $user->photo) 
                            : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=4A6CF7&color=fff&size=100&bold=true';
                        date_default_timezone_set('Asia/Makassar');
                        $now = new DateTime();
                        $days = ['Monday'=>'Senin','Tuesday'=>'Selasa','Wednesday'=>'Rabu','Thursday'=>'Kamis','Friday'=>'Jumat','Saturday'=>'Sabtu','Sunday'=>'Minggu'];
                        $months = ['January'=>'Januari','February'=>'Februari','March'=>'Maret','April'=>'April','May'=>'Mei','June'=>'Juni','July'=>'Juli','August'=>'Agustus','September'=>'September','October'=>'Oktober','November'=>'November','December'=>'Desember'];
                        $dayName = $days[$now->format('l')] ?? $now->format('l');
                        $monthName = $months[$now->format('F')] ?? $now->format('F');
                        $fullDate = $dayName . ', ' . $now->format('d') . ' ' . $monthName . ' ' . $now->format('Y');
                        $formattedTime = $now->format('H:i');
                    @endphp

                    <!-- AVATAR - SEJAJAR KIRI -->
                    <div class="avatar-wrapper">
                        <img src="{{ $avatarUrl }}" 
                             alt="{{ $user->name }}" 
                             class="student-avatar"
                             onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4A6CF7&color=fff&size=100&bold=true'">
                        <div class="avatar-ring"></div>
                    </div>

                    <!-- TEKS - SEJAJAR KANAN -->
                    <div style="flex: 1; min-width: 0;">
                        <!-- SELAMAT DATANG -->
                        <div class="greeting-text">
                            👋 Selamat Datang, <br>
                            <span class="colorful-name">{{ $user->name }}</span>
                        </div>
                        
                        <!-- SUB TITLE -->
                        <div class="greeting-sub">
                            <i class="fas fa-university me-2" style="color: #4A6CF7;"></i> 
                            Politeknik Negeri Banjarmasin — Sistem Jadwal Belajar Kelompok
                        </div>
                        
                        <!-- INFO BADGE -->
                        <div class="mt-2 d-flex flex-wrap gap-2">
                            <span class="info-badge badge-blue">
                                <i class="fas fa-flag me-1" style="color: #4A6CF7;"></i> {{ $fullDate }}
                            </span>
                            <span class="info-badge badge-green">
                                <i class="fas fa-clock me-1" style="color: #2ECC71;"></i> {{ $formattedTime }} WITA
                            </span>
                            <span class="info-badge badge-purple">
                                <i class="fas fa-graduation-cap me-1" style="color: #9B59B6;"></i> Semester Genap 2025/2026
                            </span>
                            <span class="info-badge badge-gold">
                                <i class="fas fa-calendar-check me-1"></i> Sistem Jadwal
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- STATISTIK CARDS -->
<!-- ============================================ -->
<div class="row g-4 mb-4">
    <div class="col-xl-3 col-md-6 animate-colorful">
        <div class="stat-colorful bg-blue" onclick="window.location='{{ route('groups.index') }}'">
            <div class="pattern-overlay"></div>
            <div class="motif-icon"><i class="fas fa-users"></i></div>
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $totalGroups }}</div>
            <div class="stat-label">Total Kelompok</div>
            <div class="stat-change"><i class="fas fa-arrow-right"></i> Detail</div>
            <span class="stat-trend"><i class="fas fa-arrow-up"></i> 12%</span>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 animate-colorful">
        <div class="stat-colorful bg-green" onclick="window.location='{{ route('schedules.index') }}'">
            <div class="pattern-overlay"></div>
            <div class="motif-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-icon"><i class="fas fa-calendar-alt"></i></div>
            <div class="stat-number">{{ $totalSchedules }}</div>
            <div class="stat-label">Total Jadwal</div>
            <div class="stat-change"><i class="fas fa-arrow-right"></i> Detail</div>
            <span class="stat-trend"><i class="fas fa-minus"></i> 5%</span>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 animate-colorful">
        <div class="stat-colorful bg-purple" onclick="window.location='{{ route('pengguna.list') }}'">
            <div class="pattern-overlay"></div>
            <div class="motif-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-number">{{ $totalUsers }}</div>
            <div class="stat-label">Total Pengguna</div>
            <div class="stat-change"><i class="fas fa-arrow-right"></i> Detail</div>
            <span class="stat-trend"><i class="fas fa-arrow-up"></i> 8%</span>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 animate-colorful">
        <div class="stat-colorful bg-pink" onclick="window.location='{{ route('dosen.list') }}'">
            <div class="pattern-overlay"></div>
            <div class="motif-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-number">{{ $totalDosen }}</div>
            <div class="stat-label">Total Dosen</div>
            <div class="stat-change"><i class="fas fa-arrow-right"></i> Detail</div>
            <span class="stat-trend"><i class="fas fa-arrow-up"></i> 20%</span>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- STATISTIK MINI -->
<!-- ============================================ -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-6 animate-colorful">
        <div class="stat-mini-colorful bg-blue" onclick="window.location='{{ route('groups.index') }}'">
            <div class="pattern-overlay"></div>
            <div class="mini-motif"><i class="fas fa-users"></i></div>
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $activeGroups }}</div>
            <div class="stat-label">Kelompok Aktif</div>
        </div>
    </div>
    <div class="col-md-3 col-6 animate-colorful">
        <div class="stat-mini-colorful bg-green" onclick="window.location='{{ route('schedules.index') }}'">
            <div class="pattern-overlay"></div>
            <div class="mini-motif"><i class="fas fa-calendar-plus"></i></div>
            <div class="stat-icon"><i class="fas fa-calendar-plus"></i></div>
            <div class="stat-number">{{ $upcomingSchedules }}</div>
            <div class="stat-label">Jadwal Akan Datang</div>
        </div>
    </div>
    <div class="col-md-3 col-6 animate-colorful">
        <div class="stat-mini-colorful bg-orange" onclick="window.location='{{ route('schedules.index') }}'">
            <div class="pattern-overlay"></div>
            <div class="mini-motif"><i class="fas fa-check-circle"></i></div>
            <div class="stat-icon"><i class="fas fa-check-circle"></i></div>
            <div class="stat-number">{{ $doneSchedules }}</div>
            <div class="stat-label">Jadwal Selesai</div>
        </div>
    </div>
    <div class="col-md-3 col-6 animate-colorful">
        <div class="stat-mini-colorful bg-purple">
            <div class="pattern-overlay"></div>
            <div class="mini-motif"><i class="fas fa-percent"></i></div>
            <div class="stat-icon"><i class="fas fa-percent"></i></div>
            <div class="stat-number">{{ $attendancePercentage }}%</div>
            <div class="stat-label">Kehadiran</div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- GRAFIK -->
<!-- ============================================ -->
<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card-colorful">
            <div class="card-header">
                <span class="header-icon blue"><i class="fas fa-chart-line"></i></span>
                Statistik Jadwal 7 Hari Terakhir
                <span class="float-end" style="font-weight: 600; font-size: 0.8rem; color: #6B7A8A; background: #F0F2F6; padding: 4px 16px; border-radius: 20px;">
                    <i class="fas fa-calendar-alt me-1"></i> Total {{ $weekTotal }} Jadwal
                </span>
            </div>
            <div class="card-body">
                <div class="chart-container">
                    <canvas id="scheduleChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card-colorful">
            <div class="card-header">
                <span class="header-icon purple"><i class="fas fa-chart-pie"></i></span>
                Status Kehadiran
            </div>
            <div class="card-body">
                <div style="position: relative; height: 240px; width: 100%;">
                    <canvas id="attendanceChart"></canvas>
                </div>
                <div class="row mt-4 text-center">
                    <div class="col-4">
                        <span style="display:inline-block; width:14px; height:14px; background:#2ECC71; border-radius:50%;"></span>
                        <div class="fw-bold mt-1 text-dark" style="font-size: 1.3rem;">{{ $attendancePresent }}</div>
                        <small style="color:#6B7A8A; font-size: 0.75rem; font-weight: 600;">Hadir</small>
                    </div>
                    <div class="col-4">
                        <span style="display:inline-block; width:14px; height:14px; background:#E74C3C; border-radius:50%;"></span>
                        <div class="fw-bold mt-1 text-dark" style="font-size: 1.3rem;">{{ $attendanceAbsent }}</div>
                        <small style="color:#6B7A8A; font-size: 0.75rem; font-weight: 600;">Tidak</small>
                    </div>
                    <div class="col-4">
                        <span style="display:inline-block; width:14px; height:14px; background:#F39C12; border-radius:50%;"></span>
                        <div class="fw-bold mt-1 text-dark" style="font-size: 1.3rem;">{{ $attendanceExcused }}</div>
                        <small style="color:#6B7A8A; font-size: 0.75rem; font-weight: 600;">Izin</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- JADWAL HARI INI & NOTIFIKASI -->
<!-- ============================================ -->
<div class="row g-4">
    <div class="col-lg-7">
        <div class="card-colorful">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <span class="header-icon blue"><i class="fas fa-calendar-day"></i></span>
                    Jadwal Hari Ini <span class="badge ms-2" style="background:#EEF2FF;color:#4A6CF7;border:1px solid rgba(74,108,247,0.05);font-size:0.7rem;font-weight:600;">{{ $todayCount }}</span>
                </div>
                <a href="{{ route('schedules.index') }}" class="btn btn-sm" style="color:#4A6CF7;border:1px solid rgba(74,108,247,0.05);border-radius:30px;padding:5px 18px;font-size:0.7rem;font-weight:500;transition:all 0.3s ease;" onmouseover="this.style.background='#EEF2FF'" onmouseout="this.style.background='transparent'">
                    <i class="fas fa-arrow-right me-1"></i> Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @if($todaySchedules->isEmpty())
                    <div class="text-center py-4"><i class="fas fa-calendar-check fa-3x" style="color:rgba(0,0,0,0.02);"></i><p class="text-muted mt-2" style="font-size:0.9rem;font-weight:500;">Tidak ada jadwal hari ini</p></div>
                @else
                    @foreach($todaySchedules as $schedule)
                    <div class="schedule-colorful status-{{ $schedule->status }}" onclick="window.location='{{ route('schedules.show', $schedule->id) }}'">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-bold">{{ $schedule->topic }}</div>
                                <div class="text-muted"><i class="fas fa-users me-1"></i> {{ $schedule->group->name ?? '-' }} <span class="mx-2">|</span> <i class="fas fa-door-open me-1"></i> {{ $schedule->room->name ?? '-' }}</div>
                            </div>
                            <div class="text-end">
                                <span style="background:#F8FAFC;color:#6B7A8A;padding:3px 14px;border-radius:20px;font-size:0.7rem;font-weight:500;border:1px solid rgba(0,0,0,0.04);">
                                    <i class="far fa-clock me-1"></i> {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                                </span>
                                <br>
                                <span class="badge mt-1" style="font-size:0.5rem;font-weight:700;padding:3px 12px;border-radius:20px;background:{{ $schedule->status == 'upcoming' ? '#EEF2FF' : ($schedule->status == 'done' ? '#ECFDF5' : '#F8FAFC') }};color:{{ $schedule->status == 'upcoming' ? '#4A6CF7' : ($schedule->status == 'done' ? '#2ECC71' : '#6B7A8A') }};border:1px solid {{ $schedule->status == 'upcoming' ? 'rgba(74,108,247,0.02)' : ($schedule->status == 'done' ? 'rgba(46,204,113,0.02)' : 'rgba(0,0,0,0.01)') }};">
                                    {{ $schedule->status }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card-colorful">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <span class="header-icon gold"><i class="fas fa-bell"></i></span>
                    Notifikasi
                    @if($unreadCount > 0)
                        <span class="badge ms-2" style="background:#FDE8F3;color:#E84393;border:1px solid rgba(232,67,147,0.05);font-size:0.7rem;font-weight:600;">{{ $unreadCount }} Baru</span>
                    @endif
                </div>
                <a href="{{ url('/notifications') }}" class="btn btn-sm" style="color:#E84393;border:1px solid rgba(232,67,147,0.05);border-radius:30px;padding:5px 18px;font-size:0.7rem;font-weight:500;transition:all 0.3s ease;" onmouseover="this.style.background='#FDE8F3'" onmouseout="this.style.background='transparent'">
                    <i class="fas fa-arrow-right me-1"></i> Lihat Semua
                </a>
            </div>
            <div class="card-body">
                @if($notifications->isEmpty())
                    <div class="text-center py-4"><i class="fas fa-bell-slash fa-3x" style="color:rgba(0,0,0,0.02);"></i><p class="text-muted mt-2" style="font-size:0.9rem;font-weight:500;">Tidak ada notifikasi</p></div>
                @else
                    @foreach($notifications as $notif)
                    <div class="notification-colorful {{ $notif->is_read ? '' : 'unread' }}" onclick="window.location='{{ url('/notifications') }}'">
                        <div class="d-flex align-items-start gap-3">
                            <span class="notif-dot {{ $notif->is_read ? 'read' : 'unread' }} mt-1"></span>
                            <div class="flex-grow-1">
                                <div class="fw-bold" style="font-size:0.95rem;{{ $notif->is_read ? 'color:#6B7A8A;' : 'color:#1A1A2E;' }}">{{ $notif->title }}</div>
                                <div style="color:#6B7A8A;font-size:0.75rem;font-weight:500;">{{ Str::limit($notif->body, 40) }}</div>
                                <div style="color:#6B7A8A;font-size:0.65rem;margin-top:2px;font-weight:500;opacity:0.6;"><i class="far fa-clock me-1"></i> {{ $notif->created_at->diffForHumans() }}</div>
                            </div>
                            @if(!$notif->is_read)
                                <span style="background:#FDE8F3;color:#E84393;font-size:0.45rem;font-weight:700;padding:2px 10px;border-radius:10px;border:1px solid rgba(232,67,147,0.02);">NEW</span>
                            @endif
                        </div>
                    </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ============================================ -->
<!-- TOP 5 KELOMPOK -->
<!-- ============================================ -->
@if(isset($topGroups) && $topGroups->isNotEmpty())
<div class="row mt-4">
    <div class="col-12">
        <div class="card-colorful">
            <div class="card-header">
                <span class="header-icon gold"><i class="fas fa-trophy"></i></span>
                Top 5 Kelompok Teraktif
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach($topGroups as $index => $group)
                    <div class="col-md-2 col-4">
                        <div class="top-colorful" onclick="window.location='{{ route('groups.show', $group->id) }}'">
                            <span class="rank">@if($index == 0) 🏆 @elseif($index == 1) 🥇 @elseif($index == 2) 🥈 @else 🥉 @endif</span>
                            <div class="group-name">{{ Str::limit($group->name, 16) }}</div>
                            <div class="group-stats"><i class="fas fa-calendar-alt me-1"></i> {{ $group->schedules_count }} <i class="fas fa-users ms-2 me-1"></i> {{ $group->members_count }}</div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(document).ready(function() {
    // ============================================
    // GRAFIK JADWAL
    // ============================================
    const ctx1 = document.getElementById('scheduleChart').getContext('2d');
    new Chart(ctx1, {
        type: 'bar',
        data: {
            labels: {!! json_encode($weekLabels) !!},
            datasets: [{
                label: 'Jumlah Jadwal',
                data: {!! json_encode($weekData) !!},
                backgroundColor: [
                    'rgba(74,108,247,0.6)',
                    'rgba(74,108,247,0.6)',
                    'rgba(74,108,247,0.6)',
                    'rgba(74,108,247,0.6)',
                    'rgba(74,108,247,0.6)',
                    'rgba(74,108,247,0.6)',
                    'rgba(74,108,247,0.6)'
                ],
                borderColor: '#4A6CF7',
                borderWidth: 2,
                borderRadius: 8,
                barPercentage: 0.6,
                hoverBackgroundColor: 'rgba(74,108,247,0.8)',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { 
                    display: false 
                },
                tooltip: {
                    backgroundColor: 'rgba(26,26,46,0.9)',
                    titleFont: { size: 14, weight: '700' },
                    bodyFont: { size: 13, weight: '600' },
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' Jadwal';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { 
                        stepSize: 1, 
                        color: '#1A1A2E', 
                        font: { size: 13, weight: '600' } 
                    },
                    grid: { 
                        color: 'rgba(0,0,0,0.05)',
                        drawBorder: false
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { 
                        color: '#1A1A2E', 
                        font: { size: 13, weight: '600' } 
                    }
                }
            }
        }
    });

    // ============================================
    // GRAFIK KEHADIRAN
    // ============================================
    const ctx2 = document.getElementById('attendanceChart').getContext('2d');
    new Chart(ctx2, {
        type: 'doughnut',
        data: {
            labels: ['Hadir', 'Tidak Hadir', 'Izin'],
            datasets: [{
                data: [
                    {{ $attendancePresent }}, 
                    {{ $attendanceAbsent }}, 
                    {{ $attendanceExcused }}
                ],
                backgroundColor: ['#2ECC71', '#E74C3C', '#F39C12'],
                borderWidth: 0,
                hoverOffset: 12,
                hoverBorderWidth: 3,
                hoverBorderColor: '#FFFFFF'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '60%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 12,
                        usePointStyle: true,
                        pointStyle: 'circle',
                        font: { 
                            size: 13, 
                            weight: '600',
                            family: 'Inter'
                        },
                        color: '#1A1A2E'
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(26,26,46,0.9)',
                    titleFont: { size: 14, weight: '700' },
                    bodyFont: { size: 13, weight: '600' },
                    padding: 12,
                    cornerRadius: 10,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a,b) => a + b, 0);
                            const percentage = total > 0 ? Math.round((context.parsed / total) * 100) : 0;
                            return context.label + ': ' + context.parsed + ' (' + percentage + '%)';
                        }
                    }
                }
            },
            animation: {
                animateRotate: true,
                duration: 1500
            }
        }
    });
});
</script>
@endsection