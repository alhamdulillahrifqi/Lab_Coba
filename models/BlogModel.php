<?php
class BlogModel
{
    private $conn;

    public function __construct($db)
    {
        $this->conn = $db;
    }

    // Ambil semua artikel blog
    public function getAllBlog($status = 'published', $limit = null)
    {
        $query = "SELECT 
                    b.id_blog,
                    b.judul,
                    b.slug,
                    b.konten,
                    b.gambar_utama,
                    b.penulis,
                    b.tanggal_publish,
                    b.views,
                    b.status,
                    k.nama_kategori,
                    k.slug as kategori_slug
                FROM blog b
                LEFT JOIN kategori_blog k ON b.id_kategori = k.id_kategori";
        
        if ($status) {
            $query .= " WHERE b.status = :status";
        }
        
        $query .= " ORDER BY b.tanggal_publish DESC";
        
        if ($limit) {
            $query .= " LIMIT :limit";
        }

        $stmt = $this->conn->prepare($query);
        
        if ($status) {
            $stmt->bindParam(':status', $status);
        }
        
        if ($limit) {
            $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil artikel berdasarkan slug
    public function getBlogBySlug($slug)
    {
        $query = "SELECT 
                    b.*,
                    k.nama_kategori,
                    k.slug as kategori_slug
                FROM blog b
                LEFT JOIN kategori_blog k ON b.id_kategori = k.id_kategori
                WHERE b.slug = :slug
                LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':slug', $slug);
        $stmt->execute();
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Update views
        if ($result) {
            $this->incrementViews($result['id_blog']);
        }
        
        return $result;
    }

    // Ambil artikel berdasarkan ID
    public function getBlogById($id)
    {
        $query = "SELECT * FROM blog WHERE id_blog = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Ambil artikel berdasarkan kategori
    public function getBlogByKategori($slug_kategori)
    {
        $query = "SELECT 
                    b.*,
                    k.nama_kategori,
                    k.slug as kategori_slug
                FROM blog b
                INNER JOIN kategori_blog k ON b.id_kategori = k.id_kategori
                WHERE k.slug = :slug AND b.status = 'published'
                ORDER BY b.tanggal_publish DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':slug', $slug_kategori);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Tambah artikel baru
    public function create($data)
    {
        $query = "INSERT INTO blog 
                  (judul, slug, id_kategori, konten, gambar_utama, penulis, status, tanggal_publish) 
                  VALUES 
                  (:judul, :slug, :id_kategori, :konten, :gambar_utama, :penulis, :status, :tanggal_publish)";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':judul', $data['judul']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':id_kategori', $data['id_kategori']);
        $stmt->bindParam(':konten', $data['konten']);
        $stmt->bindParam(':gambar_utama', $data['gambar_utama']);
        $stmt->bindParam(':penulis', $data['penulis']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':tanggal_publish', $data['tanggal_publish']);
        
        return $stmt->execute();
    }

    // Update artikel
    public function update($id, $data)
    {
        $query = "UPDATE blog SET 
                  judul = :judul,
                  slug = :slug,
                  id_kategori = :id_kategori,
                  konten = :konten,
                  gambar_utama = :gambar_utama,
                  penulis = :penulis,
                  status = :status,
                  tanggal_publish = :tanggal_publish,
                  updated_at = NOW()
                  WHERE id_blog = :id";
        
        $stmt = $this->conn->prepare($query);
        
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':judul', $data['judul']);
        $stmt->bindParam(':slug', $data['slug']);
        $stmt->bindParam(':id_kategori', $data['id_kategori']);
        $stmt->bindParam(':konten', $data['konten']);
        $stmt->bindParam(':gambar_utama', $data['gambar_utama']);
        $stmt->bindParam(':penulis', $data['penulis']);
        $stmt->bindParam(':status', $data['status']);
        $stmt->bindParam(':tanggal_publish', $data['tanggal_publish']);
        
        return $stmt->execute();
    }

    // Hapus artikel
    public function delete($id)
    {
        $query = "DELETE FROM blog WHERE id_blog = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Ambil semua kategori
    public function getAllKategori()
    {
        $query = "SELECT * FROM kategori_blog ORDER BY nama_kategori ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Generate slug dari judul
    public function generateSlug($judul, $id = null)
    {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $judul)));
        
        // Cek apakah slug sudah ada
        $query = "SELECT COUNT(*) as total FROM blog WHERE slug = :slug";
        if ($id) {
            $query .= " AND id_blog != :id";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':slug', $slug);
        if ($id) {
            $stmt->bindParam(':id', $id);
        }
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Jika slug sudah ada, tambahkan angka
        if ($result['total'] > 0) {
            $slug = $slug . '-' . time();
        }
        
        return $slug;
    }

    // Increment views
    private function incrementViews($id)
    {
        $query = "UPDATE blog SET views = views + 1 WHERE id_blog = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    // Search artikel
    public function searchBlog($keyword)
    {
        $keyword = '%' . $keyword . '%';
        $query = "SELECT 
                    b.*,
                    k.nama_kategori,
                    k.slug as kategori_slug
                FROM blog b
                LEFT JOIN kategori_blog k ON b.id_kategori = k.id_kategori
                WHERE (b.judul ILIKE :keyword OR b.konten ILIKE :keyword)
                AND b.status = 'published'
                ORDER BY b.tanggal_publish DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':keyword', $keyword);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil artikel populer
    public function getPopularBlog($limit = 5)
    {
        $query = "SELECT 
                    b.*,
                    k.nama_kategori
                FROM blog b
                LEFT JOIN kategori_blog k ON b.id_kategori = k.id_kategori
                WHERE b.status = 'published'
                ORDER BY b.views DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ambil artikel terbaru
    public function getLatestBlog($limit = 5)
    {
        $query = "SELECT 
                    b.*,
                    k.nama_kategori
                FROM blog b
                LEFT JOIN kategori_blog k ON b.id_kategori = k.id_kategori
                WHERE b.status = 'published'
                ORDER BY b.tanggal_publish DESC
                LIMIT :limit";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}