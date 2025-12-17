<?php
include 'header.php';
include 'koneksi.php';

// Fetch recipes from database
$sql = "SELECT * FROM recipes LIMIT 12";
$result = $conn->query($sql);
?>

<main>
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h2>🍳 Selamat Datang di Resep Kuliner</h2>
            <p>Temukan berbagai resep masakan Indonesia, tips memasak, dan berbagi pengalaman kuliner terbaik</p>
            <div style="margin-top: 2rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="resep.php" class="btn btn-primary">
                    <i class="fas fa-book-open"></i> Jelajahi Resep
                </a>
                <a href="kirim_resep.php" class="btn btn-outline" style="background: rgba(255,255,255,0.2); border-color: white; color: white;">
                    <i class="fas fa-plus-circle"></i> Kirim Resep
                </a>
            </div>
        </div>
    </section>

    <!-- Featured Recipes Section -->
    <section class="featured-content container">
        <h2><i class="fas fa-fire"></i> Resep Pilihan</h2>
        <div class="resep-grid">
            <?php
            if ($result && $result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo '<div class="card scroll-reveal">';
                    echo '<div style="position: relative; overflow: hidden; border-radius: 0.75rem; margin-bottom: 1rem;">';
                    if (!empty($row['image_url'])) {
                        echo '<img src="' . htmlspecialchars($row['image_url']) . '" alt="' . htmlspecialchars($row['name']) . '" style="width: 100%; height: 200px; object-fit: cover;">';
                    }
                    echo '<div style="position: absolute; top: 10px; right: 10px; background: var(--primary-gradient); color: white; padding: 0.5rem 1rem; border-radius: 2rem; font-size: 0.875rem; font-weight: 600;">';
                    echo '<i class="fas fa-clock"></i> ' . ($row['prep_time'] + $row['cook_time']) . ' min';
                    echo '</div>';
                    echo '</div>';
                    echo '<h3>' . htmlspecialchars($row['name']) . '</h3>';
                    echo '<p>' . htmlspecialchars(substr($row['description'], 0, 100)) . '...</p>';
                    echo '<div style="display: flex; gap: 1rem; margin-bottom: 1rem; flex-wrap: wrap;">';
                    echo '<span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;"><i class="fas fa-users"></i> ' . $row['servings'] . ' porsi</span>';
                    echo '<span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;"><i class="fas fa-signal"></i> ' . $row['difficulty'] . '</span>';
                    echo '</div>';
                    echo '<a href="resep.php?recipe=' . urlencode($row['slug']) . '" class="btn btn-primary" style="width: 100%;"><i class="fas fa-arrow-right"></i> Lihat Resep</a>';
                    echo '</div>';
                }
            } else {
                // Fallback static content
                $recipes = [
                    ['name' => 'Rendang Daging', 'slug' => 'rendang', 'desc' => 'Resep rendang daging yang lezat dan mudah dibuat.'],
                    ['name' => 'Sate Ayam', 'slug' => 'sate', 'desc' => 'Sate ayam dengan bumbu kacang yang gurih.'],
                    ['name' => 'Nasi Goreng', 'slug' => 'nasi', 'desc' => 'Nasi goreng spesial dengan berbagai bahan.'],
                    ['name' => 'Gado-Gado', 'slug' => 'gado-gado', 'desc' => 'Salad sayuran dengan bumbu kacang yang segar.']
                ];
                
                foreach ($recipes as $recipe) {
                    echo '<div class="card scroll-reveal">';
                    echo '<h3>' . $recipe['name'] . '</h3>';
                    echo '<p>' . $recipe['desc'] . '</p>';
                    echo '<a href="resep.php?recipe=' . $recipe['slug'] . '" class="btn btn-primary">Lihat Resep</a>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </section>

    <!-- Statistics Section -->
    <section class="container" style="padding: 3rem 1.5rem;">
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; text-align: center;">
            <div class="scroll-reveal" style="padding: 2rem; background: var(--primary-gradient); color: white; border-radius: 1rem; box-shadow: var(--shadow-lg);">
                <i class="fas fa-book-open" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: white;">500+</h3>
                <p style="color: rgba(255,255,255,0.9);">Resep Masakan</p>
            </div>
            <div class="scroll-reveal" style="padding: 2rem; background: var(--secondary-gradient); color: white; border-radius: 1rem; box-shadow: var(--shadow-lg);">
                <i class="fas fa-users" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: white;">10K+</h3>
                <p style="color: rgba(255,255,255,0.9);">Pengguna Aktif</p>
            </div>
            <div class="scroll-reveal" style="padding: 2rem; background: var(--accent-gradient); color: white; border-radius: 1rem; box-shadow: var(--shadow-lg);">
                <i class="fas fa-star" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: white;">4.8/5</h3>
                <p style="color: rgba(255,255,255,0.9);">Rating Pengguna</p>
            </div>
            <div class="scroll-reveal" style="padding: 2rem; background: var(--success-gradient); color: white; border-radius: 1rem; box-shadow: var(--shadow-lg);">
                <i class="fas fa-comments" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="font-size: 2.5rem; margin-bottom: 0.5rem; color: white;">1K+</h3>
                <p style="color: rgba(255,255,255,0.9);">Diskusi Forum</p>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="testimonial-section container">
        <h2><i class="fas fa-quote-left"></i> Apa Kata Mereka?</h2>
        <div class="testimonial-grid">
            <div class="testimonial-card scroll-reveal">
                <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 1rem;">A</div>
                    <div>
                        <strong>Ani Wijaya</strong>
                        <div style="color: var(--warning-color);">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p>"Resep rendang ini sangat mudah diikuti dan rasanya luar biasa! Keluarga saya sangat menyukainya."</p>
            </div>
            <div class="testimonial-card scroll-reveal">
                <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--secondary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 1rem;">B</div>
                    <div>
                        <strong>Budi Santoso</strong>
                        <div style="color: var(--warning-color);">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p>"Website yang sangat membantu! Saya jadi lebih suka masak di rumah. Tips-tipsnya juga sangat berguna."</p>
            </div>
            <div class="testimonial-card scroll-reveal">
                <div style="display: flex; align-items: center; margin-bottom: 1rem;">
                    <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--accent-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; margin-right: 1rem;">C</div>
                    <div>
                        <strong>Citra Dewi</strong>
                        <div style="color: var(--warning-color);">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <p>"Gado-gado ini menjadi favorit keluarga saya! Resepnya jelas dan mudah dipraktikkan."</p>
            </div>
        </div>
    </section>

    <!-- Gallery Section -->
    <section class="gallery-section container">
        <h2><i class="fas fa-images"></i> Galeri Foto</h2>
        <div class="gallery-grid">
            <img src="img/rd.jpg" alt="Rendang Daging" class="scroll-reveal">
            <img src="img/sa.jpg" alt="Sate Ayam" class="scroll-reveal">
            <img src="img/ng.jpg" alt="Nasi Goreng" class="scroll-reveal">
            <img src="img/gg.jpg" alt="Gado-Gado" class="scroll-reveal">
            <img src="img/ay.jpg" alt="Ayam Penyet" class="scroll-reveal">
            <img src="img/bd.jpg" alt="Bakso" class="scroll-reveal">
            <img src="img/kt.jpg" alt="Kerak Telor" class="scroll-reveal">
            <img src="img/rb.jpg" alt="Roti Bakar" class="scroll-reveal">
            <img src="img/sb.jpg" alt="Sop Buntut" class="scroll-reveal">
            <img src="img/pc.jpg" alt="Pasta Carbonara" class="scroll-reveal">
            <img src="img/pm.jpg" alt="Pizza Margherita" class="scroll-reveal">
            <img src="img/s.jpg" alt="Sushi" class="scroll-reveal">
        </div>
    </section>

    <!-- Tips Section -->
    <section class="tips-section container">
        <h2><i class="fas fa-lightbulb"></i> Tips Memasak</h2>
        <div class="tips-grid">
            <div class="card scroll-reveal">
                <div style="font-size: 3rem; color: var(--primary-color); margin-bottom: 1rem;">
                    <i class="fas fa-list-check"></i>
                </div>
                <h3>Memilih Bahan Segar</h3>
                <p>Tips memilih bahan segar untuk masakan Anda agar hasil masakan lebih lezat dan bergizi.</p>
                <a href="tips.php" class="btn btn-primary">Baca Selengkapnya</a>
            </div>
            <div class="card scroll-reveal">
                <div style="font-size: 3rem; color: var(--secondary-color); margin-bottom: 1rem;">
                    <i class="fas fa-fire-burner"></i>
                </div>
                <h3>Teknik Memasak</h3>
                <p>Pelajari teknik memasak yang tepat untuk hasil terbaik dan masakan yang sempurna.</p>
                <a href="tips.php" class="btn btn-primary">Baca Selengkapnya</a>
            </div>
            <div class="card scroll-reveal">
                <div style="font-size: 3rem; color: var(--accent-color); margin-bottom: 1rem;">
                    <i class="fas fa-pepper-hot"></i>
                </div>
                <h3>Bumbu dan Rempah</h3>
                <p>Panduan lengkap menggunakan bumbu dan rempah untuk cita rasa autentik Indonesia.</p>
                <a href="tips.php" class="btn btn-primary">Baca Selengkapnya</a>
            </div>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="container" style="padding: 3rem 1.5rem;">
        <div style="background: var(--primary-gradient); color: white; padding: 3rem; border-radius: 1.5rem; text-align: center; box-shadow: var(--shadow-xl);">
            <h2 style="color: white; font-size: 2.5rem; margin-bottom: 1rem;">Bergabunglah dengan Komunitas Kami!</h2>
            <p style="font-size: 1.25rem; margin-bottom: 2rem; color: rgba(255,255,255,0.9);">Dapatkan resep terbaru, tips memasak, dan berbagi pengalaman kuliner dengan ribuan pecinta masakan Indonesia</p>
            <div style="display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                <a href="forum.php" class="btn" style="background: white; color: var(--primary-color);">
                    <i class="fas fa-comments"></i> Gabung Forum
                </a>
                <a href="kontak.php" class="btn btn-outline" style="border-color: white; color: white;">
                    <i class="fas fa-envelope"></i> Hubungi Kami
                </a>
            </div>
        </div>
    </section>
</main>

<?php
include 'footer.php';
?>




