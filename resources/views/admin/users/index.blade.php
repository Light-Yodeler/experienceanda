@extends('layouts.admin')

@section('title', 'Manajemen Users')
@section('page-title', 'Manajemen Users')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="fas fa-users mr-2"></i>Manajemen Users</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Users</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-primary" data-toggle="modal" data-target="#createUserModal">
        <i class="fas fa-plus mr-1"></i> Tambah User
    </button>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center">
        <i class="fas fa-table mr-2"></i> Daftar Users
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="usersTable" class="table table-bordered table-hover" style="width:100%">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th width="100">Tgl Daftar</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ==================== MODAL CREATE ==================== --}}
<div class="modal fade" id="createUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-user-plus mr-2"></i>Tambah User Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="createUserForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="create_name" class="form-control" placeholder="Nama lengkap" required>
                        <div class="invalid-feedback" id="err_create_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="create_email" class="form-control" placeholder="user@example.com" required>
                        <div class="invalid-feedback" id="err_create_email"></div>
                    </div>
                    <div class="form-group">
                        <label>Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" id="create_password" class="form-control" placeholder="Min. 8 karakter" required>
                        <div class="invalid-feedback" id="err_create_password"></div>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password <span class="text-danger">*</span></label>
                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                    </div>
                    <div class="form-group">
                        <label>Role <span class="text-danger">*</span></label>
                        <select name="role" id="create_role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="err_create_role"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnCreateUser">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL EDIT ==================== --}}
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-user-edit mr-2"></i>Edit User</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="editUserForm">
                <input type="hidden" id="edit_user_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="edit_name" class="form-control" required>
                        <div class="invalid-feedback" id="err_edit_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="edit_email" class="form-control" required>
                        <div class="invalid-feedback" id="err_edit_email"></div>
                    </div>
                    <div class="form-group">
                        <label>Password Baru <small class="text-muted">(kosongkan jika tidak diubah)</small></label>
                        <input type="password" name="password" id="edit_password" class="form-control" placeholder="Min. 8 karakter">
                        <div class="invalid-feedback" id="err_edit_password"></div>
                    </div>
                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Role <span class="text-danger">*</span></label>
                        <select name="role" id="edit_role" class="form-control" required>
                            <option value="">-- Pilih Role --</option>
                            @foreach($roles as $role)
                                <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback" id="err_edit_role"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning" id="btnEditUser">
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
    // ---- DATATABLE SERVER-SIDE ----
    var table = $('#usersTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.users.index") }}',
            type: 'GET',
        },
        columns: [
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function (data, type, row, meta) {
                    return meta.row + meta.settings._iDisplayStart + 1;
                }
            },
            { data: 'name' },
            { data: 'email' },
            { data: 'roles', orderable: false },
            { data: 'created_at', orderable: false },
            {
                data: 'actions',
                orderable: false,
                searchable: false,
                render: function (id) {
                    return `
                        <button class="btn btn-sm btn-warning btn-edit mr-1" data-id="${id}" title="Edit">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button class="btn btn-sm btn-danger btn-delete" data-id="${id}" title="Hapus">
                            <i class="fas fa-trash"></i>
                        </button>
                    `;
                }
            }
        ],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
        },
        order: [[0, 'asc']],
        pageLength: 10,
    });

    // ---- CLEAR FORM ERRORS ----
    function clearErrors(prefix) {
        $(`[id^="err_${prefix}_"]`).text('').parent().find('.form-control').removeClass('is-invalid');
    }

    function showFieldErrors(prefix, errors) {
        $.each(errors, function (field, messages) {
            $(`#err_${prefix}_${field}`).text(messages[0]);
            $(`#${prefix}_${field}`).addClass('is-invalid');
        });
    }

    // ---- CREATE USER ----
    $('#createUserModal').on('show.bs.modal', function () {
        $('#createUserForm')[0].reset();
        clearErrors('create');
    });

    $('#createUserForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors('create');
        var btn = $('#btnCreateUser').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("admin.users.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                $('#createUserModal').modal('hide');
                table.ajax.reload(null, false);
                showToast(res.message, 'success');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    showFieldErrors('create', xhr.responseJSON.errors);
                } else {
                    handleAjaxError(xhr);
                }
            },
            complete: function () {
                $('#btnCreateUser').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
            }
        });
    });

    // ---- EDIT USER ----
    $(document).on('click', '.btn-edit', function () {
        var id = $(this).data('id');
        clearErrors('edit');
        $('#editUserForm')[0].reset();

        $.get('{{ url("admin/users") }}/' + id, function (data) {
            $('#edit_user_id').val(data.id);
            $('#edit_name').val(data.name);
            $('#edit_email').val(data.email);
            $('#edit_role').val(data.role);
            $('#editUserModal').modal('show');
        });
    });

    $('#editUserForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors('edit');
        var id  = $('#edit_user_id').val();
        var btn = $('#btnEditUser').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memperbarui...');

        $.ajax({
            url: '{{ url("admin/users") }}/' + id,
            method: 'POST',
            data: $(this).serialize() + '&_method=PUT',
            success: function (res) {
                $('#editUserModal').modal('hide');
                table.ajax.reload(null, false);
                showToast(res.message, 'success');
            },
            error: function (xhr) {
                if (xhr.status === 422) {
                    showFieldErrors('edit', xhr.responseJSON.errors);
                } else {
                    handleAjaxError(xhr);
                }
            },
            complete: function () {
                $('#btnEditUser').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Perbarui');
            }
        });
    });

    // ---- DELETE USER ----
    $(document).on('click', '.btn-delete', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus User?',
            text: 'Data user akan dihapus permanen dan tidak bisa dikembalikan!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("admin/users") }}/' + id,
                    method: 'POST',
                    data: { _method: 'DELETE', _token: $('meta[name="csrf-token"]').attr('content') },
                    success: function (res) {
                        table.ajax.reload(null, false);
                        showToast(res.message, 'success');
                    },
                    error: function (xhr) {
                        handleAjaxError(xhr);
                    }
                });
            }
        });
    });
});
</script>
@endpush
