@extends('layouts.admin')

@section('title', 'Manajemen Roles')
@section('page-title', 'Manajemen Roles')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="fas fa-user-tag mr-2"></i>Manajemen Roles</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Roles</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-success" data-toggle="modal" data-target="#createRoleModal">
        <i class="fas fa-plus mr-1"></i> Tambah Role
    </button>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center">
        <i class="fas fa-table mr-2"></i> Daftar Roles
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="rolesTable" class="table table-bordered table-hover" style="width:100%">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Role</th>
                        <th>Permissions</th>
                        <th width="100">Jumlah User</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ==================== MODAL CREATE ==================== --}}
<div class="modal fade" id="createRoleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title"><i class="fas fa-user-tag mr-2"></i>Tambah Role Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="createRoleForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Role <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="create_role_name" class="form-control"
                               placeholder="Contoh: editor, manager" required>
                        <div class="invalid-feedback" id="err_create_role_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Assign Permissions</label>
                        <div class="row" id="create_permissions_container">
                            @foreach($permissions as $permission)
                            <div class="col-md-4 col-6">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input"
                                           name="permissions[]"
                                           value="{{ $permission->name }}"
                                           id="create_perm_{{ $permission->id }}">
                                    <label class="custom-control-label" for="create_perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                            @if($permissions->isEmpty())
                                <div class="col-12">
                                    <p class="text-muted small">Belum ada permission. <a href="{{ route('admin.permissions.index') }}">Buat permission</a> terlebih dahulu.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success" id="btnCreateRole">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL EDIT ==================== --}}
<div class="modal fade" id="editRoleModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Role</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="editRoleForm">
                <input type="hidden" id="edit_role_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Role <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_role_name" class="form-control" required>
                        <div class="invalid-feedback" id="err_edit_role_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Assign Permissions</label>
                        <div class="row" id="edit_permissions_container">
                            @foreach($permissions as $permission)
                            <div class="col-md-4 col-6">
                                <div class="custom-control custom-checkbox mb-2">
                                    <input type="checkbox" class="custom-control-input edit-perm-check"
                                           name="permissions[]"
                                           value="{{ $permission->name }}"
                                           id="edit_perm_{{ $permission->id }}">
                                    <label class="custom-control-label" for="edit_perm_{{ $permission->id }}">
                                        {{ $permission->name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning" id="btnEditRole">
                        <i class="fas fa-save mr-1"></i> Perbarui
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
    var table = $('#rolesTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.roles.index") }}',
            type: 'GET',
        },
        columns: [
            {
                data: null, orderable: false, searchable: false,
                render: function (data, type, row, meta) { return meta.row + meta.settings._iDisplayStart + 1; }
            },
            { data: 'name' },
            { data: 'permissions', orderable: false },
            { data: 'users_count', orderable: false, className: 'text-center' },
            {
                data: 'actions', orderable: false, searchable: false,
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-warning btn-edit-role mr-1" data-id="${id}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger btn-delete-role" data-id="${id}" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
        order: [[0, 'asc']],
        pageLength: 10,
    });

    function clearErrors(prefix) {
        $(`[id^="err_${prefix}_"]`).text('').parent().find('.form-control').removeClass('is-invalid');
    }

    // ---- CREATE ----
    $('#createRoleModal').on('show.bs.modal', function () {
        $('#createRoleForm')[0].reset();
        clearErrors('create_role');
    });

    $('#createRoleForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors('create_role');
        $('#btnCreateRole').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("admin.roles.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                $('#createRoleModal').modal('hide');
                table.ajax.reload(null, false);
                showToast(res.message, 'success');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.name) {
                        $('#err_create_role_name').text(errors.name[0]);
                        $('#create_role_name').addClass('is-invalid');
                    }
                } else { handleAjaxError(xhr); }
            },
            complete: function () {
                $('#btnCreateRole').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
            }
        });
    });

    // ---- EDIT ----
    $(document).on('click', '.btn-edit-role', function () {
        var id = $(this).data('id');
        clearErrors('edit_role');
        $('.edit-perm-check').prop('checked', false);

        $.get('{{ url("admin/roles") }}/' + id, function (data) {
            $('#edit_role_id').val(data.id);
            $('#edit_role_name').val(data.name);
            data.permissions.forEach(function (p) {
                $('.edit-perm-check[value="' + p + '"]').prop('checked', true);
            });
            $('#editRoleModal').modal('show');
        });
    });

    $('#editRoleForm').on('submit', function (e) {
        e.preventDefault();
        var id = $('#edit_role_id').val();
        $('#btnEditRole').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memperbarui...');

        $.ajax({
            url: '{{ url("admin/roles") }}/' + id,
            method: 'POST',
            data: $(this).serialize() + '&_method=PUT',
            success: function (res) {
                $('#editRoleModal').modal('hide');
                table.ajax.reload(null, false);
                showToast(res.message, 'success');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    if (errors.name) {
                        $('#err_edit_role_name').text(errors.name[0]);
                        $('#edit_role_name').addClass('is-invalid');
                    }
                } else { handleAjaxError(xhr); }
            },
            complete: function () {
                $('#btnEditRole').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Perbarui');
            }
        });
    });

    // ---- DELETE ----
    $(document).on('click', '.btn-delete-role', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Role?',
            text: 'Role akan dihapus. Role sistem (admin, user) tidak dapat dihapus!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("admin/roles") }}/' + id,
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
