@extends('layouts.app')

@section('title', 'Edit Kelompok')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-edit"></i> Edit Kelompok</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('groups.update', $group->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nama Kelompok <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $group->name) }}" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Mata Kuliah <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-control @error('course_id') is-invalid @enderror" required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ $group->course_id == $course->id ? 'selected' : '' }}>
                                {{ $course->code }} - {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('course_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Dosen Pembimbing</label>
                    <select name="dosen_id" class="form-control @error('dosen_id') is-invalid @enderror">
                        <option value="">Pilih Dosen (Opsional)</option>
                        @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}" {{ $group->dosen_id == $dosen->id ? 'selected' : '' }}>
                                {{ $dosen->name }} ({{ $dosen->nidn ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('dosen_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Maksimal Anggota</label>
                    <input type="number" name="max_members" class="form-control @error('max_members') is-invalid @enderror" 
                           value="{{ old('max_members', $group->max_members) }}" min="1" max="50">
                    @error('max_members')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                              rows="3">{{ old('description', $group->description) }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Status</label>
                    <select name="status" class="form-control @error('status') is-invalid @enderror">
                        <option value="active" {{ $group->status == 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ $group->status == 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                    @error('status')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check mt-4">
                        <input type="checkbox" name="is_public" class="form-check-input" id="is_public" 
                               value="1" {{ $group->is_public ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_public">
                            <i class="fas fa-globe"></i> Publik
                        </label>
                    </div>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update
                </button>
                <a href="{{ route('groups.show', $group->id) }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection