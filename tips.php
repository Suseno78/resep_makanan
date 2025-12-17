<!-- File: tips.php -->
<?php
include 'header.php';
include 'koneksi.php';

// Fetch tips from database
$sql = "SELECT * FROM tips ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<main>
    <section class="hero" style="min-height: 300px;">
        <div class="hero-content">
            <h2><i class="fas fa-lightbulb"></i> Tips Memasak</h2>
            <p>Kumpulan tips dan trik memasak untuk hasil masakan yang sempurna</p>
        </div>
    </section>

    <section class="container" style="padding: 3rem 1.5rem;">
        <div class="tips-grid">
            <?php
            if ($result && $result->num_rows > 0) {
                $icons = ['fa-list-check', 'fa-leaf', 'fa-clock', 'fa-utensils', 'fa-broom', 'fa-fire-burner', 'fa-pepper-hot', 'fa-book-open', 'fa-lightbulb', 'fa-heart', 'fa-star', 'fa-thumbs-up'];
                $colors = ['--primary-color', '--secondary-color', '--accent-color', '--success-color'];
                $index = 0;
                
                while($row = $result->fetch_assoc()) {
                    $icon = !empty($row['icon']) ? $row['icon'] : $icons[$index % count($icons)];
                    $color = $colors[$index % count($colors)];
                    
                    echo '<div class="card scroll-reveal">';
                    echo '<div style="font-size: 3.5rem; color: var(' . $color . '); margin-bottom: 1.5rem; text-align: center;">';
                    echo '<i class="fas ' . htmlspecialchars($icon) . '"></i>';
                    echo '</div>';
                    echo '<h3 style="text-align: center; margin-bottom: 1rem;">' . htmlspecialchars($row['title']) . '</h3>';
                    echo '<p style="text-align: center; line-height: 1.8;">' . htmlspecialchars($row['content']) . '</p>';
                    if (!empty($row['category'])) {
                        echo '<div style="margin-top: 1rem; text-align: center;">';
                        echo '<span style="background: var(--bg-secondary); padding: 0.5rem 1rem; border-radius: 2rem; font-size: 0.875rem; display: inline-block;"><i class="fas fa-tag"></i> ' . htmlspecialchars($row['category']) . '</span>';
                        echo '</div>';
                    }
                    echo '</div>';
                    $index++;
                }
            } else {
                // Fallback static content
                $tips = [
                    ['title' => 'Persiapkan Semua Bahan', 'content' => 'Sebelum mulai memasak, siapkan semua bahan agar proses memasak lebih lancar.', 'icon' => 'fa-list-check', 'color' => '--primary-color'],
                    ['title' => 'Siapkan Peralatan Sebelum Memasak', 'content' => 'Pastikan semua peralatan yang diperlukan sudah siap sebelum mulai memasak untuk menghindari kebingungan saat proses memasak.', 'icon' => 'fa-utensils', 'color' => '--secondary-color'],
                    ['title' => 'Gunakan Bahan Segar', 'content' => 'Selalu gunakan bahan-bahan segar untuk mendapatkan rasa terbaik dalam masakan Anda.', 'icon' => 'fa-leaf', 'color' => '--success-color'],
                    ['title' => 'Perhatikan Waktu Memasak', 'content' => 'Setiap bahan memiliki waktu memasak yang berbeda. Pastikan untuk memperhatikan waktu agar tidak overcooked.', 'icon' => 'fa-clock', 'color' => '--accent-color'],
                    ['title' => 'Perhatikan Suhu Memasak', 'content' => 'Memasak pada suhu yang tepat sangat penting untuk mendapatkan hasil yang baik.', 'icon' => 'fa-fire-burner', 'color' => '--primary-color'],
                    ['title' => 'Rasa adalah Kunci', 'content' => 'Selalu cicipi masakan Anda saat memasak untuk menyesuaikan rasa sesuai selera.', 'icon' => 'fa-pepper-hot', 'color' => '--secondary-color'],
                    ['title' => 'Gunakan Bumbu dengan Cermat', 'content' => 'Bumbu dapat mengubah rasa masakan, jadi gunakan bumbu yang sesuai dengan jenis masakan.', 'icon' => 'fa-mortar-pestle', 'color' => '--accent-color'],
                    ['title' => 'Gunakan Alat yang Tepat', 'content' => 'Pilih alat masak yang sesuai untuk setiap jenis masakan agar hasilnya maksimal.', 'icon' => 'fa-kitchen-set', 'color' => '--success-color'],
                    ['title' => 'Jangan Takut Bereksperimen', 'content' => 'Cobalah kombinasi bahan yang berbeda untuk menemukan rasa baru yang unik.', 'icon' => 'fa-flask', 'color' => '--primary-color'],
                    ['title' => 'Jaga Kebersihan Dapur', 'content' => 'Selalu jaga kebersihan dapur saat memasak untuk mencegah kontaminasi makanan.', 'icon' => 'fa-broom', 'color' => '--secondary-color'],
                    ['title' => 'Gunakan Garam dengan Bijak', 'content' => 'Garam dapat meningkatkan rasa, tetapi gunakan dengan bijak agar tidak membuat masakan terlalu asin.', 'icon' => 'fa-salt-shaker', 'color' => '--accent-color'],
                    ['title' => 'Jangan Lupa Menyimpan Resep', 'content' => 'Catat resep yang berhasil agar Anda bisa mengulangnya di lain waktu.', 'icon' => 'fa-book-bookmark', 'color' => '--success-color']
                ];
                
                foreach ($tips as $tip) {
                    echo '<div class="card scroll-reveal">';
                    echo '<div style="font-size: 3.5rem; color: var(' . $tip['color'] . '); margin-bottom: 1.5rem; text-align: center;">';
                    echo '<i class="fas ' . $tip['icon'] . '"></i>';
                    echo '</div>';
                    echo '<h3 style="text-align: center; margin-bottom: 1rem;">' . $tip['title'] . '</h3>';
                    echo '<p style="text-align: center; line-height: 1.8;">' . $tip['content'] . '</p>';
                    echo '</div>';
                }
            }
            ?>
        </div>
    </section>

    <!-- Call to Action -->
    <section class="container" style="padding: 2rem 1.5rem;">
        <div style="background: var(--secondary-gradient); color: white; padding: 2.5rem; border-radius: 1.5rem; text-align: center; box-shadow: var(--shadow-xl);">
            <h3 style="color: white; font-size: 2rem; margin-bottom: 1rem;">Punya Tips Memasak?</h3>
            <p style="font-size: 1.1rem; margin-bottom: 1.5rem; color: rgba(255,255,255,0.9);">Bagikan tips memasak Anda dengan komunitas kami!</p>
            <a href="kontak.php" class="btn" style="background: white; color: var(--secondary-color);">
                <i class="fas fa-paper-plane"></i> Kirim Tips Anda
            </a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>