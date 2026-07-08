@extends('layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-edit"></i> Edit Jadwal Belajar</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('schedules.update', $schedule->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kelompok</label>
                    <select name="group_id" class="form-control @error('group_id') is-invalid @enderror" required>
                        <option value="">Pilih Kelompok</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}" {{ $schedule->group_id == $group->id ? 'selected' : '' }}>
                                {{ $group->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('group_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Ruangan</label>
                    <select name="room_id" class="form-control @error('room_id') is-invalid @enderror" required>
                        <option value="">Pilih Ruangan</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ $schedule->room_id == $room->id ? 'selected' : '' }}>
                                {{ $room->name }} ({{ $room->location }})
                            </option>
                        @endforeach
                    </select>
                    @error('room_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" 
                           value="{{ old('date', $schedule->date) }}" required>
                    @error('date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Topik</label>
                    <input type="text" name="topic" class="form-control @error('topic') is-invalid @enderror" 
                           value="{{ old('topic', $schedule->topic) }}" required>
                    @error('topic')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Jam Mulai</label>
                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" 
                           value="{{ old('start_time', $schedule->start_time) }}" required>
                    @error('start_time')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Jam Selesai</label>
                    <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" 
                           value="{{ old('end_time', $schedule->end_time) }}" required>
                    @error('end_time')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $schedule->description) }}</textarea>
                </div>

                <div class="col-md-12 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="upcoming" {{ $schedule->status == 'upcoming' ? 'selected' : '' }}>Akan Datang</option>
                        <option value="ongoing" {{ $schedule->status == 'ongoing' ? 'selected' : '' }}>Sedang Berlangsung</option>
                        <option value="done" {{ $schedule->status == 'done' ? 'selected' : '' }}>Selesai</option>
                        <option value="cancelled" {{ $schedule->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Update
            </button>
            <a href="{{ route('schedules.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </form>
    </div>
</div>
@endsection