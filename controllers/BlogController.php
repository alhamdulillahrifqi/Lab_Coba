<?php
class BlogController
{
    private $model;
    private $root;

    public function __construct(BlogModel $model)
    {
        $this->model = $model;
        $this->root = $_SERVER['DOCUMENT_ROOT'] . '/Lab_SE_Website';
    }

    // ========== ADMIN FUNCTIONS ==========

    // Tampilkan list blog di admin
    public function index()
    {
        try {
            $blog_list = $this->model->getAllBlog(null); // Ambil semua status
            include $this->root . '/admin/pages/blog/list_artikel.php';
        } catch (Exception $e) {
            echo "<div class='alert alert-danger'>Kesalahan: " . $e->getMessage() . "</div>";
        }
    }

    // Form tambah artikel
    public function add()
    {
        $error = null;
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Generate slug
                $slug = $this->model->generateSlug($_POST['judul']);
                
                // Upload gambar
                $gambar_utama = $this->uploadGambar($_FILES['gambar_utama']);
                
                $data = [
                    'judul' => trim($_POST['judul']),
                    'slug' => $slug,
                    'id_kategori' => $_POST['id_kategori'],
                    'konten' => $_POST['konten'],
                    'gambar_utama' => $gambar_utama,
                    'penulis' => $_POST['penulis'] ?? $_SESSION['username'],
                    'status' => $_POST['status'],
                    'tanggal_publish' => $_POST['tanggal_publish'] ?? date('Y-m-d H:i:s')
                ];

                if ($this->model->create($data)) {
                    $_SESSION['swal_success'] = "Artikel berhasil ditambahkan!";
                    header("Location: index.php?action=blog_list");
                    exit();
                } else {
                    throw new Exception("Gagal menyimpan artikel.");
                }

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }
        
        // Ambil list kategori untuk dropdown
        $kategori_list = $this->model->getAllKategori();
        include $this->root . '/admin/pages/blog/add_artikel.php';
    }

    // Form edit artikel
    public function edit($id)
    {
        $error = null;
        $data_old = $this->model->getBlogById($id);
        
        if (!$data_old) {
            echo "Artikel tidak ditemukan!";
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                // Generate slug jika judul berubah
                $slug = ($_POST['judul'] != $data_old['judul']) 
                    ? $this->model->generateSlug($_POST['judul'], $id)
                    : $data_old['slug'];
                
                // Upload gambar baru jika ada
                if (!empty($_FILES['gambar_utama']['name'])) {
                    $gambar_utama = $this->uploadGambar($_FILES['gambar_utama']);
                    // Hapus gambar lama
                    if (!empty($data_old['gambar_utama'])) {
                        $this->deleteGambar($data_old['gambar_utama']);
                    }
                } else {
                    $gambar_utama = $data_old['gambar_utama'];
                }
                
                $data = [
                    'judul' => trim($_POST['judul']),
                    'slug' => $slug,
                    'id_kategori' => $_POST['id_kategori'],
                    'konten' => $_POST['konten'],
                    'gambar_utama' => $gambar_utama,
                    'penulis' => $_POST['penulis'],
                    'status' => $_POST['status'],
                    'tanggal_publish' => $_POST['tanggal_publish']
                ];

                if ($this->model->update($id, $data)) {
                    $_SESSION['swal_success'] = "Artikel berhasil diperbarui!";
                    header("Location: index.php?action=blog_list");
                    exit();
                } else {
                    throw new Exception("Gagal mengupdate artikel.");
                }

            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        $kategori_list = $this->model->getAllKategori();
        include $this->root . '/admin/pages/blog/edit_artikel.php';
    }

    // Hapus artikel
    public function delete($id)
    {
        if (empty($id)) {
            $_SESSION['swal_error'] = "ID artikel tidak ditemukan!";
            header("Location: index.php?action=blog_list");
            exit;
        }

        // Ambil data artikel untuk hapus gambar
        $artikel = $this->model->getBlogById($id);
        
        if ($this->model->delete($id)) {
            // Hapus gambar jika ada
            if (!empty($artikel['gambar_utama'])) {
                $this->deleteGambar($artikel['gambar_utama']);
            }
            $_SESSION['swal_success'] = "Artikel berhasil dihapus!";
        } else {
            $_SESSION['swal_error'] = "Gagal menghapus artikel!";
        }
        
        header("Location: index.php?action=blog_list");
        exit();
    }

    // ========== PUBLIC FUNCTIONS ==========

    // Tampilkan list blog di halaman publik
    public function publicIndex()
    {
        try {
            $articles = $this->model->getAllBlog('published');
            $kategori_list = $this->model->getAllKategori();
            include $this->root . '/pages/blog.php';
        } catch (Exception $e) {
            echo "Terjadi kesalahan saat memuat blog.";
        }
    }

    // Tampilkan detail artikel
    public function detail($slug)
    {
        try {
            $artikel = $this->model->getBlogBySlug($slug);
            
            if (!$artikel) {
                echo "<div class='alert alert-danger'>Artikel tidak ditemukan!</div>";
                return;
            }

            // Ambil artikel terkait (kategori sama)
            $related_articles = $this->model->getBlogByKategori($artikel['kategori_slug']);
            
            // Hapus artikel saat ini dari related
            $related_articles = array_filter($related_articles, function($item) use ($artikel) {
                return $item['id_blog'] != $artikel['id_blog'];
            });
            $related_articles = array_slice($related_articles, 0, 3);

            include $this->root . '/pages/detail_blog.php';
        } catch (Exception $e) {
            echo "Terjadi kesalahan saat memuat artikel.";
        }
    }

    // Filter berdasarkan kategori
    public function filterByKategori($slug)
    {
        try {
            $articles = $this->model->getBlogByKategori($slug);
            $kategori_list = $this->model->getAllKategori();
            include $this->root . '/pages/blog.php';
        } catch (Exception $e) {
            echo "Terjadi kesalahan saat memuat blog.";
        }
    }

    // ========== HELPER FUNCTIONS ==========

    private function uploadGambar($file)
    {
        if (empty($file['name'])) {
            return null;
        }

        $targetDir = $this->root . "/assets/img/blog/";
        
        // Buat folder jika belum ada
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        // Validasi
        if ($file['error'] !== 0) {
            throw new Exception("Error saat upload file");
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if (!in_array($fileExt, $allowed)) {
            throw new Exception("Format file tidak diizinkan. Gunakan: jpg, jpeg, png, webp");
        }

        if ($file['size'] > 5000000) { // 5MB
            throw new Exception("Ukuran file terlalu besar (max 5MB)");
        }

        $fileName = time() . "_" . uniqid() . "." . $fileExt;
        $targetFile = $targetDir . $fileName;

        if (move_uploaded_file($file["tmp_name"], $targetFile)) {
            return $fileName;
        }
        
        throw new Exception("Gagal upload gambar.");
    }

    private function deleteGambar($fileName)
    {
        $filePath = $this->root . "/assets/img/blog/" . $fileName;
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }
}