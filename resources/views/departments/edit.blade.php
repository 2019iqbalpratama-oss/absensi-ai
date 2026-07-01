@extends('adminlte::page')

@section('title', 'Edit Department')

@section('content_header')
    <h1>Edit Department</h1>
@stop

@section('content')

<div class="card">
    <div class="card-body">

        <form action="{{ route('departments.update', $department->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">
                <label>Nama Department</label>

                <input
                    type="text"
                    name="name"
                    class="form-control"
                    value="{{ $department->name }}"
                    required>
            </div>

            <div class="mb-3">
                <label>Deskripsi</label>

                <textarea
                    name="description"
                    class="form-control"
                    rows="4">{{ $department->description }}</textarea>
            </div>

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('departments.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>
</div>

@stop