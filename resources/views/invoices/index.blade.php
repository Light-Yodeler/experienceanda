@extends('layouts.admin')

@section('title', 'Daftar Invoice')
@section('page-title', 'Manajemen Invoice & Billing')

@section('content')
<div class="card shadow mb-4">
    <div class="card-header d-flex justify-content-between align-items-center py-3 bg-white">
        <h6 class="m-0 font-weight-bold text-primary"><i class="fas fa-file-invoice-dollar mr-2"></i>Daftar Tagihan Tamu</h6>
        
        @can('create-invoices')
        <div class="dropdown">
            <button class="btn btn-success btn-sm font-weight-bold dropdown-toggle shadow-sm text-white" type="button" id="createInvoiceBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <i class="fas fa-plus mr-1"></i> Buat Invoice Baru
            </button>
            <div class="dropdown-menu dropdown-menu-right shadow border-0" aria-labelledby="createInvoiceBtn">
                <a class="dropdown-item py-2" href="{{ route('invoices.create', ['type' => 'room']) }}">
                    <i class="fas fa-hotel text-primary mr-2"></i> Invoice Kamar
                </a>
                <a class="dropdown-item py-2" href="{{ route('invoices.create', ['type' => 'restaurant']) }}">
                    <i class="fas fa-utensils text-warning mr-2"></i> Invoice Restoran
                </a>
            </div>
        </div>
        @endcan
    </div>
    
    <div class="card-body">
        <!-- Filters -->
        <div class="row mb-4">
            <div class="col-md-6 mb-3 mb-md-0">
                <label class="font-weight-bold text-dark mb-2">Tipe Invoice:</label>
                <div class="btn-group btn-group-toggle shadow-sm d-flex" data-toggle="buttons" id="typeFilterGroup">
                    <label class="btn btn-outline-primary active btn-sm flex-fill font-weight-bold">
                        <input type="radio" name="filter_type" value="all" checked autocomplete="off"> Semua
                    </label>
                    <label class="btn btn-outline-purple btn-sm flex-fill font-weight-bold" style="--btn-color: #6f42c1;">
                        <input type="radio" name="filter_type" value="room" autocomplete="off"> <i class="fas fa-hotel mr-1"></i> Kamar
                    </label>
                    <label class="btn btn-outline-orange btn-sm flex-fill font-weight-bold" style="--btn-color: #fd7e14;">
                        <input type="radio" name="filter_type" value="restaurant" autocomplete="off"> <i class="fas fa-utensils mr-1"></i> Restoran
                    </label>
                </div>
            </div>
            <div class="col-md-6">
                <label class="font-weight-bold text-dark mb-2">Status Pembayaran:</label>
                <div class="btn-group btn-group-toggle shadow-sm d-flex" data-toggle="buttons" id="statusFilterGroup">
                    <label class="btn btn-outline-primary active btn-sm flex-fill font-weight-bold">
                        <input type="radio" name="filter_status" value="all" checked autocomplete="off"> Semua
                    </label>
                    <label class="btn btn-outline-success btn-sm flex-fill font-weight-bold">
                        <input type="radio" name="filter_status" value="paid" autocomplete="off"> <i class="fas fa-check-circle mr-1"></i> Lunas
                    </label>
                    <label class="btn btn-outline-danger btn-sm flex-fill font-weight-bold">
                        <input type="radio" name="filter_status" value="unpaid" autocomplete="off"> <i class="fas fa-times-circle mr-1"></i> Belum Lunas
                    </label>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="invoiceTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>Tipe</th>
                        <th>Tamu / Keterangan</th>
                        <th>Tanggal</th>
                        <th>Total Jumlah</th>
                        <th>Status</th>
                        <th>Metode Bayar</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* Custom purple & orange styling for toggle buttons */
    .btn-outline-purple {
        color: #6f42c1;
        border-color: #6f42c1;
    }
    .btn-outline-purple:hover, .btn-outline-purple.active {
        color: #fff !important;
        background-color: #6f42c1 !important;
        border-color: #6f42c1 !important;
    }
    
    .btn-outline-orange {
        color: #fd7e14;
        border-color: #fd7e14;
    }
    .btn-outline-orange:hover, .btn-outline-orange.active {
        color: #fff !important;
        background-color: #fd7e14 !important;
        border-color: #fd7e14 !important;
    }
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Initialize Datatables
    const table = $('#invoiceTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('invoices.index') }}",
            type: 'GET',
            data: function(d) {
                d.invoice_type = $('input[name="filter_type"]:checked').val() || 'all';
                d.payment_status = $('input[name="filter_status"]:checked').val() || 'all';
            }
        },
        columns: [
            { data: 'invoice_number', name: 'invoice_number' },
            { data: 'invoice_type', name: 'invoice_type', class: 'text-center' },
            { data: 'guest', name: 'guest' },
            { data: 'invoice_date', name: 'invoice_date' },
            { data: 'total_amount', name: 'total_amount', class: 'font-weight-bold text-dark' },
            { data: 'payment_status', name: 'payment_status', class: 'text-center' },
            { data: 'payment_method', name: 'payment_method', class: 'text-center' },
            { 
                data: 'actions', 
                name: 'actions', 
                orderable: false, 
                searchable: false,
                class: 'text-center',
                render: function(data) {
                    let viewBtn = `
                        <a href="/invoices/${data.id}" class="btn btn-primary btn-sm mr-1" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </a>
                    `;
                    let printBtn = `
                        <a href="/invoices/${data.id}/print" target="_blank" class="btn btn-secondary btn-sm mr-1" title="Cetak/Print">
                            <i class="fas fa-print"></i>
                        </a>
                    `;
                    
                    let editBtn = '';
                    @can('edit-invoices')
                        editBtn = `
                            <a href="/invoices/${data.id}/edit" class="btn btn-warning btn-sm mr-1" title="Edit Invoice">
                                <i class="fas fa-edit"></i>
                            </a>
                        `;
                    @endcan

                    let deleteBtn = '';
                    @can('delete-invoices')
                        deleteBtn = `
                            <button class="btn btn-danger btn-sm btn-delete-invoice" data-id="${data.id}" title="Hapus Invoice">
                                <i class="fas fa-trash"></i>
                            </button>
                        `;
                    @endcan

                    return `<div class="d-flex justify-content-center">${viewBtn} ${printBtn} ${editBtn} ${deleteBtn}</div>`;
                }
            }
        ],
        order: [[0, 'desc']],
        language: {
            search: "Cari Invoice:",
            lengthMenu: "Tampilkan _MENU_ invoice",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ invoice",
            paginate: {
                first: "Pertama",
                last: "Terakhir",
                next: "Selanjutnya",
                previous: "Sebelumnya"
            }
        }
    });

    // Refresh table on filter triggers
    $('input[name="filter_type"], input[name="filter_status"]').on('change', function() {
        table.ajax.reload();
    });

    // Delete Invoice confirmation
    $('#invoiceTable').on('click', '.btn-delete-invoice', function() {
        const id = $(this).data('id');
        
        Swal.fire({
            title: 'Hapus Invoice ini?',
            text: 'Data invoice dan seluruh detail item tagihan akan dihapus permanen!',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#858796',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: `/invoices/${id}`,
                    type: 'DELETE',
                    success: function(res) {
                        if (res.success) {
                            showToast(res.message, 'success');
                            table.ajax.reload();
                        }
                    },
                    error: handleAjaxError
                });
            }
        });
    });
});
</script>
@endpush
