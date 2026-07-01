@extends('adminlte::page')

@section('title', 'Tambah Department')

@section('content_header')
    <h1>Tambah Department</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('departments.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label>Nama Department</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4"></textarea>
            </div>

            <button class="btn btn-success">
                Simpan
            </button>

            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

@stop