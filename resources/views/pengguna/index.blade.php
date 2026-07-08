@extends('layouts.app')

@section('title', 'Data Pengguna')

@section('content')
<style>
    .user-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
        cursor: pointer;
        border: 1px solid #f0f2f5;
    }
    .user-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        border-color: #667eea;
    }
    .user-card .user-avatar {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #667eea;
        padding: 3px;
        background: white;
    }
    .user-card .user-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        margin-top: 10px;
    }
    .user-card .user-role { font-size: 0.8rem; }
    .user-card .user-stats {
        display: flex;
        justify-content: center;
        gap: 15px;
        margin-top: 10px;
    }
    .user-card .user-stats .stat-item { text-align: center; }
    .user-card .user-stats .stat-item .number { font-weight: 700; font-size: 1.1rem; color: #1a1a2e; font-family: 'Poppins', sans-serif; }
    .user-card .user-stats .stat-item .label { font-size: 0.65rem; color: #6c757d; }
    .stat-summary {
        border-radius: 16px;
        padding: 20px;
        color: white;
        height: 100%;
        transition: all 0.3s ease;
    }
    .stat-summary:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.2); }
    .stat-summary .stat-number { font-size: 2.2rem; font-weight: 800; font-family: 'Poppins', sans-serif; }
    .stat-summary .stat-label { font-size: 0.85rem; opacity: 0.85; }
    .stat-summary .stat-icon { font-size: 2rem; opacity: 0.2; float: right; }
    .stat-summary.bg-1 { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stat-summary.bg-2 { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stat-summary.bg-3 { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .badge-role {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.65rem;
        font-weight: 600;
    }
    .badge-role.admin { background: #dc3545; color: white; }
    .badge-role.dosen { background: #fd7e14; color: white; }
    .badge-role.ketua { background: #28a745; color: white; }
    .badge-role.anggota { background: #17a2b8; color: white; }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-users text-primary"></i> Data Pengguna</h4>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-summary bg-1">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $totalUsers }}</div>
            <div class="stat-label">Total Pengguna</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-summary bg-2">
            <div class="stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
            <div class="stat-number">{{ $totalDosen }}</div>
            <div class="stat-label">Total Dosen</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-summary bg-3">
            <div class="stat-icon"><i class="fas fa-user-graduate"></i></div>
            <div class="stat-number">{{ $totalMahasiswa }}</div>
            <div class="stat-label">Total Mahasiswa</div>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($users as $user)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="user-card" onclick="window.location='{{ route('pengguna.detail', $user->id) }}'">
            <div class="text-center">
                <img src="https://ui-avatars.com/api/?name={{ $user->name }}&background=667eea&color=fff&size=70&bold=true" alt="{{ $user->name }}" class="user-avatar">
                <div class="user-name">{{ $user->name }}</div>
                <div class="user-role">
                    <span class="badge-role {{ $user->role }}">{{ ucfirst($user->role) }}</span>
                    @if($user->is_dosen)<span class="badge bg-primary">Dosen</span>@endif
                </div>
                <div class="user-stats">
                    <div class="stat-item"><div class="number">{{ $user->groups->count() }}</div><div class="label">Kelompok</div></div>
                    <div class="stat-item"><div class="number">{{ $user->attendances->count() }}</div><div class="label">Kehadiran</div></div>
                    <div class="stat-item">
                        <div class="number">@php $present = $user->attendances->where('status', 'present')->count(); $total = $user->attendances->count(); $persen = $total > 0 ? round(($present/$total)*100) : 0; @endphp {{ $persen }}%</div>
                        <div class="label">Hadir</div>
                    </div>
                </div>
                <div class="mt-2"><span class="badge bg-primary"><i class="fas fa-arrow-right"></i> Lihat Detail</span></div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="text-center py-5"><i class="fas fa-users fa-4x text-muted mb-3" style="opacity:0.3;"></i><p class="text-muted">Belum ada data pengguna</p></div></div>
    @endforelse
</div>
@endsection