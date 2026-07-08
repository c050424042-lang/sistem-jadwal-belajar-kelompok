@extends('layouts.app')

@section('title', 'Data Kelompok Belajar')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-users"></i> Data Kelompok Belajar</h5>
        <div>
            <a href="{{ route('groups.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Buat Kelompok
            </a>
        </div>
    </div>
    <div class="card-body">
        @if($groups->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                <p class="text-muted">Belum ada kelompok. Buat kelompok sekarang!</p>
                <a href="{{ route('groups.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Buat Kelompok
                </a>
            </div>
        @else
            <div class="row">
                @foreach($groups as $group)
                <div class="col-md-4 mb-3">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <h5 class="card-title">
                                    <i class="fas fa-users text-primary"></i>
                                    {{ $group->name }}
                                </h5>
                                <span class="badge bg-{{ $group->status == 'active' ? 'success' : 'secondary' }}">
                                    {{ $group->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </div>
                            <p class="card-text text-muted small">
                                <i class="fas fa-book"></i> {{ $group->course->name ?? '-' }}
                            </p>
                            <p class="card-text">{{ Str::limit($group->description, 80) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-user"></i> {{ $group->member_count }} Anggota
                                    <br>
                                    <i class="fas fa-calendar"></i> {{ $group->schedules->count() }} Jadwal
                                </small>
                                <a href="{{ route('groups.show', $group->id) }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </div>
                        </div>
                        <div class="card-footer bg-transparent">
                            <small class="text-muted">
                                <i class="fas fa-user-tie"></i> Dosen: {{ $group->dosen->name ?? 'Belum ada' }}
                            </small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection