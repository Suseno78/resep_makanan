<?php
include 'header.php';
include 'koneksi.php';

$success_message = '';
$error_message = '';

// Handle review submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_review'])) {
    $recipe_id = $_POST['recipe_id'] ?? null;
    $user_name = $_POST['user_name'] ?? '';
    $rating = $_POST['rating'] ?? 0;
    $comment = $_POST['comment'] ?? '';
    
    if (!empty($user_name) && !empty($comment) && $rating > 0) {
        $sql = "INSERT INTO reviews (recipe_id, user_name, rating, comment) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("isis", $recipe_id, $user_name, $rating, $comment);
        
        if ($stmt->execute()) {
            $success_message = "Ulasan berhasil dikirim! Terima kasih atas feedback Anda.";
        } else {
            $error_message = "Gagal mengirim ulasan. Silakan coba lagi.";
        }
        $stmt->close();
    } else {
        $error_message = "Mohon lengkapi semua field.";
    }
}

// Fetch all reviews with recipe info
$sql = "SELECT r.*, rec.name as recipe_name, rec.slug as recipe_slug 
        FROM reviews r 
        LEFT JOIN recipes rec ON r.recipe_id = rec.id 
        ORDER BY r.created_at DESC";
$reviews_result = $conn->query($sql);

// Fetch recipes for dropdown
$recipes_sql = "SELECT id, name FROM recipes ORDER BY name";
$recipes_result = $conn->query($recipes_sql);
?>

<main>
    <!-- Hero Section -->
    <section class="hero" style="min-height: 300px;">
        <div class="hero-content">
            <h2><i class="fas fa-star"></i> Ulasan & Review</h2>
            <p>Bagikan pengalaman Anda mencoba resep kami</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="container" style="padding: 3rem 1.5rem;">
        <?php if ($success_message): ?>
            <div style="background: var(--success-gradient); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem; text-align: center;">
                <i class="fas fa-check-circle" style="font-size: 2rem; margin-bottom: 0.5rem;"></i>
                <p><?php echo $success_message; ?></p>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div style="background: var(--danger-color); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(350px, 1fr)); gap: 2rem;">
            <!-- Review Form -->
            <div class="card scroll-reveal">
                <h3 style="margin-bottom: 1.5rem; text-align: center;">
                    <i class="fas fa-pen"></i> Tulis Ulasan
                </h3>

                <form method="POST">
                    <input type="hidden" name="submit_review" value="1">
                    
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Nama Anda <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="user_name" required 
                               placeholder="Masukkan nama Anda"
                               style="width: 100%;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Resep (Opsional)
                        </label>
                        <select name="recipe_id" style="width: 100%;">
                            <option value="">Pilih resep...</option>
                            <?php
                            if ($recipes_result && $recipes_result->num_rows > 0) {
                                while($recipe = $recipes_result->fetch_assoc()) {
                                    echo '<option value="' . $recipe['id'] . '">' . htmlspecialchars($recipe['name']) . '</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Rating <span style="color: var(--danger-color);">*</span>
                        </label>
                        <div style="display: flex; gap: 0.5rem; font-size: 2rem;">
                            <?php for($i = 1; $i <= 5; $i++): ?>
                                <label style="cursor: pointer;">
                                    <input type="radio" name="rating" value="<?php echo $i; ?>" required style="display: none;">
                                    <i class="far fa-star rating-star" data-rating="<?php echo $i; ?>" style="color: var(--warning-color); transition: all 0.2s;"></i>
                                </label>
                            <?php endfor; ?>
                        </div>
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Ulasan <span style="color: var(--danger-color);">*</span>
                        </label>
                        <textarea name="comment" required rows="5"
                                  placeholder="Bagikan pengalaman Anda..."
                                  style="width: 100%;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">
                        <i class="fas fa-paper-plane"></i> Kirim Ulasan
                    </button>
                </form>
            </div>

            <!-- Reviews List -->
            <div style="grid-column: span 1;">
                <h3 style="margin-bottom: 1.5rem;">
                    <i class="fas fa-comments"></i> Ulasan Terbaru
                </h3>

                <?php if ($reviews_result && $reviews_result->num_rows > 0): ?>
                    <div style="display: flex; flex-direction: column; gap: 1rem;">
                        <?php while($review = $reviews_result->fetch_assoc()): ?>
                            <div class="card scroll-reveal" style="padding: 1.5rem;">
                                <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                                    <div style="display: flex; align-items: center; gap: 1rem;">
                                        <div style="width: 50px; height: 50px; border-radius: 50%; background: var(--primary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 1.25rem;">
                                            <?php echo strtoupper(substr($review['user_name'], 0, 1)); ?>
                                        </div>
                                        <div>
                                            <strong style="display: block;"><?php echo htmlspecialchars($review['user_name']); ?></strong>
                                            <?php if (!empty($review['recipe_name'])): ?>
                                                <small style="color: var(--text-muted);">
                                                    <i class="fas fa-book-open"></i> 
                                                    <a href="resep.php?recipe=<?php echo urlencode($review['recipe_slug']); ?>" style="color: var(--primary-color);">
                                                        <?php echo htmlspecialchars($review['recipe_name']); ?>
                                                    </a>
                                                </small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div style="color: var(--warning-color); font-size: 1.25rem;">
                                        <?php for($i = 1; $i <= 5; $i++): ?>
                                            <i class="<?php echo $i <= $review['rating'] ? 'fas' : 'far'; ?> fa-star"></i>
                                        <?php endfor; ?>
                                    </div>
                                </div>
                                
                                <p style="line-height: 1.7; margin-bottom: 0.5rem;">
                                    <?php echo htmlspecialchars($review['comment']); ?>
                                </p>
                                
                                <small style="color: var(--text-muted);">
                                    <i class="fas fa-clock"></i> 
                                    <?php echo date('d M Y, H:i', strtotime($review['created_at'])); ?>
                                </small>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div style="text-align: center; padding: 3rem; background: var(--bg-secondary); border-radius: var(--radius-lg);">
                        <i class="fas fa-comments" style="font-size: 4rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                        <h4>Belum Ada Ulasan</h4>
                        <p style="color: var(--text-muted);">Jadilah yang pertama memberikan ulasan!</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<script>
// Rating star interaction
document.querySelectorAll('.rating-star').forEach(star => {
    star.addEventListener('click', function() {
        const rating = this.dataset.rating;
        const radio = this.previousElementSibling;
        radio.checked = true;
        
        // Update visual
        document.querySelectorAll('.rating-star').forEach((s, index) => {
            if (index < rating) {
                s.classList.remove('far');
                s.classList.add('fas');
            } else {
                s.classList.remove('fas');
                s.classList.add('far');
            }
        });
    });
    
    // Hover effect
    star.addEventListener('mouseenter', function() {
        const rating = this.dataset.rating;
        document.querySelectorAll('.rating-star').forEach((s, index) => {
            if (index < rating) {
                s.style.transform = 'scale(1.2)';
            }
        });
    });
    
    star.addEventListener('mouseleave', function() {
        document.querySelectorAll('.rating-star').forEach(s => {
            s.style.transform = 'scale(1)';
        });
    });
});
</script>

<?php include 'footer.php'; ?>