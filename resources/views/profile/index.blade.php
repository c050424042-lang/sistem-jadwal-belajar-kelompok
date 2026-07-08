@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .profile-wrapper .profile-cover {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        padding: 40px 30px 30px;
        color: white;
        position: relative;
    }
    .profile-wrapper .profile-cover .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
        object-fit: cover;
        background: white;
        padding: 3px;
        box-shadow: 0 8px 30px rgba(0,0,0,0.2);
    }
    .profile-wrapper .profile-cover .profile-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.8rem;
    }
    .profile-wrapper .profile-cover .profile-email {
        opacity: 0.8;
        font-size: 0.95rem;
    }
    .profile-wrapper .profile-cover .profile-role-badge {
        background: rgba(255,255,255,0.15);
        padding: 4px 18px;
        border-radius: 20px;
        font-size: 0.8rem;
        display: inline-block;
        border: 1px solid rgba(255,255,255,0.08);
    }
    .profile-wrapper .profile-body {
        padding: 30px;
    }
    .profile-wrapper .profile-body .info-card {
        background: #f8fafc;
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 12px;
        display: flex;
        align-items: center;
        gap: 15px;
        transition: all 0.3s ease;
    }
    .profile-wrapper .profile-body .info-card:hover {
        background: #edf2f7;
        transform: translateX(5px);
    }
    .profile-wrapper .profile-body .info-card .info-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #667eea;
        color: white;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .profile-wrapper .profile-body .info-card .info-label {
        font-size: 0.75rem;
        color: #6c757d;
        font-weight: 500;
    }
    .profile-wrapper .profile-body .info-card .info-value {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1a1a2e;
    }
    .badge-role {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    .badge-role.admin { background: #dc3545; color: white; }
    .badge-role.dosen { background: #fd7e14; color: white; }
    .badge-role.ketua { background: #28a745; color: white; }
    .badge-role.anggota { background: #17a2b8; color: white; }
    .badge-role.super_admin { background: #6f42c1; color: white; }

    .stat-mini {
        background: white;
        border-radius: 12px;
        padding: 15px;
        text-align: center;
        border: 1px solid #f0f2f5;
        transition: all 0.3s ease;
    }
    .stat-mini:hover {
        border-color: #667eea;
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.06);
    }
    .stat-mini .stat-number {
        font-family: 'Poppins', sans-serif;
        font-weight: 800;
        font-size: 1.8rem;
        color: #1a1a2e;
    }
    .stat-mini .stat-label {
        font-size: 0.75rem;
        color: #6c757d;
    }
    .stat-mini .stat-icon {
        font-size: 1.5rem;
        opacity: 0.15;
        margin-bottom: 4px;
    }
    .profile-photo-wrapper {
        position: relative;
        display: inline-block;
    }
    .profile-photo-wrapper .edit-photo-btn {
        position: absolute;
        bottom: 5px;
        right: 5px;
        background: #667eea;
        color: white;
        border: none;
        border-radius: 50%;
        width: 35px;
        height: 35px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        font-size: 0.8rem;
    }
    .profile-photo-wrapper .edit-photo-btn:hover {
        background: #5a67d8;
        transform: scale(1.1);
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 12px 20px;
        border-radius: 10px;
        border: 1px solid #c3e6cb;
        margin-bottom: 20px;
    }

    @media (max-width: 768px) {
        .profile-wrapper .profile-cover .profile-name { font-size: 1.3rem; }
        .profile-wrapper .profile-cover { padding: 25px 20px; }
        .profile-wrapper .profile-cover .profile-avatar { width: 80px; height: 80px; }
        .profile-wrapper .profile-body .info-card { flex-wrap: wrap; }
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="profile-wrapper">
            <div class="profile-cover">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center gap-4 flex-wrap">
                            <div class="profile-photo-wrapper">
                                @php
                                    $photoPath = $user->photo && file_exists(public_path('storage/photos/' . $user->photo)) 
                                        ? asset('storage/photos/' . $user->photo) 
                                        : null;
                                    $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=667eea&color=fff&size=120&bold=true';
                                @endphp
                                <img src="{{ $photoPath ?? $defaultAvatar }}" 
                                     alt="{{ $user->name }}" 
                                     class="profile-avatar"
                                     onerror="this.src='{{ $defaultAvatar }}'">
                                <a href="{{ route('profile.edit') }}" class="edit-photo-btn" title="Ubah Foto">
                                    <i class="fas fa-camera"></i>
                                </a>
                            </div>
                            <div>
                                <div class="profile-name">{{ $user->name }}</div>
                                <div class="profile-email"><i class="fas fa-envelope"></i> {{ $user->email }}</div>
                                <div class="mt-2">
                                    <span class="profile-role-badge">
                                        <i class="fas fa-user-tag"></i> 
                                        <span class="badge-role {{ $user->role }}">{{ ucfirst($user->role) }}</span>
                                    </span>
                                    @if($user->is_dosen)
                                        <span class="profile-role-badge ms-2">
                                            <i class="fas fa-chalkboard-teacher"></i> Dosen
                                        </span>
                                    @endif
                                    <span class="profile-role-badge ms-2">
                                        <i class="fas fa-calendar"></i> Bergabung {{ $user->created_at->format('d/m/Y') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 text-end">
                        <a href="{{ route('profile.edit') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-edit"></i> Edit Profil
                        </a>
                        <a href="{{ route('dashboard') }}" class="btn btn-outline-light btn-sm ms-1">
                            <i class="fas fa-arrow-left"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="row g-3 p-4 pb-0">
                <div class="col-md-3 col-6">
                    <div class="stat-mini">
                        <div class="stat-icon"><i class="fas fa-users"></i></div>
                        <div class="stat-number">{{ $user->groups->count() }}</div>
                        <div class="stat-label">Kelompok</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-mini">
                        <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
                        <div class="stat-number">{{ $user->attendances->count() }}</div>
                        <div class="stat-label">Total Kehadiran</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-mini">
                        <div class="stat-icon"><i class="fas fa-check-circle" style="color:#28a745;"></i></div>
                        <div class="stat-number">
                            @php
                                $present = $user->attendances->where('status', 'present')->count();
                                $total = $user->attendances->count();
                                $persen = $total > 0 ? round(($present/$total)*100) : 0;
                            @endphp
                            {{ $persen }}%
                        </div>
                        <div class="stat-label">Persentase Hadir</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-mini">
                        <div class="stat-icon"><i class="fas fa-clock" style="color:#f6c23e;"></i></div>
                        <div class="stat-number">{{ $user->last_login_at ? $user->last_login_at->diffForHumans() : '-' }}</div>
                        <div class="stat-label">Terakhir Login</div>
                    </div>
                </div>
            </div>

            <div class="profile-body">
                @if(session('success'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                <h5 class="mb-3"><i class="fas fa-id-card text-primary"></i> Informasi Profil</h5>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-user"></i></div>
                    <div>
                        <div class="info-label">Nama Lengkap</div>
                        <div class="info-value">{{ $user->name }}</div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-envelope"></i></div>
                    <div>
                        <div class="info-label">Email</div>
                        <div class="info-value">{{ $user->email }}</div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-id-card"></i></div>
                    <div>
                        <div class="info-label">NIM / NIDN</div>
                        <div class="info-value">{{ $user->nim ?? $user->nidn ?? '-' }}</div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-phone"></i></div>
                    <div>
                        <div class="info-label">Telepon</div>
                        <div class="info-value">{{ $user->phone ?? '-' }}</div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-map-pin"></i></div>
                    <div>
                        <div class="info-label">Alamat</div>
                        <div class="info-value">{{ $user->address ?? '-' }}</div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-calendar"></i></div>
                    <div>
                        <div class="info-label">Bergabung</div>
                        <div class="info-value">{{ $user->created_at->format('d/m/Y H:i') }}</div>
                    </div>
                </div>
                
                <div class="info-card">
                    <div class="info-icon"><i class="fas fa-clock"></i></div>
                    <div>
                        <div class="info-label">Terakhir Login</div>
                        <div class="info-value">{{ $user->last_login_at ? $user->last_login_at->format('d/m/Y H:i') : '-' }}</div>
                    </div>
                </div>

                <div class="mt-4 text-end">
                    <a href="{{ route('profile.edit') }}" class="btn btn-primary">
                        <i class="fas fa-edit"></i> Edit Profil
                    </a>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection