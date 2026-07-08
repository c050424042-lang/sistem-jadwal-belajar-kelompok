@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<style>
    .profile-header {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        border-radius: 20px;
        padding: 30px;
        color: white;
        margin-bottom: 30px;
    }
    .profile-header .profile-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
        object-fit: cover;
        background: white;
        padding: 3px;
    }
    .profile-header .profile-name { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.6rem; }
    .profile-header .profile-role { font-size: 0.9rem; opacity: 0.8; }
    .profile-header .profile-badge {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(10px);
        padding: 5px 16px;
        border-radius: 30px;
        font-size: 0.75rem;
        display: inline-block;
        border: 1px solid rgba(255,255,255,0.08);
    }
    .stat-box {
        background: white;
        border-radius: 16px;
        padding: 18px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        height: 100%;
        border: 1px solid #f0f2f5;
    }
    .stat-box .stat-number { font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 2rem; color: #1a1a2e; }
    .stat-box .stat-label { color: #6c757d; font-size: 0.8rem; }
    .stat-box .stat-icon { font-size: 1.8rem; opacity: 0.1; margin-bottom: 5px; }
    .card-modern {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #f0f2f5;
        overflow: hidden;
    }
    .card-modern .card-header {
        background: transparent;
        border-bottom: 1px solid #f0f2f5;
        padding: 14px 20px;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
    }
    .card-modern .card-body { padding: 20px; }
    .group-item {
        padding: 10px 14px;
        border-radius: 10px;
        background: #f8fafc;
        margin-bottom: 6px;
        border-left: 4px solid #667eea;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .group-item:hover { background: #edf2f7; transform: translateX(5px); }
    .badge-role {
        padding: 4px 14px;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .badge-role.admin { background: #dc3545; color: white; }
    .badge-role.dosen { background: #fd7e14; color: white; }
    .badge-role.ketua { background: #28a745; color: white; }
    .badge-role.anggota { background: #17a2b8; color: white; }
</style>

<div class="profile-header">
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center gap-4 flex-wrap">
                <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=667eea&color=fff&size=100&bold=true" alt="{{ $user->name }}" class="profile-avatar">
                <div>
                    <div class="profile-name">{{ $user->name }}</div>
                    <div class="profile-role">
                        <span class="badge-role {{ $user->role }}">{{ ucfirst($user->role) }}</span>
                        @if($user->is_dosen)<span class="badge bg-primary ms-1">Dosen</span>@endif
                    </div>
                    <div class="mt-2 d-flex flex-wrap gap-2">
                        <span class="profile-badge"><i class="fas fa-envelope"></i> {{ $user->email }}</span>
                        <span class="profile-badge"><i class="fas fa-id-card"></i> {{ $user->nim ?? $user->nidn ?? '-' }}</span>
                        <span class="profile-badge"><i class="fas fa-phone"></i> {{ $user->phone ?? '-' }}</span>
                        <span class="profile-badge"><i class="fas fa-calendar"></i> {{ $user->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <a href="{{ route('pengguna.list') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $totalGroups }}</div>
            <div class="stat-label">Total Kelompok</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-calendar-check"></i></div>
            <div class="stat-number">{{ $totalAttendances }}</div>
            <div class="stat-label">Total Kehadiran</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-check-circle" style="color:#28a745;"></i></div>
            <div class="stat-number">{{ $presentCount }}</div>
            <div class="stat-label">Hadir</div>
        </div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-box">
            <div class="stat-icon"><i class="fas fa-percent"></i></div>
            <div class="stat-number">{{ $attendancePercentage }}%</div>
            <div class="stat-label">Persentase Kehadiran</div>
        </div>
    </div>
</div>

<div class="card-modern">
    <div class="card-header">
        <i class="fas fa-users text-primary"></i> Kelompok Yang Diikuti
        <span class="float-end badge bg-primary">{{ $totalGroups }}</span>
    </div>
    <div class="card-body">
        @if($user->groups->isEmpty())
            <p class="text-muted text-center py-3">Belum bergabung di kelompok manapun</p>
        @else
            @foreach($user->groups as $group)
            <div class="group-item" onclick="window.location='{{ route('groups.show', $group->id) }}'">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fw-bold">{{ $group->name }}</div>
                        <div class="text-muted small"><i class="fas fa-book"></i> {{ $group->course->name ?? '-' }} <span class="mx-2">|</span> <i class="fas fa-user-tie"></i> {{ $group->dosen->name ?? 'Belum ada dosen' }}</div>
                    </div>
                    <div>
                        <span class="badge bg-{{ $group->pivot->role == 'admin' ? 'warning' : 'info' }}">{{ $group->pivot->role }}</span>
                        <span class="badge bg-{{ $group->status == 'active' ? 'success' : 'secondary' }}">{{ $group->status }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>
@endsection