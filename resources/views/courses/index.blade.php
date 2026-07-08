@extends('layouts.app')

@section('title', 'Data Mata Kuliah')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5><i class="fas fa-book"></i> Data Mata Kuliah</h5>
        <a href="{{ route('courses.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Mata Kuliah
        </a>
    </div>
    <div class="card-body">
        <table class="table table-bordered table-hover" id="dataTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Kode</th>
                    <th>Nama Mata Kuliah</th>
                    <th>SKS</th>
                    <th>Semester</th>
                    <th>Dosen Pengampu</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($courses as $course)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-primary">{{ $course->code }}</span></td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->sks }}</td>
                    <td>{{ $course->semester }}</td>
                    <td>
                        @foreach($course->dosen as $dosen)
                            <span class="badge bg-info">{{ $dosen->name }}</span>
                        @endforeach
                    </td>
                    <td>
                        <a href="{{ route('courses.edit', $course->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('courses.destroy', $course->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable();
    });
</script>
@endsection