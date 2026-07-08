@extends('layouts.app')

@section('title', 'Data Ruangan')

@section('content')
<style>
    .rooms-header {
        background: linear-gradient(135deg, #0A1628 0%, #0F2040 40%, #0A1628 100%);
        border-radius: 20px;
        padding: 30px 35px;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(212,175,55,0.05);
        box-shadow: 0 10px 40px rgba(0,0,0,0.3);
    }
    .rooms-header .header-icon {
        position: absolute;
        right: 30px;
        bottom: 20px;
        font-size: 5rem;
        opacity: 0.03;
        color: #D4AF37;
    }
    .rooms-header .gold-line {
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 2px;
        background: linear-gradient(90deg, transparent, #D4AF37, rgba(212,175,55,0.3), transparent);
    }
    .rooms-header h4 {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        color: #FFFFFF;
        margin: 0;
        letter-spacing: 0.5px;
    }
    .rooms-header p {
        font-family: 'Inter', sans-serif;
        color: rgba(255,255,255,0.3);
        font-size: 0.85rem;
        margin: 0;
    }
    .rooms-header .btn-create {
        background: rgba(212,175,55,0.05);
        border: 1px solid rgba(212,175,55,0.08);
        color: #D4AF37;
        border-radius: 30px;
        padding: 8px 24px;
        font-size: 0.75rem;
        font-weight: 600;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .rooms-header .btn-create:hover {
        background: rgba(212,175,55,0.08);
        border-color: rgba(212,175,55,0.15);
        transform: translateY(-2px);
        color: #F4D03F;
    }
    .room-card {
        background: linear-gradient(145deg, #0F2040, #0A1628);
        border-radius: 16px;
        padding: 24px;
        transition: all 0.4s ease;
        height: 100%;
        border: 1px solid rgba(255,255,255,0.02);
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        cursor: pointer;
        position: relative;
        overflow: hidden;
    }
    .room-card:hover {
        transform: translateY(-6px);
        border-color: rgba(212,175,55,0.05);
        box-shadow: 0 12px 40px rgba(0,0,0,0.3);
    }
    .room-card .room-code {
        font-family: 'Playfair Display', serif;
        font-weight: 700;
        font-size: 1.4rem;
        color: #D4AF37;
        margin-bottom: 4px;
    }
    .room-card .room-name {
        font-family: 'Inter', sans-serif;
        font-weight: 600;
        font-size: 1rem;
        color: #FFFFFF;
        margin-bottom: 6px;
    }
    .room-card .room-location {
        font-family: 'Inter', sans-serif;
        font-size: 0.75rem;
        color: rgba(255,255,255,0.3);
        margin-bottom: 10px;
    }
    .room-card .room-capacity {
        font-family: 'Inter', sans-serif;
        font-size: 0.7rem;
        color: rgba(255,255,255,0.2);
    }
    .room-card .room-capacity span {
        color: rgba(255,255,255,0.5);
        font-weight: 600;
        font-size: 0.9rem;
    }
    .room-card .room-status {
        position: absolute;
        top: 16px;
        right: 16px;
        font-size: 0.55rem;
        padding: 2px 12px;
        border-radius: 20px;
        font-weight: 600;
        text-transform: uppercase;
        font-family: 'Inter', sans-serif;
    }
    .room-card .room-status.available {
        background: rgba(76,175,80,0.05);
        color: #81C784;
        border: 1px solid rgba(76,175,80,0.03);
    }
    .room-card .room-status.occupied {
        background: rgba(244,67,54,0.05);
        color: #EF9A9A;
        border: 1px solid rgba(244,67,54,0.03);
    }
    .room-card .room-arrow {
        position: absolute;
        right: 16px;
        bottom: 16px;
        color: rgba(212,175,55,0.08);
        transition: all 0.3s ease;
        font-size: 0.8rem;
    }
    .room-card:hover .room-arrow {
        color: rgba(212,175,55,0.3);
        transform: translateX(4px);
    }
    .room-card .room-icon {
        position: absolute;
        right: 10px;
        bottom: 30px;
        font-size: 3rem;
        opacity: 0.02;
        color: #D4AF37;
    }
    .empty-state {
        text-align: center;
        padding: 60px 20px;
    }
    .empty-state .empty-icon {
        font-size: 4rem;
        color: rgba(255,255,255,0.02);
        margin-bottom: 16px;
    }
    .empty-state h5 {
        font-family: 'Playfair Display', serif;
        color: rgba(255,255,255,0.2);
        margin-bottom: 8px;
    }
    .empty-state p {
        font-family: 'Inter', sans-serif;
        color: rgba(255,255,255,0.08);
        font-size: 0.85rem;
    }
    @media (max-width: 768px) {
        .rooms-header { padding: 20px; }
        .rooms-header h4 { font-size: 1.3rem; }
        .rooms-header .header-icon { font-size: 3rem; }
        .room-card { padding: 18px; }
        .room-card .room-code { font-size: 1.1rem; }
    }
</style>

<div class="rooms-header">
    <div class="gold-line"></div>
    <div class="header-icon"><i class="fas fa-door-open"></i></div>
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h4><i class="fas fa-door-open me-2" style="color:#D4AF37;opacity:0.3;"></i>Data Ruangan</h4>
            <p>Kelola dan lihat semua ruangan yang tersedia</p>
        </div>
        <a href="{{ route('rooms.create') }}" class="btn-create">
            <i class="fas fa-plus"></i> Tambah Ruangan
        </a>
    </div>
</div>

<div class="row g-4">
    @forelse($rooms as $room)
    <div class="col-xl-3 col-lg-4 col-md-6">
        <div class="room-card" onclick="window.location='{{ route('rooms.edit', $room->id) }}'">
            <div class="room-icon"><i class="fas fa-door-open"></i></div>
            <span class="room-status {{ $room->status }}">{{ $room->status == 'available' ? 'Tersedia' : 'Terpakai' }}</span>
            <div class="room-code">{{ $room->code }}</div>
            <div class="room-name">{{ $room->name }}</div>
            <div class="room-location"><i class="fas fa-map-pin me-1"></i> {{ $room->location }}</div>
            <div class="room-capacity"><i class="fas fa-user me-1"></i> Kapasitas: <span>{{ $room->capacity }}</span> orang</div>
            <div class="room-arrow"><i class="fas fa-arrow-right"></i></div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="empty-state">
            <div class="empty-icon"><i class="fas fa-door-open"></i></div>
            <h5>Belum Ada Ruangan</h5>
            <p>Mulai dengan menambahkan ruangan baru</p>
            <a href="{{ route('rooms.create') }}" class="btn btn-sm" style="color:#D4AF37;border:1px solid rgba(212,175,55,0.05);border-radius:30px;padding:8px 24px;margin-top:10px;transition:all 0.3s ease;" onmouseover="this.style.background='rgba(212,175,55,0.02)'" onmouseout="this.style.background='transparent'">
                <i class="fas fa-plus me-1"></i> Tambah Ruangan
            </a>
        </div>
    </div>
    @endforelse
</div>
@endsection