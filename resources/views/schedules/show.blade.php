@extends('layouts.app')

@section('title', 'Detail Jadwal')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-calendar"></i> Detail Jadwal</h5>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Topik</th>
                        <td>{{ $schedule->topic }}</td>
                    </tr>
                    <tr>
                        <th>Kelompok</th>
                        <td>{{ $schedule->group->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Ruangan</th>
                        <td>{{ $schedule->room->name ?? '-' }} ({{ $schedule->room->location ?? '-' }})</td>
                    </tr>
                    <tr>
                        <th>Tanggal</th>
                        <td>{{ \Carbon\Carbon::parse($schedule->date)->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Jam</th>
                        <td>{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }} - 
                            {{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $schedule->status == 'upcoming' ? 'success' : 'secondary' }}">
                                {{ $schedule->status }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $schedule->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dibuat oleh</th>
                        <td>{{ $schedule->creator->name ?? '-' }}</td>
                    </tr>
                </table>
                <a href="{{ route('schedules.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-users"></i> Daftar Kehadiran</h5>
            </div>
            <div class="card-body">
                @if($schedule->attendances->isEmpty())
                    <p class="text-muted">Belum ada data kehadiran</p>
                @else
                    <ul class="list-group">
                        @foreach($schedule->attendances as $attendance)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $attendance->user->name ?? '-' }}
                                <span class="badge bg-{{ $attendance->status == 'present' ? 'success' : ($attendance->status == 'absent' ? 'danger' : 'warning') }}">
                                    {{ $attendance->status ?? 'Belum' }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection