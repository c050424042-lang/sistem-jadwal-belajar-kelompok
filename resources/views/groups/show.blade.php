@extends('layouts.app')

@section('title', 'Detail Kelompok')

@section('content')
<div class="row">
    <!-- Info Kelompok -->
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-users"></i> {{ $group->name }}</h5>
                <div>
                    @if(Auth::id() == $group->created_by || Auth::user()->isAdmin())
                    <a href="{{ route('groups.edit', $group->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('groups.destroy', $group->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus kelompok ini?')">
                            <i class="fas fa-trash"></i> Hapus
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <tr>
                        <th width="200">Nama Kelompok</th>
                        <td>{{ $group->name }}</td>
                    </tr>
                    <tr>
                        <th>Slug</th>
                        <td>{{ $group->slug }}</td>
                    </tr>
                    <tr>
                        <th>Mata Kuliah</th>
                        <td>{{ $group->course->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Dosen Pembimbing</th>
                        <td>{{ $group->dosen->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $group->description ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge bg-{{ $group->status == 'active' ? 'success' : 'secondary' }}">
                                {{ $group->status == 'active' ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Publik</th>
                        <td>
                            @if($group->is_public)
                                <span class="badge bg-success"><i class="fas fa-globe"></i> Ya</span>
                            @else
                                <span class="badge bg-secondary"><i class="fas fa-lock"></i> Tidak</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Dibuat oleh</th>
                        <td>{{ $group->creator->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Dibuat</th>
                        <td>{{ $group->created_at->format('d/m/Y H:i') }}</td>
                    </tr>
                    <tr>
                        <th>Terakhir Update</th>
                        <td>{{ $group->updated_at->format('d/m/Y H:i') }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Statistik -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5><i class="fas fa-chart-bar"></i> Statistik</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label>Total Anggota</label>
                    <h3>{{ $totalMembers }} / {{ $group->max_members }}</h3>
                    <div class="progress">
                        <div class="progress-bar bg-success" style="width: {{ ($totalMembers / $group->max_members) * 100 }}%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <label>Total Jadwal</label>
                    <h3>{{ $totalSchedules }}</h3>
                </div>
                <div class="row">
                    <div class="col-6">
                        <div class="card bg-success text-white p-2">
                            <small>Akan Datang</small>
                            <h4>{{ $upcomingSchedules }}</h4>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="card bg-secondary text-white p-2">
                            <small>Selesai</small>
                            <h4>{{ $doneSchedules }}</h4>
                        </div>
                    </div>
                </div>
                <div class="mt-3">
                    @if(!$group->members()->where('user_id', Auth::id())->exists())
                        @if($group->is_public)
                            <form action="{{ route('groups.join', $group->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success w-100">
                                    <i class="fas fa-sign-in-alt"></i> Gabung Kelompok
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary w-100" disabled>
                                <i class="fas fa-lock"></i> Kelompok Privat
                            </button>
                        @endif
                    @elseif(Auth::id() != $group->created_by)
                        <form action="{{ route('groups.leave', $group->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Yakin keluar?')">
                                <i class="fas fa-sign-out-alt"></i> Keluar Kelompok
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Anggota -->
<div class="row mt-4">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-user-friends"></i> Daftar Anggota</h5>
                @if(Auth::id() == $group->created_by || Auth::user()->isAdmin())
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                    <i class="fas fa-plus"></i> Tambah Anggota
                </button>
                @endif
            </div>
            <div class="card-body">
                @if($group->members->isEmpty())
                    <p class="text-muted">Belum ada anggota</p>
                @else
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Role</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group->members as $member)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <i class="fas fa-user-circle"></i>
                                    {{ $member->name }}
                                    @if($member->id == $group->created_by)
                                        <span class="badge bg-primary">Creator</span>
                                    @endif
                                </td>
                                <td>{{ $member->email }}</td>
                                <td>
                                    <span class="badge bg-{{ $member->pivot->role == 'admin' ? 'warning' : 'info' }}">
                                        {{ $member->pivot->role }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $member->pivot->status == 'active' ? 'success' : 'danger' }}">
                                        {{ $member->pivot->status }}
                                    </span>
                                </td>
                                <td>
                                    @if($member->id != $group->created_by && (Auth::id() == $group->created_by || Auth::user()->isAdmin()))
                                        <form action="{{ route('groups.remove-member', [$group->id, $member->id]) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                                <i class="fas fa-user-minus"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @if($member->id == Auth::id() && $member->id != $group->created_by)
                                        <form action="{{ route('groups.leave', $group->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button class="btn btn-warning btn-sm" onclick="return confirm('Yakin keluar?')">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>
    </div>

    <!-- Jadwal Kelompok -->
    <div class="col-md-4">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5><i class="fas fa-calendar"></i> Jadwal</h5>
                <a href="{{ route('schedules.create') }}?group_id={{ $group->id }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Tambah
                </a>
            </div>
            <div class="card-body">
                @if($group->schedules->isEmpty())
                    <p class="text-muted">Belum ada jadwal</p>
                @else
                    @foreach($group->schedules as $schedule)
                        <div class="alert alert-{{ $schedule->status == 'upcoming' ? 'info' : 'secondary' }} alert-sm">
                            <strong>{{ $schedule->topic }}</strong>
                            <br>
                            <small>
                                {{ \Carbon\Carbon::parse($schedule->date)->format('d/m/Y') }}
                                {{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}
                            </small>
                            <br>
                            <span class="badge bg-{{ $schedule->status == 'upcoming' ? 'success' : 'secondary' }}">
                                {{ $schedule->status }}
                            </span>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Anggota -->
<div class="modal fade" id="addMemberModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('groups.add-member', $group->id) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Anggota</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label>Pilih User</label>
                        <select name="user_id" class="form-control" required>
                            <option value="">Pilih User</option>
                            @foreach($availableUsers as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection