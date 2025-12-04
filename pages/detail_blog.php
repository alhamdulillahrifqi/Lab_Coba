<?php
$root = $_SERVER['DOCUMENT_ROOT'] . '/Lab_SE_Website';

require_once $root . '/config/config.php';
require_once $root . '/models/BlogModel.php';
require_once $root . '/controllers/BlogController.php';

$database = new Database();
$db = $database->getConnection();
$blogModel = new BlogModel($db);

$slug = $_GET['slug'] ?? null;

if (!$slug) {
    header("Location: " . BASE_URL . "pages/blog.php");
    exit;
}

$artikel = $blogModel->getBlogBySlug($slug);

if (!$artikel) {
    echo "<div class='alert alert-danger'>Artikel tidak ditemukan!</div>";
    exit;
}

// Ambil artikel terkait
$related_articles = $blogModel->getBlogByKategori($artikel['kategori_slug']);
$related_articles = array_filter($related_articles, function($item) use ($artikel) {
    return $item['id_blog'] != $artikel['id_blog'];
});
$related_articles = array_slice($related_articles, 0, 3);

$page_title = $artikel['judul'];
$site_title = "Lab SE";

require_once $root . '/includes/header.php';
require_once $root . '/includes/navbar.php';
?>

<style>
.detail-hero {
    background-color: var(--accent-color, #6096B4); 
    color: var(--contrast-color, #ffffff);
    padding: 3rem 1.5rem;
    text-align: center;
}
.article-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin: 1.5rem 0;
    padding: 1rem 0;
    border-top: 1px solid #dee2e6;
    border-bottom: 1px solid #dee2e6;
}
.article-meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #dee2e6;
}
.article-image {
    width: 100%;
    height: 400px;
    object-fit: cover;
    border-radius: 1rem;
    margin-bottom: 2rem;
}
.article-content {
    font-size: 1.1rem;
    line-height: 1.8;
    color: #2c3e50;
}
.article-content img {
    max-width: 100%;
    height: auto;
    border-radius: 0.5rem;
    margin: 1.5rem 0;
}
.article-content h2,
.article-content h3 {
    margin-top: 2rem;
    margin-bottom: 1rem;
    color: #2d3748;
}
.related-card {
    border: none;
    border-radius: 0.75rem;
    overflow: hidden;
    transition: transform 0.3s;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.related-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
}
.related-card img {
    height: 180px;
    object-fit: cover;
}
</style>

<section class="detail-hero">
    <div class="container">
        <div class="row">
            <div class="col-lg-10 mx-auto">
                <span class="badge bg-light text-primary mb-3 px-3 py-2">
                    <?= htmlspecialchars($artikel['nama_kategori']) ?>
                </span>
                <h1 class="display-4 fw-bold mb-4"><?= htmlspecialchars($artikel['judul']) ?></h1>
                <div class="article-meta text-white-50">
                    <div class="article-meta-item">
                        <i class="bi bi-person-circle"></i>
                        <span><?= htmlspecialchars($artikel['penulis']) ?></span>
                    </div>
                    <div class="article-meta-item">
                        <i class="bi bi-calendar3"></i>
                        <span><?= date('d F Y', strtotime($artikel['tanggal_publish'])) ?></span>
                    </div>
                    <div class="article-meta-item">
                        <i class="bi bi-eye"></i>
                        <span><?= number_format($artikel['views']) ?> views</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<main class="container mb-5">
    <div class="row">
        <div class="col-lg-10 mx-auto">
            
            <?php if (!empty($artikel['gambar_utama'])): ?>
            <img src="<?= BASE_URL ?>assets/img/blog/<?= htmlspecialchars($artikel['gambar_utama']) ?>" 
                 alt="<?= htmlspecialchars($artikel['judul']) ?>"
                 class="article-image">
            <?php endif; ?>

            <article class="article-content">
                <?= $artikel['konten'] ?>
            </article>

            <hr class="my-5">

            <!-- Artikel Terkait -->
            <?php if (!empty($related_articles)): ?>
            <section>
                <h3 class="mb-4">Artikel Terkait</h3>
                <div class="row g-4">
                    <?php foreach ($related_articles as $related): 
                        $gambar_related = !empty($related['gambar_utama']) 
                            ? BASE_URL . 'assets/img/blog/' . $related['gambar_utama']
                            : 'https://placehold.co/400x300/png?text=No+Image';
                    ?>
                    <div class="col-md-4">
                        <div class="card related-card">
                            <img src="<?= $gambar_related ?>" class="card-img-top" alt="">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="<?= BASE_URL ?>pages/detail_blog.php?slug=<?= $related['slug'] ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($related['judul']) ?>
                                    </a>
                                </h5>
                                <p class="card-text">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        <?= date('d M Y', strtotime($related['tanggal_publish'])) ?>
                                    </small>
                                </p>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <div class="text-center mt-5">
                <a href="<?= BASE_URL ?>pages/blog.php" class="btn btn-outline-primary btn-lg rounded-pill px-5">
                    <i class="bi bi-arrow-left me-2"></i> Kembali ke Blog
                </a>
            </div>

        </div>
    </div>
</main>

<?php require_once $root . '/includes/footer.php'; ?>