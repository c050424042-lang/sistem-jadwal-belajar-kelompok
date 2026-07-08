@extends('layouts.app')

@section('title', 'Buat Kelompok Baru')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-plus"></i> Buat Kelompok Belajar Baru</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('groups.store') }}" method="POST">
            @csrf
            
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Nama Kelompok <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name') }}" placeholder="Contoh: Web Warriors" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <label>Mata Kuliah <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-control @error('course_id') is-invalid @enderror" required>
                        <option value="">Pilih Mata Kuliah</option>
                        @foreach($courses as $course)
                            <option value="{{ $course->id }}" {{ old('course_id') == $course->id ? 'selected' : '' }}>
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
                            <option value="{{ $dosen->id }}" {{ old('dosen_id') == $dosen->id ? 'selected' : '' }}>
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
                           value="{{ old('max_members', 10) }}" min="1" max="50">
                    @error('max_members')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-12 mb-3">
                    <label>Deskripsi</label>
                    <textarea name="description" class="form-control @error('description') is-invalid @enderror" 
                              rows="3" placeholder="Deskripsi kelompok...">{{ old('description') }}</textarea>
                    @error('description')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-6 mb-3">
                    <div class="form-check">
                        <input type="checkbox" name="is_public" class="form-check-input" id="is_public" 
                               value="1" {{ old('is_public') ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_public">
                            <i class="fas fa-globe"></i> Publik (Bisa dijoin oleh semua orang)
                        </label>
                    </div>
                </div>

                <div class="col-md-6 mb-3">
                    <label>Pilih Anggota Awal</label>
                    <select name="members[]" class="form-control" multiple style="height: 100px;">
                        @foreach($mahasiswas as $mahasiswa)
                            <option value="{{ $mahasiswa->id }}">
                                {{ $mahasiswa->name }} ({{ $mahasiswa->nim }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted">Tekan Ctrl untuk pilih lebih dari satu</small>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan
                </button>
                <a href="{{ route('groups.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
    </div>
</div>
@endsection