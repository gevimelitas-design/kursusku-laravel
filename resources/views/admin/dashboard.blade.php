@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Dashboard Admin</h2>
    <p>Login sebagai: <strong>{{ auth()->user()->name }}</strong> (Admin)</p>
    <p>Hak akses: lihat, tambah, ubah, <strong>dan hapus</strong> data.</p>
    <a href="{{ route('courses.index') }}" class="btn btn-primary">Kelola Course</a>
    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Data Enrollment</a>
</div>
@endsection