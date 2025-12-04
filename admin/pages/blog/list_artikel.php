<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Kelola Blog & Artikel</h3>
                <p class="text-subtitle text-muted">Daftar semua artikel blog Lab Software Engineering.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Blog</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title m-0">Daftar Artikel</h5>
                <a href="index.php?action=blog_add" class="btn btn-primary btn-sm">
                    <i class="bi bi-plus-lg"></i> Tulis Artikel Baru
                </a>
            </div>
            <div class="card-body">
                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Gambar</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th>Views</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if (!empty($blog_list)):
                            $no = 1;
                            foreach ($blog_list as $row):
                                $statusBadge = $row['status'] == 'published' ? 'success' : 'warning';
                                $statusText = $row['status'] == 'published' ? 'Published' : 'Draft';
                        ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <?php if (!empty($row['gambar_utama'])): ?>
                                            <img src="<?= BASE_URL ?>assets/img/blog/<?= htmlspecialchars($row['gambar_utama']) ?>" 
                                                 alt="Thumbnail" 
                                                 style="width: 60px; height: 60px; object-fit: cover; border-radius: 5px;">
                                        <?php else: ?>
                                            <div style="width: 60px; height: 60px; background: #e9ecef; border-radius: 5px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-image text-muted"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= htmlspecialchars($row['judul']) ?></strong>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary"><?= htmlspecialchars($row['nama_kategori']) ?></span>
                                    </td>
                                    <td><?= htmlspecialchars($row['penulis']) ?></td>
                                    <td><?= date('d/m/Y', strtotime($row['tanggal_publish'])) ?></td>
                                    <td>
                                        <i class="bi bi-eye"></i> <?= number_format($row['views']) ?>
                                    </td>
                                    <td>
                                        <span class="badge bg-<?= $statusBadge ?>"><?= $statusText ?></span>
                                    </td>
                                    <td>
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="<?= BASE_URL ?>pages/detail_blog.php?slug=<?= $row['slug'] ?>" 
                                               target="_blank"
                                               class="btn btn-sm btn-info"
                                               title="Lihat">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="index.php?action=blog_edit&id=<?= $row['id_blog'] ?>"
                                                class="btn btn-sm btn-warning"
                                                title="Edit">
                                                <i class="bi bi-pencil-square"></i>
                                            </a>
                                            <a href="index.php?action=blog_delete&id=<?= $row['id_blog'] ?>"
                                                class="btn btn-sm btn-danger btn-delete"
                                                title="Hapus">
                                                <i class="bi bi-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            <?php
                            endforeach;
                        else:
                            ?>
                            <tr>
                                <td colspan="9" class="text-center">Belum ada artikel.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</div>

<script src="/Lab_SE_Website/admin/assets/extensions/simple-datatables/umd/simple-datatables.js"></script>
<script src="/Lab_SE_Website/admin/assets/static/js/pages/simple-datatables.js"></script>

<script src="/Lab_SE_Website/admin/assets/extensions/sweetalert2/sweetalert2.all.min.js"></script>
<script src="/Lab_SE_Website/admin/vendor/jquery/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        <?php if (isset($_SESSION['swal_success'])): ?>
            Swal.fire({
                title: 'Berhasil!',
                text: '<?= $_SESSION['swal_success']; ?>',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false
            });
            <?php unset($_SESSION['swal_success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['swal_error'])): ?>
            Swal.fire({
                title: 'Gagal!',
                text: '<?= $_SESSION['swal_error']; ?>',
                icon: 'error'
            });
            <?php unset($_SESSION['swal_error']); ?>
        <?php endif; ?>

        $('.btn-delete').on('click', function(e) {
            e.preventDefault();
            var url = $(this).attr('href');

            Swal.fire({
                title: 'Yakin hapus artikel ini?',
                text: "Artikel yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        });
    });
</script>