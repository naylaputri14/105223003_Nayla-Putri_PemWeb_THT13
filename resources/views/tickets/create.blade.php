@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold text-primary mb-0">Buat Laporan Keluhan</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('tickets.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Judul Keluhan</label>
                            <input type="text" name="title" class="form-control form-control-lg bg-light" placeholder="Contoh: AC Kelas Rusak" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kategori</label>
                            <select name="category_id" class="form-select bg-light" required>
                                <option value="" disabled selected>Pilih Kategori...</option>
                                @foreach(\App\Models\Category::all() as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Lokasi & Deskripsi</label>
                            <input type="text" name="location" class="form-control mb-2 bg-light" placeholder="Lokasi (Contoh: Gedung B, Ruang 302)" required>
                            <textarea name="description" class="form-control bg-light" rows="4" placeholder="Jelaskan detail keluhan Anda secara lengkap..." required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Bukti Foto <small class="text-muted">(Maks 2MB, jpg/png)</small></label>
                            <input type="file" name="image" class="form-control bg-light" required>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-success btn-lg shadow-sm">Kirim Laporan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection