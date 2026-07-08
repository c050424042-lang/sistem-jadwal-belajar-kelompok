@extends('layouts.app')

@section('title', 'Tambah Mata Kuliah')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-plus"></i> Tambah Mata Kuliah</h5>
    </div>
    <div class="card-body">
        <form action="{{ route('courses.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Kode Mata Kuliah</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" required>
                    @error('code')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Nama Mata Kuliah</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" required>
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Jumlah SKS</label>
                    <input type="number" name="sks" class="form-control @error('sks') is-invalid @enderror" min="1" required>
                    @error('sks')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label>Semester</label>
                    <input type="number" name="semester" class="form-control @error('semester') is-invalid @enderror" min="1" required>
                    @error('semester')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> Simpan
            </button>
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
@endsection