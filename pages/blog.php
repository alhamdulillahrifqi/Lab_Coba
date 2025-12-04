<?php
if (!defined('BASE_URL')) {
    if (file_exists('../includes/config.php')) {
        require_once '../includes/config.php';
    } else {
        define('BASE_URL', '../');
    }
}

// Gunakan controller untuk ambil data
require_once '../config/config.php';
require_once '../models/BlogModel.php';
require_once '../controllers/BlogController.php';

$database = new Database();
$db = $database->getConnection();
$blogModel = new BlogModel($db);
$blogController = new BlogController($blogModel);

// Ambil data artikel published
$articles = $blogModel->getAllBlog('published');
$kategori_list = $blogModel->getAllKategori();

$page_title = "Blog & Berita";
$site_title = "Lab SE";

include '../includes/header.php'; 
include '../includes/navbar.php'; 
?>

<style>
    .blog-hero-banner {
        background-image: url('../assets/img/lab1.jpg'); 
        background-size: cover;
        background-position: center;
        background-attachment: fixed;
        position: relative;
        padding: 6rem 1.5rem;
        text-align: center;
        color: white;
        background-color: #2d465e;
    }
    .blog-hero-banner::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.75); 
        z-index: 1;
    }
    .blog-hero-banner .container {
        position: relative;
        z-index: 2;
    }
    .blog-hero-banner h1, 
    .blog-hero-banner p {
        color: #ffffff !important;
        text-shadow: 0 2px 15px rgba(0, 0, 0, 0.8);
    }
    
    .blog-card {
        border: none;
        border-radius: 1rem;
        overflow: hidden;
        background-color: #fff;
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.05);
        transition: all 0.4s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }
    .blog-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15);
    }
    .blog-card img {
        height: 220px;
        object-fit: cover;
        width: 100%;
        transition: transform 0.5s ease;
    }
    .blog-card:hover img {
        transform: scale(1.05);
    }
    .blog-card-body {
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .blog-title a {
        color: #2d465e;
        text-decoration: none;
        font-weight: 700;
        transition: color 0.3s;
    }
    .blog-title a:hover {
        color: var(--accent-color, #0d6efd);
    }
    .blog-footer {
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid #eee;
        font-size: 0.85rem;
        color: #6c757d;
        display: flex;
        justify-content: space-between;
    }
</style>

<section class="blog-hero-banner d-flex align-items-center">
    <div class="container" data-aos="fade-down" data-aos-duration="1000">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <span class="badge bg-primary rounded-pill mb-3 px-3 py-2">News & Updates</span>
                <h1 class="display-4 fw-bold mb-3">Jelajahi Dunia Software Engineering</h1>
                <p class="lead mb-4">Berita terbaru, artikel teknis, dan wawasan seputar teknologi dari Laboratorium Software Engineering.</p>
                
                <div class="input-group mb-3 shadow-sm">
                    <input type="text" id="searchInput" class="form-control form-control-lg border-0" placeholder="Cari artikel menarik...">
                    <button class="btn btn-primary px-4" type="button"><i class="bi bi-search"></i> Cari</button>
                </div>
            </div>
        </div>
    </div>
</section>

<main>
    <div class="container my-5">
        
        <div class="row mb-5" data-aos="fade-up">
            <div class="col-12 d-flex justify-content-center flex-wrap gap-2">
                <button class="btn btn-outline-primary active rounded-pill" data-kategori="all">Semua</button>
                <?php foreach ($kategori_list as $kat): ?>
                    <button class="btn btn-outline-secondary rounded-pill" data-kategori="<?= htmlspecialchars($kat['slug']) ?>">
                        <?= htmlspecialchars($kat['nama_kategori']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="row g-4" id="articleContainer">
            <?php 
            if (!empty($articles)):
                $delay = 0; 
                foreach ($articles as $artikel) : 
                    $delay += 100;
                    
                    // Potong konten untuk preview
                    $konten_preview = strip_tags($artikel['konten']);
                    $konten_preview = substr($konten_preview, 0, 150) . '...';
                    
                    $gambar = !empty($artikel['gambar_utama']) 
                        ? BASE_URL . 'assets/img/blog/' . $artikel['gambar_utama']
                        : 'https://placehold.co/800x600/png?text=No+Image';
            ?>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $delay ?>" data-kategori="<?= htmlspecialchars($artikel['kategori_slug']) ?>">
                    <article class="blog-card">
                        
                        <div class="overflow-hidden">
                            <img src="<?= $gambar ?>" alt="<?= htmlspecialchars($artikel['judul']) ?>" loading="lazy">
                        </div>

                        <div class="blog-card-body">
                            <div class="text-primary fw-bold text-uppercase small mb-2"><?= htmlspecialchars($artikel['nama_kategori']) ?></div>
                            
                            <h3 class="h5 blog-title mb-3">
                                <a href="<?= BASE_URL ?>pages/detail_blog.php?slug=<?= htmlspecialchars($artikel['slug']) ?>">
                                    <?= htmlspecialchars($artikel['judul']) ?>
                                </a>
                            </h3>
                            
                            <p class="text-muted small mb-4 flex-grow-1">
                                <?= htmlspecialchars($konten_preview) ?>
                            </p>

                            <div class="blog-footer">
                                <span><i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($artikel['tanggal_publish'])) ?></span>
                                <span><i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($artikel['penulis']) ?></span>
                            </div>
                        </div>

                    </article>
                </div>
            <?php 
                endforeach;
            else:
            ?>
                <div class="col-12 text-center py-5">
                    <i class="bi bi-inbox display-1 text-muted opacity-25"></i>
                    <p class="text-muted mt-3">Belum ada artikel tersedia.</p>
                </div>
            <?php endif; ?>
        </div>

    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Filter Kategori
    const filterButtons = document.querySelectorAll('[data-kategori]');
    const articles = document.querySelectorAll('#articleContainer > div');
    
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const kategori = this.getAttribute('data-kategori');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active', 'btn-outline-primary'));
            filterButtons.forEach(btn => btn.classList.add('btn-outline-secondary'));
            this.classList.remove('btn-outline-secondary');
            this.classList.add('active', 'btn-outline-primary');
            
            // Filter articles
            articles.forEach(article => {
                const articleKat = article.getAttribute('data-kategori');
                if (kategori === 'all' || articleKat === kategori) {
                    article.style.display = 'block';
                } else {
                    article.style.display = 'none';
                }
            });
        });
    });
    
    // Search
    const searchInput = document.getElementById('searchInput');
    searchInput.addEventListener('keyup', function() {
        const searchTerm = this.value.toLowerCase();
        
        articles.forEach(article => {
            const title = article.querySelector('.blog-title a').textContent.toLowerCase();
            const preview = article.querySelector('.text-muted.small').textContent.toLowerCase();
            
            if (title.includes(searchTerm) || preview.includes(searchTerm)) {
                article.style.display = 'block';
            } else {
                article.style.display = 'none';
            }
        });
    });
});
</script>

<?php include '../includes/footer.php'; ?>