@extends('layouts.app')

@section('title', 'Data Dosen')

@section('content')
<style>
    .dosen-card {
        background: white;
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        height: 100%;
        cursor: pointer;
        border: 1px solid #f0f2f5;
    }
    .dosen-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
        border-color: #667eea;
    }
    .dosen-card .dosen-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #667eea;
        padding: 3px;
        background: white;
    }
    .dosen-card .dosen-name { font-family: 'Poppins', sans-serif; font-weight: 600; font-size: 1.1rem; margin-top: 12px; }
    .dosen-card .dosen-nidn { font-size: 0.85rem; color: #6c757d; }
    .dosen-card .dosen-stats {
        display: flex;
        justify-content: center;
        gap: 20px;
        margin-top: 12px;
    }
    .dosen-card .dosen-stats .stat-item { text-align: center; }
    .dosen-card .dosen-stats .stat-item .number { font-weight: 700; font-size: 1.2rem; color: #1a1a2e; font-family: 'Poppins', sans-serif; }
    .dosen-card .dosen-stats .stat-item .label { font-size: 0.7rem; color: #6c757d; }
    .badge-course {
        background: #e9ecef;
        color: #495057;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 500;
        margin: 2px;
        display: inline-block;
    }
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
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h4><i class="fas fa-chalkboard-teacher text-primary"></i> Data Dosen</h4>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-summary bg-1">
            <div class="stat-icon"><i class="fas fa-user-tie"></i></div>
            <div class="stat-number">{{ $totalDosen }}</div>
            <div class="stat-label">Total Dosen</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-summary bg-2">
            <div class="stat-icon"><i class="fas fa-book"></i></div>
            <div class="stat-number">{{ $totalMataKuliah }}</div>
            <div class="stat-label">Total Mata Kuliah</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-summary bg-3">
            <div class="stat-icon"><i class="fas fa-users"></i></div>
            <div class="stat-number">{{ $totalKelompokBinaan }}</div>
            <div class="stat-label">Total Kelompok Binaan</div>
        </div>
    </div>
</div>

<div class="row g-4">
    @forelse($dosens as $dosen)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="dosen-card" onclick="window.location='{{ route('dosen.detail', $dosen->id) }}'">
            <div class="text-center">
                <img src="https://ui-avatars.com/api/?name={{ $dosen->name }}&background=667eea&color=fff&size=80&bold=true" alt="{{ $dosen->name }}" class="dosen-avatar">
                <div class="dosen-name">{{ $dosen->name }}</div>
                <div class="dosen-nidn"><i class="fas fa-id-card"></i> {{ $dosen->nidn ?? '-' }}</div>
                <div class="dosen-stats">
                    <div class="stat-item"><div class="number">{{ $dosen->courses->count() }}</div><div class="label">Mata Kuliah</div></div>
                    <div class="stat-item"><div class="number">{{ $dosen->supervisedGroups->count() }}</div><div class="label">Kelompok</div></div>
                    <div class="stat-item">
                        <div class="number">@php $total = 0; foreach($dosen->supervisedGroups as $g) { $total += $g->members()->count(); } @endphp {{ $total }}</div>
                        <div class="label">Mahasiswa</div>
                    </div>
                </div>
                <div class="mt-2">
                    @foreach($dosen->courses->take(3) as $course)<span class="badge-course">{{ $course->code }}</span>@endforeach
                    @if($dosen->courses->count() > 3)<span class="badge-course">+{{ $dosen->courses->count() - 3 }}</span>@endif
                </div>
                <div class="mt-2"><span class="badge bg-primary"><i class="fas fa-arrow-right"></i> Lihat Detail</span></div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="text-center py-5"><i class="fas fa-user-tie fa-4x text-muted mb-3" style="opacity:0.3;"></i><p class="text-muted">Belum ada data dosen</p></div></div>
    @endforelse
</div>
@endsection