@extends('layouts.app')

@section('title', 'Tambah Ruangan')

@section('content')
<style>
    .form-header {
        background: linear-gradient(135deg, #0A1628 0%, #0F2040 40%, #0A1628 100%);
        border-radius: 20px;
        padding: 25px 30px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(212,175,55,0.05);
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    }
    .form-header .header-icon {
        position: absolute;
        right: 30px;
        bottom: 20px;
        font-size: 4rem;
        opacity: 0.03;
        color: #D4AF37;
    }
    .form-header .gold-line {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #D4AF37, rgba(212,175,55,0.3), transparent);
    }
    .form-header h4 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: #FFFFFF;
        margin: 0;
        letter-spacing: 0.5px;
    }
    .form-header p {
        font-family: 'Inter', sans-serif;
        color: rgba(255,255,255,0.3);
        font-size: 0.85rem;
        margin: 0;
    }
    .form-card {
        background: linear-gradient(145deg, #0F2040, #0A1628);
        border-radius: 16px;
        padding: 30px;
        border: 1px solid rgba(255,255,255,0.02);
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
    }
    .form-card .form-label {
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        color: rgba(255,255,255,0.5);
        font-size: 0.8rem;
        letter-spacing: 0.3px;
    }
    .form-card .form-control {
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.03);
        border-radius: 10px;
        padding: 10px 16px;
        color: #FFFFFF;
        font-family: 'Inter', sans-serif;
        font-size: 0.9rem;
        transition: all 0.3s ease;
    }
    .form-card .form-control:focus {
        background: rgba(255,255,255,0.03);
        border-color: rgba(212,175,55,0.1);
        box-shadow: 0 0 0 3px rgba(212,175,55,0.02);
        color: #FFFFFF;
    }
    .form-card .form-control::placeholder {
        color: rgba(255,255,255,0.1);
    }
    .form-card .form-control.is-invalid {
        border-color: rgba(244,67,54,0.2);
        box-shadow: 0 0 0 3px rgba(244,67,54,0.02);
    }
    .form-card .invalid-feedback {
        color: #EF9A9A;
        font-size: 0.7rem;
        font-family: 'Inter', sans-serif;
        margin-top: 4px;
    }
    .form-card .btn-submit {
        background: rgba(212,175,55,0.05);
        border: 1px solid rgba(212,175,55,0.08);
        color: #D4AF37;
        border-radius: 30px;
        padding: 10px 32px;
        font-size: 0.8rem;
        font-weight: 600;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .form-card .btn-submit:hover {
        background: rgba(212,175,55,0.08);
        border-color: rgba(212,175,55,0.15);
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        color: #F4D03F;
    }
    .form-card .btn-back {
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.03);
        color: rgba(255,255,255,0.3);
        border-radius: 30px;
        padding: 10px 32px;
        font-size: 0.8rem;
        font-weight: 500;
        font-family: 'Inter', sans-serif;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }
    .form-card .btn-back:hover {
        background: rgba(255,255,255,0.03);
        color: rgba(255,255,255,0.5);
    }
    @media (max-width: 768px) {
        .form-header { padding: 20px; }
        .form-header h4 { font-size: 1.3rem; }
        .form-header .header-icon { font-size: 2.5rem; }
        .form-card { padding: 20px; }
    }
</style>

<div class="form-header">
    <div class="gold-line"></div>
    <div class="header-icon"><i class="fas fa-door-open"></i></div>
    <h4><i class="fas fa-plus me-2" style="color:#D4AF37;opacity:0.3;"></i>Tambah Ruangan</h4>
    <p>Isi form berikut untuk menambahkan ruangan baru</p>
</div>

<div class="form-card">
    <form action="{{ route('rooms.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-code me-1"></i>Kode Ruangan <span class="text-danger">*</span></label>
                <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" 
                       value="{{ old('code') }}" placeholder="Contoh: R301" required>
                @error('code')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-door-open me-1"></i>Nama Ruangan <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                       value="{{ old('name') }}" placeholder="Contoh: Lab Komputer 301" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-user me-1"></i>Kapasitas <span class="text-danger">*</span></label>
                <input type="number" name="capacity" class="form-control @error('capacity') is-invalid @enderror" 
                       value="{{ old('capacity', 30) }}" min="1" placeholder="Jumlah kapasitas" required>
                @error('capacity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label"><i class="fas fa-map-pin me-1"></i>Lokasi <span class="text-danger">*</span></label>
                <input type="text" name="location" class="form-control @error('location') is-invalid @enderror" 
                       value="{{ old('location') }}" placeholder="Contoh: Gedung A Lt.3" required>
                @error('location')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="col-md-12 mb-3">
                <label class="form-label"><i class="fas fa-info-circle me-1"></i>Status</label>
                <select name="status" class="form-control">
                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="occupied" {{ old('status') == 'occupied' ? 'selected' : '' }}>Terpakai</option>
                </select>
            </div>
        </div>

        <div class="d-flex gap-3 mt-3">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save me-2"></i> Simpan
            </button>
            <a href="{{ route('rooms.index') }}" class="btn-back">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
    </form>
</div>
@endsection