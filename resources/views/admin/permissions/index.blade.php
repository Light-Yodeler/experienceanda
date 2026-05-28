@extends('layouts.admin')

@section('title', 'Manajemen Permissions')
@section('page-title', 'Manajemen Permissions')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="fas fa-key mr-2"></i>Manajemen Permissions</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Permissions</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-info" data-toggle="modal" data-target="#createPermissionModal">
        <i class="fas fa-plus mr-1"></i> Tambah Permission
    </button>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex align-items-center">
                <i class="fas fa-table mr-2"></i> Daftar Permissions
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table id="permissionsTable" class="table table-bordered table-hover" style="width:100%">
                        <thead class="thead-light">
                            <tr>
                                <th width="50">No</th>
                                <th>Nama Permission</th>
                                <th width="120">Dipakai Roles</th>
                                <th width="80">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <i class="fas fa-info-circle mr-1"></i> Panduan Permission
            </div>
            <div class="card-body">
                <p class="small text-muted">Permission digunakan untuk membatasi akses fitur tertentu. Contoh penamaan:</p>
                <ul class="small text-muted pl-3">
                    <li><code>view-users</code> — Lihat daftar user</li>
                    <li><code>create-users</code> — Buat user baru</li>
                    <li><code>edit-users</code> — Edit user</li>
                    <li><code>delete-users</code> — Hapus user</li>
                    <li><code>manage-roles</code> — Kelola roles</li>
                    <li><code>view-reports</code> — Lihat laporan</li>
                </ul>
                <hr>
                <p class="small text-muted mb-0">Setelah dibuat, assign permission ke role di menu <a href="{{ route('admin.roles.index') }}">Roles</a>.</p>
            </div>
        </div>
    </div>
</div>

{{-- ==================== MODAL CREATE ==================== --}}
<div class="modal fade" id="createPermissionModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-key mr-2"></i>Tambah Permission Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="createPermissionForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Permission <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="create_perm_name" class="form-control"
                               placeholder="Contoh: view-users, create-posts" required>
                        <small class="form-text text-muted">Gunakan format kebab-case (huruf kecil, pisah dengan tanda -).</small>
                        <div class="invalid-feedback" id="err_perm_name"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info" id="btnCreatePermission">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(function () {
    // ---- DATATABLE ----
    var table = $('#permissionsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.permissions.index") }}',
            type: 'GET',
        },
        columns: [
            {
                data: null, orderable: false, searchable: false,
                render: function (data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; }
            },
            { data: 'name' },
            { data: 'roles_count', className: 'text-center', orderable: false },
            {
                data: 'actions', orderable: false, searchable: false,
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-danger btn-delete-perm" data-id="${id}" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
        order: [[0, 'asc']],
        pageLength: 15,
    });

    // ---- CREATE ----
    $('#createPermissionModal').on('show.bs.modal', function () {
        $('#createPermissionForm')[0].reset();
        $('#err_perm_name').text('');
        $('#create_perm_name').removeClass('is-invalid');
    });

    $('#createPermissionForm').on('submit', function (e) {
        e.preventDefault();
        $('#err_perm_name').text('');
        $('#create_perm_name').removeClass('is-invalid');
        $('#btnCreatePermission').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("admin.permissions.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                $('#createPermissionModal').modal('hide');
                table.ajax.reload(null, false);
                showToast(res.message, 'success');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.name) {
                        $('#err_perm_name').text(errors.name[0]);
                        $('#create_perm_name').addClass('is-invalid');
                    }
                } else { handleAjaxError(xhr); }
            },
            complete: function () {
                $('#btnCreatePermission').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
            }
        });
    });

    // ---- DELETE ----
    $(document).on('click', '.btn-delete-perm', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Permission?',
            text: 'Permission akan dihapus dari semua role yang menggunakannya!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("admin/permissions") }}/' + id,
                    method: 'POST',
                    data: { _method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        showToast(res.message, 'success');
                    },
                    error: function (xhr) { handleAjaxError(xhr); }
                });
            }
        });
    });
});
</script>
@endpush
