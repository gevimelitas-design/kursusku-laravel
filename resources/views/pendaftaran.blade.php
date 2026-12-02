@extends('layouts.app')

@section('content')
<div class="container py-5" style="max-width: 900px;">
    <span class="badge bg-success mb-2">Pendaftaran Publik</span>
    <h2 class="fw-bold">Daftar Kursus</h2>
    <p class="text-muted">Isi formulir berikut tanpa perlu login. Data Anda akan tercatat sebagai peserta kursus.</p>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Course <span class="text-danger">*</span></label>
                    <select name="course_id" class="form-select @error('course_id') is-invalid @enderror">
                        <option value="">-- Pilih course --</option>
                        @foreach ($courses as $course)
                            <option value="{{ $course->id }}" @selected(old('course_id') == $course->id)>
                                {{ $course->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('course_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control @error('name') is-invalid @enderror"
                               placeholder="Nama sesuai identitas">
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror"
                               placeholder="nama@email.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. HP <span class="text-danger">*</span></label>
                        <input type="text" name="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror"
                               placeholder="Contoh: 081234567890">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Foto Participant</label>
                        <input type="file" name="photo"
                               class="form-control @error('photo') is-invalid @enderror">
                        <div class="form-text">Opsional. Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                        @error('photo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2">Daftar</button>
            </form>
        </div>
    </div>

    <p class="text-muted text-center small mt-3">
        Email yang sudah pernah terdaftar tidak akan dibuatkan data peserta baru,
        dan satu email hanya dapat mendaftar satu kali pada course yang sama.
    </p>
</div>
@endsection