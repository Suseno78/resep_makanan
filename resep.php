<?php
include 'header.php';
include 'koneksi.php';

// Ambil parameter 'recipe' dari URL
$recipe_slug = isset($_GET['recipe']) ? $_GET['recipe'] : null;

// Jika ada slug, ambil dari database
$recipe_data = null;
if ($recipe_slug) {
    $sql = "SELECT * FROM recipes WHERE slug = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $recipe_slug);
    $stmt->execute();
    $result = $stmt->get_result();
    $recipe_data = $result->fetch_assoc();
    $stmt->close();
}
?>

<main>
    <?php if ($recipe_data): ?>
        <!-- Single Recipe View -->
        <section class="hero" style="min-height: 400px; background: linear-gradient(135deg, rgba(17, 153, 142, 0.9), rgba(56, 239, 125, 0.9)), url('<?php echo htmlspecialchars($recipe_data['image_url'] ?? 'img/bg.jpeg'); ?>') center/cover;">
            <div class="hero-content">
                <h2><?php echo htmlspecialchars($recipe_data['name'] ?? 'Resep'); ?></h2>
                <p><?php echo htmlspecialchars($recipe_data['description'] ?? ''); ?></p>
                <div style="margin-top: 1.5rem; display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap;">
                    <span style="background: rgba(255,255,255,0.3); padding: 0.5rem 1rem; border-radius: 2rem; backdrop-filter: blur(10px);">
                        <i class="fas fa-clock"></i> <?php echo (($recipe_data['prep_time'] ?? 0) + ($recipe_data['cook_time'] ?? 0)); ?> menit
                    </span>
                    <span style="background: rgba(255,255,255,0.3); padding: 0.5rem 1rem; border-radius: 2rem; backdrop-filter: blur(10px);">
                        <i class="fas fa-users"></i> <?php echo ($recipe_data['servings'] ?? 0); ?> porsi
                    </span>
                    <span style="background: rgba(255,255,255,0.3); padding: 0.5rem 1rem; border-radius: 2rem; backdrop-filter: blur(10px);">
                        <i class="fas fa-signal"></i> <?php echo htmlspecialchars($recipe_data['difficulty'] ?? 'Sedang'); ?>
                    </span>
                </div>
            </div>
        </section>

        <section class="container" style="padding: 3rem 1.5rem;">
            <div style="max-width: 900px; margin: 0 auto;">
                <!-- Bahan-bahan -->
                <div class="card scroll-reveal" style="margin-bottom: 2rem;">
                    <h3 style="color: var(--primary-color); margin-bottom: 1.5rem;">
                        <i class="fas fa-list"></i> Bahan-bahan
                    </h3>
                    <ul style="list-style: none; padding: 0;">
                        <?php
                        $ingredients = explode("\n", $recipe_data['ingredients'] ?? '');
                        foreach ($ingredients as $ingredient) {
                            if (trim($ingredient)) {
                                echo '<li style="padding: 0.75rem; margin-bottom: 0.5rem; background: var(--bg-secondary); border-radius: var(--radius-md); border-left: 4px solid var(--primary-color);">';
                                echo '<i class="fas fa-check" style="color: var(--primary-color); margin-right: 0.5rem;"></i>';
                                echo htmlspecialchars(trim($ingredient));
                                echo '</li>';
                            }
                        }
                        ?>
                    </ul>
                </div>

                <!-- Langkah-langkah -->
                <div class="card scroll-reveal" style="margin-bottom: 2rem;">
                    <h3 style="color: var(--primary-color); margin-bottom: 1.5rem;">
                        <i class="fas fa-tasks"></i> Langkah-langkah Memasak
                    </h3>
                    <ol style="padding-left: 1.5rem;">
                        <?php
                        $steps = explode("\n", $recipe_data['steps'] ?? '');
                        foreach ($steps as $index => $step) {
                            if (trim($step)) {
                                echo '<li style="padding: 1rem 0; margin-bottom: 1rem; border-bottom: 1px solid var(--border-color); line-height: 1.8;">';
                                echo htmlspecialchars(trim($step));
                                echo '</li>';
                            }
                        }
                        ?>
                    </ol>
                </div>

                <!-- Action Buttons -->
                <div style="text-align: center; margin-top: 2rem;">
                    <a href="index.php" class="btn btn-primary" style="margin-right: 1rem;">
                        <i class="fas fa-home"></i> Kembali ke Beranda
                    </a>
                    <a href="resep.php" class="btn btn-outline">
                        <i class="fas fa-book-open"></i> Lihat Resep Lainnya
                    </a>
                </div>
            </div>
        </section>

    <?php else: ?>
        <!-- Recipe List View -->
        <section class="hero" style="min-height: 300px;">
            <div class="hero-content">
                <h2><i class="fas fa-book-open"></i> Resep Masakan</h2>
                <p>Jelajahi koleksi resep masakan Indonesia terlengkap</p>
            </div>
        </section>

        <section class="container" style="padding: 3rem 1.5rem;">
            <?php
            // Fetch all recipes
            $sql = "SELECT * FROM recipes ORDER BY created_at DESC";
            $result = $conn->query($sql);
            
            if ($result && $result->num_rows > 0):
            ?>
                <div class="resep-grid">
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="card scroll-reveal">
                            <?php if (!empty($row['image_url'])): ?>
                                <div style="position: relative; overflow: hidden; border-radius: 0.75rem; margin-bottom: 1rem;">
                                    <img src="<?php echo htmlspecialchars($row['image_url']); ?>" 
                                         alt="<?php echo htmlspecialchars($row['name']); ?>" 
                                         style="width: 100%; height: 200px; object-fit: cover;">
                                    <div style="position: absolute; top: 10px; right: 10px; background: var(--primary-gradient); color: white; padding: 0.5rem 1rem; border-radius: 2rem; font-size: 0.875rem; font-weight: 600;">
                                        <i class="fas fa-clock"></i> <?php echo ($row['prep_time'] + $row['cook_time']); ?> min
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <h3><?php echo htmlspecialchars($row['name']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($row['description'], 0, 100)); ?>...</p>
                            
                            <div style="display: flex; gap: 0.5rem; margin-bottom: 1rem; flex-wrap: wrap;">
                                <span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;">
                                    <i class="fas fa-users"></i> <?php echo $row['servings']; ?> porsi
                                </span>
                                <span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;">
                                    <i class="fas fa-signal"></i> <?php echo $row['difficulty']; ?>
                                </span>
                                <?php if (!empty($row['category'])): ?>
                                    <span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;">
                                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($row['category']); ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            
                            <a href="resep.php?recipe=<?php echo urlencode($row['slug']); ?>" 
                               class="btn btn-primary" style="width: 100%;">
                                <i class="fas fa-arrow-right"></i> Lihat Resep
                            </a>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div style="text-align: center; padding: 3rem;">
                    <i class="fas fa-book-open" style="font-size: 5rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                    <h3>Belum Ada Resep</h3>
                    <p style="color: var(--text-muted); margin-bottom: 2rem;">Jadilah yang pertama berbagi resep!</p>
                    <a href="kirim_resep.php" class="btn btn-primary">
                        <i class="fas fa-plus-circle"></i> Kirim Resep Pertama
                    </a>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>
</main>

<?php include 'footer.php'; ?>