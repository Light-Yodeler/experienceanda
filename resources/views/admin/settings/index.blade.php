@extends('layouts.admin')

@section('title', 'Pengaturan Profil')
@section('page-title', 'Pengaturan Profil Hotel')

@section('content')
<div class="row">
    <div class="col-lg-8">
        <!-- Settings Form Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-cog mr-2"></i>Edit Profil Hotel / Perusahaan
                </h6>
            </div>
            <div class="card-body">
                <form id="settingForm" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- Hotel/Company Name -->
                    <div class="form-group mb-4">
                        <label for="hotel_name" class="font-weight-bold text-dark">Nama Hotel / Perusahaan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-hotel"></i></span>
                            </div>
                            <input type="text" class="form-control form-control-lg" id="hotel_name" name="hotel_name" 
                                   value="{{ $hotelName }}" placeholder="Masukkan nama hotel/perusahaan" required>
                        </div>
                        <small class="form-text text-muted">Nama ini akan ditampilkan pada Halaman Login, Dashboard, Sidebar, dan Judul Halaman secara global.</small>
                    </div>

                    <!-- Hotel/Company Initials -->
                    <div class="form-group mb-4">
                        <label for="hotel_initials" class="font-weight-bold text-dark">Inisial Hotel / Perusahaan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-signature"></i></span>
                            </div>
                            <input type="text" class="form-control" id="hotel_initials" name="hotel_initials" 
                                   value="{{ $hotelInitials }}" placeholder="Contoh: ABR" required maxlength="10">
                        </div>
                        <small class="form-text text-muted">Inisial ini akan digunakan sebagai awalan pada nomor invoice (misal: INV-<b>ABR</b>-ROOM-...).</small>
                    </div>

                    <!-- Hotel/Company Address -->
                    <div class="form-group mb-4">
                        <label for="hotel_address" class="font-weight-bold text-dark">Alamat Hotel / Perusahaan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                            </div>
                            <input type="text" class="form-control" id="hotel_address" name="hotel_address" 
                                   value="{{ $hotelAddress }}" placeholder="Contoh: Jl. Raya Toyapakeh, Nusa Penida, Bali" required>
                        </div>
                        <small class="form-text text-muted">Alamat ini akan dicetak di bagian header atas invoice tagihan hotel dan restoran.</small>
                    </div>

                    <!-- Hotel/Company Phone -->
                    <div class="form-group mb-4">
                        <label for="hotel_phone" class="font-weight-bold text-dark">Nomor Telepon Hotel / Perusahaan <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                            </div>
                            <input type="text" class="form-control" id="hotel_phone" name="hotel_phone" 
                                   value="{{ $hotelPhone }}" placeholder="Contoh: +62 812-3456-7890" required>
                        </div>
                        <small class="form-text text-muted">Nomor telepon ini akan dicetak di bagian header atas invoice tagihan hotel dan restoran.</small>
                    </div>

                    <!-- Hotel/Company Copyright -->
                    <div class="form-group mb-4">
                        <label for="hotel_copyright" class="font-weight-bold text-dark">Teks Hak Cipta (Copyright) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text"><i class="fas fa-copyright"></i></span>
                            </div>
                            <input type="text" class="form-control" id="hotel_copyright" name="hotel_copyright" 
                                   value="{{ $hotelCopyright }}" placeholder="Contoh: &copy; 2026 Hotel Anda. All Rights Reserved." required>
                        </div>
                        <small class="form-text text-muted">Mendukung format entitas HTML (seperti <code>&amp;copy;</code> untuk simbol &copy;).</small>
                    </div>

                    <!-- Logo Upload -->
                    <div class="form-group mb-4">
                        <label for="hotel_logo" class="font-weight-bold text-dark">Unggah Logo Baru</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="hotel_logo" name="hotel_logo" accept="image/*">
                            <label class="custom-file-label" for="hotel_logo">Pilih berkas gambar...</label>
                        </div>
                        <small class="form-text text-muted mt-2">Format yang didukung: JPEG, PNG, JPG, GIF, SVG. Ukuran maksimal 2MB (2048 KB).</small>
                    </div>

                    <div class="border-top pt-3 text-right">
                        <button type="submit" class="btn btn-primary btn-lg px-5 font-weight-bold" id="btnSimpanSettings">
                            Simpan Perubahan <i class="fas fa-save ml-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Preview Panel -->
    <div class="col-lg-4">
        <div class="card shadow mb-4">
            <div class="card-header py-3 bg-white">
                <h6 class="m-0 font-weight-bold text-primary">
                    <i class="fas fa-image mr-2"></i>Pratinjau Logo
                </h6>
            </div>
            <div class="card-body text-center bg-light">
                <div class="p-4 border rounded bg-white shadow-sm d-flex flex-column align-items-center justify-content-center" 
                     style="min-height: 250px;">
                    
                    <div id="logoPreviewContainer" class="d-flex align-items-center justify-content-center" style="width: 100%; height: 180px;">
                        @if($hotelLogo)
                            <img src="{{ asset($hotelLogo) }}" alt="Logo Hotel" id="imgPreview" class="img-fluid" 
                                 style="max-height: 160px; max-width: 100%; object-fit: contain; border-radius: 0.5rem;">
                        @else
                            <div id="noLogoPlaceholder" class="text-center py-4">
                                <i class="fas fa-hotel fa-4x text-muted mb-3"></i>
                                <h6 class="text-muted font-weight-bold">Belum Ada Logo</h6>
                                <p class="small text-muted mb-0">Ikon default hotel digunakan</p>
                            </div>
                            <img src="" alt="Logo Hotel" id="imgPreview" class="img-fluid d-none" 
                                 style="max-height: 160px; max-width: 100%; object-fit: contain; border-radius: 0.5rem;">
                        @endif
                    </div>

                    <div class="mt-3 text-center">
                        <span class="badge badge-secondary" id="previewBadge">Current Logo</span>
                        @if($hotelLogo)
                            <div class="mt-2" id="deleteLogoBtnContainer">
                                <button type="button" class="btn btn-outline-danger btn-sm font-weight-bold animate-pulse" id="btnHapusLogo">
                                    <i class="fas fa-trash-alt mr-1"></i> Hapus Logo
                                </button>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. Label File Upload dinamis
    $('#hotel_logo').on('change', function(e) {
        const fileName = e.target.files[0] ? e.target.files[0].name : "Pilih berkas gambar...";
        $(this).next('.custom-file-label').html(fileName);

        // 2. FileReader Live Preview
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(event) {
                $('#noLogoPlaceholder').addClass('d-none');
                $('#imgPreview').attr('src', event.target.result).removeClass('d-none');
                $('#previewBadge').removeClass('badge-secondary').addClass('badge-info').text('Pratinjau Baru (Belum Disimpan)');
            }
            reader.readAsDataURL(file);
        }
    });

    // 3. Submit Settings via AJAX
    $('#settingForm').on('submit', function(e) {
        e.preventDefault();

        // Tampilkan loading state
        const btn = $('#btnSimpanSettings');
        const origText = btn.html();
        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm mr-2"></span>Menyimpan...');

        // Menggunakan FormData untuk mengirimkan file upload
        const formData = new FormData(this);

        $.ajax({
            url: "{{ route('admin.settings.update') }}",
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(res) {
                if (res.success) {
                    showToast(res.message, 'success');
                    
                    // Reload halaman agar perubahan nama & logo langsung ter-render di sidebar/header
                    setTimeout(() => window.location.reload(), 1200);
                }
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(origText);
                handleAjaxError(xhr);
            }
        });
    });

    // 4. Hapus Logo via AJAX
    $('#btnHapusLogo').on('click', function() {
        Swal.fire({
            title: 'Hapus Logo Hotel?',
            text: 'Logo hotel saat ini akan dihapus dan kembali ke ikon default.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#e74a3b',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Memproses...',
                    text: 'Sedang menghapus logo...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                $.ajax({
                    url: "{{ route('admin.settings.deleteLogo') }}",
                    type: 'POST',
                    success: function(res) {
                        if (res.success) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: res.message,
                                icon: 'success',
                                timer: 1200,
                                showConfirmButton: false
                            });
                            setTimeout(() => window.location.reload(), 1200);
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
