@extends('adminlte::page')

@section('title', 'Department')

@section('content_header')
    <h1>Master Department</h1>
@stop

@section('content')

@if(session('success'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: '{{ session('success') }}',
        timer: 1800,
        showConfirmButton: false
    });
});
</script>
@endif

<div class="card">

    <div class="card-header">

        <a href="{{ route('departments.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Department
        </a>

    </div>

    <div class="card-body">

        <table id="departmentTable" class="table table-bordered table-striped">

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

                        <a href="{{ route('departments.edit', $department->id) }}"
                           class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('departments.destroy', $department->id) }}"
                              method="POST"
                              class="d-inline form-delete">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="btn btn-danger btn-sm btn-delete">
                                Hapus
                            </button>

                        </form>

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

@section('js')

<script>
// SweetAlert Hapus
document.querySelectorAll('.form-delete').forEach(form => {

    form.addEventListener('submit', function(e){

        e.preventDefault();

        Swal.fire({
            title: 'Yakin?',
            text: 'Data yang dihapus tidak dapat dikembalikan.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result)=>{

            if(result.isConfirmed){
                form.submit();
            }

        });

    });

});

// DataTables
$(document).ready(function () {
    $('#departmentTable').DataTable({
        responsive: true,
        autoWidth: false,
        language: {
            search: "Cari:",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
            infoEmpty: "Tidak ada data",
            zeroRecords: "Data tidak ditemukan",
            emptyTable: "Belum ada data Department",
            paginate: {
                previous: "Sebelumnya",
                next: "Selanjutnya"
            }
        }
    });
});
</script>

@stop