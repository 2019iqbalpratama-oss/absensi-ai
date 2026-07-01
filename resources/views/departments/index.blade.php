@extends('adminlte::page')

@section('title', 'Department')

@section('content_header')
    <h1>Master Department</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Department
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-striped">

            <thead>
                <tr>
                    <th width="70">No</th>
                    <th>Nama Department</th>
                    <th>Deskripsi</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>

            <tbody>

            @forelse($departments as $department)

                <tr>

                    <td>{{ $loop->iteration }}</td>

                    <td>{{ $department->name }}</td>

                    <td>{{ $department->description }}</td>

                    <td>

                        <a href="{{ route('departments.edit', $department->id) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                      <form action="{{ route('departments.destroy', $department->id) }}"
      method="POST"
      style="display:inline;">

    @csrf
    @method('DELETE')

    <button
        type="submit"
        class="btn btn-danger btn-sm"
        onclick="return confirm('Yakin ingin menghapus department ini?')">

        Hapus

    </button>

</form>
                        </a>

                    </td>

                </tr>

            @empty

                <tr>

                    <td colspan="4" class="text-center">
                        Belum ada data Department
                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop