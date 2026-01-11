@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold text-primary mb-0">Daftar Laporan Mahasiswa</h4>
                <a href="{{ route('tickets.create') }}" class="btn btn-primary rounded-pill shadow-sm">
                    <i class="bi bi-plus-lg"></i> Buat Laporan Baru
                </a>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th class="py-3">Judul</th>
                            <th class="py-3">Kategori</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tickets as $ticket)
                        <tr>
                            <td class="fw-semibold">{{ $ticket->title }}</td>
                            <td><span class="text-muted">{{ $ticket->category->name }}</span></td>
                            <td class="text-center">
                                @if($ticket->status == 'Pending')
                                    <span class="badge rounded-pill bg-danger px-3">Pending</span>
                                @elseif($ticket->status == 'In Progress')
                                    <span class="badge rounded-pill bg-warning text-dark px-3">In Progress</span>
                                @else
                                    <span class="badge rounded-pill bg-success px-3">Resolved</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('tickets.show', $ticket->id) }}" class="btn btn-outline-info btn-sm rounded-pill px-3">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection