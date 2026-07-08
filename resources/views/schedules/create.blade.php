@extends('layouts.app')

@section('title', 'Tambah Jadwal')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-plus"></i> Tambah Jadwal Belajar</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('schedules.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kelompok</label>
                    <select name="group_id" class="form-control @error('group_id') is-invalid @enderror" required>
                        <option value="">Pilih Kelompok</option>
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->name }}</option>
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
                            <option value="{{ $room->id }}">{{ $room->name }} ({{ $room->location }})</option>
                        @endforeach
                    </select>
                    @error('room_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Tanggal</label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" required>
                    @error('date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Topik</label>
                    <input type="text" name="topic" class="form-control @error('topic') is-invalid @enderror" required>
                    @error('topic')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jam Mulai</label>
                    <input type="time" name="start_time" class="form-control @error('start_time') is-invalid @enderror" required>
                    @error('start_time')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jam Selesai</label>
                    <input type="time" name="end_time" class="form-control @error('end_time') is-invalid @enderror" required>
                    @error('end_time')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-12 mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('schedules.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection