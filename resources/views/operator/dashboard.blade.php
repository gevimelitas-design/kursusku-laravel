@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2>Dashboard Operator</h2>
    <p>Login sebagai: <strong>{{ auth()->user()->name }}</strong> (Operator)</p>
    <p>Hak akses: lihat, tambah, dan ubah data. <strong>Tidak bisa menghapus.</strong></p>
    <a href="{{ route('courses.index') }}" class="btn btn-primary">Lihat Course</a>
    <a href="{{ route('enrollments.index') }}" class="btn btn-secondary">Data Enrollment</a>
</div>
@endsection