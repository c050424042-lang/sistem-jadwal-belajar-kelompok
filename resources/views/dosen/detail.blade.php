@extends('layouts.app')

@section('title', 'Detail Dosen')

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
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
        object-fit: cover;
        background: white;
        padding: 4px;
    }
    .profile-header .profile-name { font-family: 'Poppins', sans-serif; font-weight: 700; font-size: 1.8rem; }
    .profile-header .profile-nidn { font-size: 0.95rem; opacity: 0.8; }
    .profile-header .profile-badge {
        background: rgba(255,255,255,0.12);
        backdrop-filter: blur(10px);
        padding: 6px 18px;
        border-radius: 30px;
        font-size: 0.8rem;
        display: inline-block;
        border: 1px solid rgba(255,255,255,0.08);
    }
    .profile-header .profile-icon {
        position: absolute;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 8rem;
        opacity: 0.05;
        color: white;
    }
    .stat-box {
        background: white;
        border-radius: 16px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        height: 100%;
        border: 1px solid #f0f2f5;
    }
    .stat-box:hover { transform: translateY(-3px); box-shadow: 0 8px 25px rgba(0,0,0,0.1); }
    .stat-box .stat-number { font-family: 'Poppins', sans-serif; font-weight: 800; font-size: 2.2rem; color: #1a1a2e; }
    .stat-box .stat-label { color: #6c757d; font-size: 0.85rem; }
    .stat-box .stat-icon { font-size: 2rem; opacity: 0.1; margin-bottom: 5px; }
    .card-modern {
        background: white;
        border-radius: 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        border: 1px solid #f0f2f5;
        overflow: hidden;
    }
    .card-modern:hover { box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
    .card-modern .card-header {
        background: transparent;
        border-bottom: 1px solid #f0f2f5;
        padding: 16px 20px;
        font-weight: 600;
        font-family: 'Poppins', sans-serif;
        color: #1a1a2e;
    }
    .card-modern .card-header .header-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        color: white;
        font-size: 0.9rem;
    }
    .card-modern .card-body { padding: 20px; }
    .course-item {
        padding: 12px 16px;
        border-radius: 12px;
        background: #f8fafc;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        border-left: 4px solid #667eea;
    }
    .course-item:hover { background: #edf2f7; transform: translateX(5px); }
    .group-item {
        padding: 12px 16px;
        border-radius: 12px;
        background: #f8fafc;
        margin-bottom: 8px;
        transition: all 0.3s ease;
        border-left: 4px solid #43e97b;
        cursor: pointer;
    }
    .group-item:hover { background: #edf2f7; transform: translateX(5px); }
    .schedule-item-mini {
        padding: 10px 14px;
        border-radius: 10px;
        background: #f8fafc;
        margin-bottom: 6px;
        border-left: 4px solid #4facfe;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .schedule-item-mini:hover { background: #edf2f7; transform: translateX(5px); }
    @media (max-width: 768px) {
        .profile-header .profile-avatar { width: 80px; height: 80px; }
        .profile-header .profile-name { font-size: 1.3rem; }
        .stat-box .stat-number { font-size: 1.6rem; }
        .profile-header .profile-icon { font-size: 4rem; }
    }
</style>

<div class="profile-header">
    <div class="profile-icon"><i class="fas fa-chalkboard-teacher"></i></div>
    <div class="row align-items-center">
        <div class="col-md-8">
            <div class="d-flex align-items-center gap-4 flex-wrap">
                <img src="https://ui-avatars.com/api/?name={{ $dosen->name }}&background=667eea&color=fff&size=120&bold=true" alt="{{ $dosen->name }}" class="profile-avatar">
                <div>
                    <div class="profile-name">{{ $dosen->name }}</div>
                    <div class="profile-nidn"><i class="fas fa-id-card"></i> NIDN: {{ $dosen->nidn ?? 'Belum diisi' }}</div>
                    <div class="mt-2 d-flex flex-wrap gap-2">
                        <span class="profile-badge"><i class="fas fa-envelope"></i> {{ $dosen->email }}</span>
                        <span class="profile-badge"><i class="fas fa-phone"></i> {{ $dosen->phone ?? '-' }}</span>
                        <span class="profile-badge"><i class="fas fa-calendar"></i> Bergabung: {{ $dosen->created_at->format('d/m/Y') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-end">
            <span class="profile-badge"><i class="fas fa-graduation-cap"></i> Dosen Pembimbing</span>
            <div style="margin-top:12px;"><a href="{{ route('dosen.list') }}" class="btn btn-light btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3 col-6">
        <div class="stat-box"><div class="stat-icon"><i class="fas fa-users"></i></div><div class="stat-number">{{ $totalKelompok }}</div><div class="stat-label">Total Kelompok Binaan</div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-box"><div class="stat-icon"><i class="fas fa-user-graduate"></i></div><div class="stat-number">{{ $totalMahasiswaBinaan }}</div><div class="stat-label">Total Mahasiswa Binaan</div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-box"><div class="stat-icon"><i class="fas fa-book"></i></div><div class="stat-number">{{ $totalMataKuliahDiampu }}</div><div class="stat-label">Mata Kuliah Diampu</div></div>
    </div>
    <div class="col-md-3 col-6">
        <div class="stat-box"><div class="stat-icon"><i class="fas fa-calendar-check"></i></div><div class="stat-number">{{ $upcomingSchedules->count() }}</div><div class="stat-label">Jadwal Mendatang</div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header"><span class="header-icon" style="background: linear-gradient(135deg, #667eea, #764ba2);"><i class="fas fa-book"></i></span> Mata Kuliah Diampu <span class="float-end badge bg-primary">{{ $dosen->courses->count() }}</span></div>
            <div class="card-body">
                @if($dosen->courses->isEmpty()) <p class="text-muted text-center py-3">Belum ada mata kuliah</p>
                @else @foreach($dosen->courses as $course)
                <div class="course-item">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><div class="fw-bold">{{ $course->name }}</div><div class="text-muted small"><i class="fas fa-code"></i> {{ $course->code }} <span class="mx-2">|</span> <i class="fas fa-clock"></i> {{ $course->sks }} SKS <span class="mx-2">|</span> <i class="fas fa-layer-group"></i> Semester {{ $course->semester }}</div></div>
                        <span class="badge bg-primary">{{ $course->groups->count() }} Kelompok</span>
                    </div>
                </div>
                @endforeach @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-modern">
            <div class="card-header"><span class="header-icon" style="background: linear-gradient(135deg, #43e97b, #38f9d7);"><i class="fas fa-users"></i></span> Kelompok Binaan <span class="float-end badge bg-success">{{ $dosen->supervisedGroups->count() }}</span></div>
            <div class="card-body">
                @if($dosen->supervisedGroups->isEmpty()) <p class="text-muted text-center py-3">Belum ada kelompok binaan</p>
                @else @foreach($dosen->supervisedGroups as $group)
                <div class="group-item" onclick="window.location='{{ route('groups.show', $group->id) }}'">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><div class="fw-bold">{{ $group->name }}</div><div class="text-muted small"><i class="fas fa-book"></i> {{ $group->course->name ?? '-' }} <span class="mx-2">|</span> <i class="fas fa-user"></i> {{ $group->members()->count() }} Anggota</div></div>
                        <span class="badge bg-{{ $group->status == 'active' ? 'success' : 'secondary' }}">{{ $group->status }}</span>
                    </div>
                </div>
                @endforeach @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header"><span class="header-icon" style="background: linear-gradient(135deg, #4facfe, #00f2fe);"><i class="fas fa-calendar"></i></span> Jadwal Mendatang Dari Kelompok Binaan <span class="float-end badge bg-info">{{ $upcomingSchedules->count() }}</span></div>
            <div class="card-body">
                @if($upcomingSchedules->isEmpty()) <p class="text-muted text-center py-3">Tidak ada jadwal mendatang</p>
                @else @foreach($upcomingSchedules as $schedule)
                <div class="schedule-item-mini" onclick="window.location='{{ route('schedules.show', $schedule->id) }}'">
                    <div class="d-flex justify-content-between align-items-center">
                        <div><div class="fw-bold">{{ $schedule->topic }}</div><div class="text-muted small"><i class="fas fa-users"></i> {{ $schedule->group->name }} <span class="mx-2">|</span> <i class="fas fa-door-open"></i> {{ $schedule->room->name ?? '-' }}</div></div>
                        <div class="text-end"><span class="badge bg-light text-dark"><i class="far fa-clock"></i> {{ \Carbon\Carbon::parse($schedule->date)->format('d/m/Y') }} {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</span></div>
                    </div>
                </div>
                @endforeach @endif
            </div>
        </div>
    </div>
</div>
@endsection