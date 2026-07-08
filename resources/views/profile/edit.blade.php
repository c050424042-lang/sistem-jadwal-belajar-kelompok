@extends('layouts.app')

@section('title', 'Edit Profil')

@section('content')
<style>
    .profile-wrapper {
        background: white;
        border-radius: 20px;
        box-shadow: 0 2px 15px rgba(0,0,0,0.06);
        overflow: hidden;
    }
    .profile-wrapper .profile-cover {
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
        padding: 30px;
        color: white;
        text-align: center;
    }
    .profile-wrapper .profile-cover .profile-avatar {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.3);
        object-fit: cover;
        background: white;
        padding: 3px;
    }
    .profile-wrapper .profile-cover .profile-name {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.4rem;
        margin-top: 12px;
    }
    .profile-wrapper .profile-body {
        padding: 30px;
    }
    .profile-wrapper .profile-body .form-label {
        font-weight: 600;
        color: #4a5568;
    }
    .profile-wrapper .profile-body .form-control {
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        padding: 10px 15px;
        transition: all 0.3s ease;
    }
    .profile-wrapper .profile-body .form-control:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.1);
    }
    .photo-upload-wrapper {
        position: relative;
        display: inline-block;
        cursor: pointer;
    }
    .photo-upload-wrapper input[type="file"] {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        opacity: 0;
        cursor: pointer;
        z-index: 10;
    }
    .photo-upload-wrapper .photo-preview {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid rgba(255,255,255,0.4);
        transition: all 0.3s ease;
        background: white;
        padding: 3px;
    }
    .photo-upload-wrapper:hover .photo-preview {
        border-color: #667eea;
        opacity: 0.9;
    }
    .photo-upload-wrapper .upload-overlay {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        background: rgba(0,0,0,0.6);
        color: white;
        padding: 6px;
        border-radius: 0 0 50% 50%;
        font-size: 0.65rem;
        text-align: center;
        backdrop-filter: blur(5px);
    }
    .password-section {
        background: #f8fafc;
        border-radius: 12px;
        padding: 20px;
        margin-top: 20px;
    }
    .alert-success {
        background: #d4edda;
        color: #155724;
        padding: 12px 20px;
        border-radius: 10px;
        border: 1px solid #c3e6cb;
        margin-bottom: 20px;
    }
    .alert-danger {
        background: #f8d7da;
        color: #721c24;
        padding: 12px 20px;
        border-radius: 10px;
        border: 1px solid #f5c6cb;
        margin-bottom: 20px;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="profile-wrapper">
            <div class="profile-cover">
                <div class="photo-upload-wrapper" onclick="document.getElementById('photoInput').click()">
                    @php
                        $photoPreview = $user->photo && file_exists(public_path('storage/photos/' . $user->photo)) 
                            ? asset('storage/photos/' . $user->photo) 
                            : 'https://ui-avatars.com/api/?name=' . urlencode($user->name) . '&background=667eea&color=fff&size=120&bold=true';
                    @endphp
                    <img src="{{ $photoPreview }}" 
                         alt="{{ $user->name }}" 
                         class="photo-preview" 
                         id="photoPreview"
                         onerror="this.src='https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=667eea&color=fff&size=120&bold=true'">
                    <div class="upload-overlay">
                        <i class="fas fa-camera"></i> Ganti Foto
                    </div>
                </div>
                <div class="profile-name">{{ $user->name }}</div>
                <div style="color:rgba(255,255,255,0.7); font-size:0.9rem;">
                    <i class="fas fa-envelope"></i> {{ $user->email }}
                </div>
            </div>

            <div class="profile-body">
                @if(session('success'))
                    <div class="alert-success">
                        <i class="fas fa-check-circle"></i> {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-danger">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-danger">
                        <i class="fas fa-exclamation-circle"></i> 
                        @foreach($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" id="profileForm">
                    @csrf
                    @method('PUT')

                    <input type="file" name="photo" id="photoInput" accept="image/*" style="display:none;" onchange="previewImage(event)">

                    <div class="row">
                        <div class="col-12 mb-3">
                            <label class="form-label"><i class="fas fa-user"></i> Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-phone"></i> Telepon</label>
                            <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror" 
                                   value="{{ old('phone', $user->phone) }}" placeholder="08123456789">
                            @error('phone')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label"><i class="fas fa-id-card"></i> NIM / NIDN</label>
                            <input type="text" class="form-control" value="{{ $user->nim ?? $user->nidn ?? '-' }}" disabled>
                            <small class="text-muted">Tidak dapat diubah</small>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label"><i class="fas fa-map-pin"></i> Alamat</label>
                            <textarea name="address" class="form-control @error('address') is-invalid @enderror" 
                                      rows="3" placeholder="Jl. Contoh No. 1, Jakarta">{{ old('address', $user->address) }}</textarea>
                            @error('address')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>
                    </div>

                    <div class="password-section">
                        <h6 class="mb-3"><i class="fas fa-lock text-warning"></i> Ubah Password</h6>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password Saat Ini</label>
                                <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" 
                                       placeholder="Masukkan password lama">
                                @error('current_password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Password Baru</label>
                                <input type="password" name="new_password" class="form-control @error('new_password') is-invalid @enderror" 
                                       placeholder="Masukkan password baru">
                                @error('new_password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Konfirmasi Password</label>
                                <input type="password" name="new_password_confirmation" class="form-control" 
                                       placeholder="Konfirmasi password baru">
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <a href="{{ route('profile') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('photoPreview');
            preview.src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    document.getElementById('profileForm').addEventListener('submit', function() {
        const btn = this.querySelector('button[type="submit"]');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
        btn.disabled = true;
    });
</script>
@endsection