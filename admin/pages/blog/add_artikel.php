<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Tulis Artikel Baru</h3>
                <p class="text-subtitle text-muted">Buat artikel blog untuk website Lab SE.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="index.php?action=blog_list">Blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Tambah</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <?php if (isset($error)): ?>
        <div class="alert alert-danger alert-dismissible show fade">
            <?= $error ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <section id="form-artikel">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">Form Artikel</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="" enctype="multipart/form-data">
                            
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Artikel <span class="text-danger">*</span></label>
                                <input type="text" id="judul" name="judul" class="form-control" 
                                       placeholder="Masukkan judul artikel..." required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kategori" class="form-label">Kategori <span class="text-danger">*</span></label>
                                    <select id="kategori" name="id_kategori" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach ($kategori_list as $kat): ?>
                                            <option value="<?= $kat['id_kategori'] ?>">
                                                <?= htmlspecialchars($kat['nama_kategori']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="penulis" class="form-label">Penulis <span class="text-danger">*</span></label>
                                    <input type="text" id="penulis" name="penulis" class="form-control" 
                                           value="<?= $_SESSION['username'] ?? '' ?>" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tanggal_publish" class="form-label">Tanggal Publish</label>
                                    <input type="datetime-local" id="tanggal_publish" name="tanggal_publish" 
                                           class="form-control" value="<?= date('Y-m-d\TH:i') ?>">
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select id="status" name="status" class="form-select" required>
                                        <option value="draft">Draft</option>
                                        <option value="published" selected>Published</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="gambar_utama" class="form-label">Gambar Utama <span class="text-danger">*</span></label>
                                <input type="file" id="gambar_utama" name="gambar_utama" 
                                       class="form-control" accept="image/*" required>
                                <small class="text-muted">Format: JPG, JPEG, PNG, WEBP (Max 5MB)</small>
                            </div>

                            <div class="mb-3">
                                <label for="konten" class="form-label">Konten Artikel <span class="text-danger">*</span></label>
                                <textarea id="konten" name="konten" required></textarea>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-send"></i> Publikasikan
                                </button>
                                <a href="index.php?action=blog_list" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<script src="/Lab_SE_Website/admin/vendor/jquery/jquery.min.js"></script>
<script src="/Lab_SE_Website/admin/assets/extensions/summernote/summernote.min.js"></script>
<script src="/Lab_SE_Website/admin/assets/extensions/sweetalert2/sweetalert2.all.min.js"></script>

<script>
$(document).ready(function() {
    // 1. Inisialisasi Summernote
    $('#konten').summernote({
        placeholder: 'Tulis konten artikel di sini...',
        tabsize: 2,
        height: 400,
        toolbar: [
            ['style', ['style']],
            ['font', ['bold', 'underline', 'clear']],
            ['color', ['color']],
            ['para', ['ul', 'ol', 'paragraph']],
            ['table', ['table']],
            ['insert', ['link', 'picture', 'video']],
            ['view', ['fullscreen', 'codeview', 'help']]
        ],
        callbacks: {
            // Callback saat gambar diupload
            onImageUpload: function(files) {
                // Upload gambar ke server, bukan base64
                sendFile(files[0]);
            },
            // Callback saat gambar dihapus (opsional, untuk hapus file di server)
            onMediaDelete : function(target) {
                deleteFile(target[0].src);
            }
        }
    });

    // Fungsi Upload Gambar via AJAX
    function sendFile(file) {
        var data = new FormData();
        data.append("file", file);
        $.ajax({
            data: data,
            type: "POST",
            url: "upload_image_summernote.php", // File PHP untuk handle upload
            cache: false,
            contentType: false,
            processData: false,
            success: function(url) {
                // Masukkan URL gambar ke editor
                // Perbaikan: Gunakan selector $('#konten') bukan $('#summernote')
                $('#konten').summernote('insertImage', url);
            },
            error: function(data) {
                console.log(data);
                Swal.fire('Error', 'Gagal mengupload gambar', 'error');
            }
        });
    }

    // Fungsi Hapus Gambar (Opsional)
    function deleteFile(src) {
        $.ajax({
            data: {src : src},
            type: "POST",
            url: "delete_image_summernote.php", // File PHP untuk hapus
            cache: false,
            success: function(response) {
                console.log(response);
            }
        });
    }

    // 2. Konfirmasi Submit Form (Sudah Oke)
    $('form').on('submit', function(e) {
        // Logika SweetAlert kamu sudah benar, pertahankan.
        // Summernote otomatis sinkron ke textarea saat submit.
        var content = $('#konten').val();
        if(content.trim() === '') {
             e.preventDefault();
             Swal.fire('Gagal', 'Konten artikel tidak boleh kosong!', 'warning');
        }
    });

    // Konfirmasi sebelum submit
    $('form').on('submit', function(e) {
        e.preventDefault();
        var form = this;

        Swal.fire({
            title: 'Publikasikan Artikel?',
            text: "Pastikan semua data sudah benar.",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#435ebe',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Publikasikan!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>