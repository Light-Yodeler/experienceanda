@extends('layouts.admin')

@section('title', 'Manajemen Rekening Perusahaan')
@section('page-title', 'Manajemen Rekening Perusahaan')

@section('content')
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h2><i class="fas fa-university mr-2"></i>Manajemen Rekening Perusahaan</h2>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active">Rekening Perusahaan</li>
            </ol>
        </nav>
    </div>
    <button class="btn btn-primary" data-toggle="modal" data-target="#createAccountModal">
        <i class="fas fa-plus mr-1"></i> Tambah Rekening
    </button>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center">
        <i class="fas fa-table mr-2"></i> Daftar Rekening Perusahaan
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="accountsTable" class="table table-bordered table-hover" style="width:100%">
                <thead class="thead-light">
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Bank</th>
                        <th>Nomor Rekening</th>
                        <th>Atas Nama (Pemilik)</th>
                        <th width="100">Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

{{-- ==================== MODAL CREATE ==================== --}}
<div class="modal fade" id="createAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title"><i class="fas fa-plus-circle mr-2"></i>Tambah Rekening Baru</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="createAccountForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Bank <span class="text-danger">*</span></label>
                        <input type="text" name="bank_name" id="create_bank_name" class="form-control" placeholder="Contoh: BCA, Mandiri, BNI" required>
                        <div class="invalid-feedback" id="err_create_bank_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Nomor Rekening <span class="text-danger">*</span></label>
                        <input type="text" name="account_number" id="create_account_number" class="form-control" placeholder="Masukkan nomor rekening" required>
                        <div class="invalid-feedback" id="err_create_account_number"></div>
                    </div>
                    <div class="form-group">
                        <label>Atas Nama (Nama Pemilik) <span class="text-danger">*</span></label>
                        <input type="text" name="account_name" id="create_account_name" class="form-control" placeholder="Nama sesuai buku tabungan" required>
                        <div class="invalid-feedback" id="err_create_account_name"></div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" name="is_active" id="create_is_active" value="1" checked>
                            <label class="custom-control-label font-weight-bold" for="create_is_active">Rekening Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary" id="btnCreateAccount">
                        <i class="fas fa-save mr-1"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- ==================== MODAL EDIT ==================== --}}
<div class="modal fade" id="editAccountModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title"><i class="fas fa-edit mr-2"></i>Edit Rekening</h5>
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <form id="editAccountForm">
                <input type="hidden" id="edit_account_id">
                <div class="modal-body">
                    <div class="form-group">
                        <label>Nama Bank <span class="text-danger">*</span></label>
                        <input type="text" name="bank_name" id="edit_bank_name" class="form-control" required>
                        <div class="invalid-feedback" id="err_edit_bank_name"></div>
                    </div>
                    <div class="form-group">
                        <label>Nomor Rekening <span class="text-danger">*</span></label>
                        <input type="text" name="account_number" id="edit_account_number" class="form-control" required>
                        <div class="invalid-feedback" id="err_edit_account_number"></div>
                    </div>
                    <div class="form-group">
                        <label>Atas Nama (Nama Pemilik) <span class="text-danger">*</span></label>
                        <input type="text" name="account_name" id="edit_account_name" class="form-control" required>
                        <div class="invalid-feedback" id="err_edit_account_name"></div>
                    </div>
                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" name="is_active" id="edit_is_active" value="1">
                            <label class="custom-control-label font-weight-bold" for="edit_is_active">Rekening Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning" id="btnEditAccount">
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
    var table = $('#accountsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("admin.bank-accounts.index") }}',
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
            { data: 'bank_name' },
            { data: 'account_number' },
            { data: 'account_name' },
            { data: 'status', orderable: false, searchable: false },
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
        order: [[1, 'asc']],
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

    // ---- CREATE ACCOUNT ----
    $('#createAccountModal').on('show.bs.modal', function () {
        $('#createAccountForm')[0].reset();
        clearErrors('create');
    });

    $('#createAccountForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors('create');
        var btn = $('#btnCreateAccount').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menyimpan...');

        $.ajax({
            url: '{{ route("admin.bank-accounts.store") }}',
            method: 'POST',
            data: $(this).serialize(),
            success: function (res) {
                $('#createAccountModal').modal('hide');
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
                $('#btnCreateAccount').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Simpan');
            }
        });
    });

    // ---- EDIT ACCOUNT ----
    $(document).on('click', '.btn-edit', function () {
        var id = $(this).data('id');
        clearErrors('edit');
        $('#editAccountForm')[0].reset();

        $.get('{{ url("admin/bank-accounts") }}/' + id, function (data) {
            $('#edit_account_id').val(data.id);
            $('#edit_bank_name').val(data.bank_name);
            $('#edit_account_number').val(data.account_number);
            $('#edit_account_name').val(data.account_name);
            $('#edit_is_active').prop('checked', data.is_active);
            $('#editAccountModal').modal('show');
        });
    });

    $('#editAccountForm').on('submit', function (e) {
        e.preventDefault();
        clearErrors('edit');
        var id  = $('#edit_account_id').val();
        var btn = $('#btnEditAccount').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Memperbarui...');

        $.ajax({
            url: '{{ url("admin/bank-accounts") }}/' + id,
            method: 'POST',
            data: $(this).serialize() + '&_method=PUT',
            success: function (res) {
                $('#editAccountModal').modal('hide');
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
                $('#btnEditAccount').prop('disabled', false).html('<i class="fas fa-save mr-1"></i> Perbarui');
            }
        });
    });

    // ---- DELETE ACCOUNT ----
    $(document).on('click', '.btn-delete', function () {
        var id = $(this).data('id');
        Swal.fire({
            title: 'Hapus Rekening?',
            text: 'Data rekening ini akan dihapus permanen! Invoice yang dikaitkan ke rekening ini akan berubah menjadi Tanpa Rekening.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                $.ajax({
                    url: '{{ url("admin/bank-accounts") }}/' + id,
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
