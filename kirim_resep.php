<?php
include 'header.php';
include 'koneksi.php';

// Pastikan direktori uploads ada
$upload_dir = 'uploads/';
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0777, true);
}

$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $judul_resep = $_POST['judul_resep'];
    $deskripsi_resep = $_POST['deskripsi_resep'];
    $bahan = $_POST['bahan'];
    $langkah = $_POST['langkah'];
    $kategori = $_POST['kategori'] ?? 'Masakan Utama';
    $waktu_persiapan = $_POST['waktu_persiapan'] ?? 30;
    $waktu_memasak = $_POST['waktu_memasak'] ?? 30;
    $porsi = $_POST['porsi'] ?? 4;
    $tingkat_kesulitan = $_POST['tingkat_kesulitan'] ?? 'Sedang';

    // Proses upload foto
    $foto_resep = 'img/default-recipe.jpg';
    if(isset($_FILES['foto_resep']) && $_FILES['foto_resep']['error'] == 0) {
        $allowed_types = ['image/jpeg', 'image/png', 'image/gif'];
        $max_file_size = 5 * 1024 * 1024; // 5MB

        if (in_array($_FILES['foto_resep']['type'], $allowed_types) && 
            $_FILES['foto_resep']['size'] <= $max_file_size) {
            
            $file_extension = pathinfo($_FILES['foto_resep']['name'], PATHINFO_EXTENSION);
            $foto_resep = $upload_dir . uniqid() . '.' . $file_extension;

            if (!move_uploaded_file($_FILES['foto_resep']['tmp_name'], $foto_resep)) {
                $error_message = "Gagal mengunggah foto.";
            }
        } else {
            $error_message = "Tipe file atau ukuran tidak sesuai. Maksimal 5MB.";
        }
    }

    // Simpan ke database
    if (empty($error_message)) {
        $slug = strtolower(str_replace(' ', '-', $judul_resep));
        $slug = preg_replace('/[^a-z0-9-]/', '', $slug);
        
        $sql = "INSERT INTO recipes (name, slug, description, ingredients, steps, category, image_url, prep_time, cook_time, servings, difficulty) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssssiiis", $judul_resep, $slug, $deskripsi_resep, $bahan, $langkah, $kategori, $foto_resep, $waktu_persiapan, $waktu_memasak, $porsi, $tingkat_kesulitan);
        
        if ($stmt->execute()) {
            $success_message = "Resep berhasil dikirim! Terima kasih atas kontribusi Anda.";
        } else {
            $error_message = "Gagal menyimpan resep: " . $conn->error;
        }
        $stmt->close();
    }
}
?>

<main>
    <!-- Hero Section -->
    <section class="hero" style="min-height: 300px;">
        <div class="hero-content">
            <h2><i class="fas fa-plus-circle"></i> Kirim Resep Anda</h2>
            <p>Bagikan resep masakan favorit Anda dengan komunitas kami</p>
        </div>
    </section>

    <!-- Form Section -->
    <section class="container" style="padding: 3rem 1.5rem;">
        <?php if ($success_message): ?>
            <div style="background: var(--success-gradient); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem; text-align: center; box-shadow: var(--shadow-lg);">
                <i class="fas fa-check-circle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="color: white; margin-bottom: 0.5rem;">Berhasil!</h3>
                <p style="margin-bottom: 1rem;"><?php echo $success_message; ?></p>
                <a href="index.php" class="btn" style="background: white; color: var(--success-color);">
                    <i class="fas fa-home"></i> Kembali ke Beranda
                </a>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div style="background: var(--danger-color); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div class="card" style="max-width: 800px; margin: 0 auto;">
            <form method="POST" enctype="multipart/form-data" id="recipe-form">
                <h3 style="margin-bottom: 2rem; text-align: center;">
                    <i class="fas fa-utensils"></i> Form Kirim Resep
                </h3>

                <!-- Informasi Pengirim -->
                <div style="margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: var(--primary-color);">
                        <i class="fas fa-user"></i> Informasi Pengirim
                    </h4>
                    
                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Nama Lengkap <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="nama" required 
                               placeholder="Masukkan nama lengkap Anda"
                               style="width: 100%;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Email <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="email" name="email" required 
                               placeholder="email@example.com"
                               style="width: 100%;">
                    </div>
                </div>

                <!-- Informasi Resep -->
                <div style="margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: var(--primary-color);">
                        <i class="fas fa-book-open"></i> Informasi Resep
                    </h4>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Judul Resep <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="judul_resep" required 
                               placeholder="Contoh: Rendang Daging Spesial"
                               style="width: 100%;">
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Deskripsi Singkat <span style="color: var(--danger-color);">*</span>
                        </label>
                        <textarea name="deskripsi_resep" required rows="3"
                                  placeholder="Jelaskan secara singkat tentang resep ini..."
                                  style="width: 100%;"></textarea>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Kategori</label>
                            <select name="kategori" style="width: 100%;">
                                <option value="Masakan Utama">Masakan Utama</option>
                                <option value="Appetizer">Appetizer</option>
                                <option value="Dessert">Dessert</option>
                                <option value="Minuman">Minuman</option>
                                <option value="Salad">Salad</option>
                            </select>
                        </div>

                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Tingkat Kesulitan</label>
                            <select name="tingkat_kesulitan" style="width: 100%;">
                                <option value="Mudah">Mudah</option>
                                <option value="Sedang" selected>Sedang</option>
                                <option value="Sulit">Sulit</option>
                            </select>
                        </div>
                    </div>

                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-bottom: 1rem;">
                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                                <i class="fas fa-clock"></i> Persiapan (menit)
                            </label>
                            <input type="number" name="waktu_persiapan" value="30" min="1" max="999" style="width: 100%;">
                        </div>

                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                                <i class="fas fa-fire"></i> Memasak (menit)
                            </label>
                            <input type="number" name="waktu_memasak" value="30" min="1" max="999" style="width: 100%;">
                        </div>

                        <div>
                            <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                                <i class="fas fa-users"></i> Porsi
                            </label>
                            <input type="number" name="porsi" value="4" min="1" max="99" style="width: 100%;">
                        </div>
                    </div>

                    <div style="margin-bottom: 1rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            <i class="fas fa-image"></i> Foto Resep (Opsional)
                        </label>
                        <input type="file" name="foto_resep" accept="image/*" 
                               style="width: 100%; padding: 0.75rem; border: 2px dashed var(--border-color); border-radius: var(--radius-md); cursor: pointer;">
                        <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                            Format: JPG, PNG, GIF. Maksimal 5MB
                        </small>
                    </div>
                </div>

                <!-- Bahan-bahan -->
                <div style="margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: var(--primary-color);">
                        <i class="fas fa-list"></i> Bahan-bahan <span style="color: var(--danger-color);">*</span>
                    </h4>
                    <textarea name="bahan" required rows="8"
                              placeholder="Tuliskan bahan-bahan, satu bahan per baris.&#10;Contoh:&#10;500g daging sapi&#10;2 batang serai&#10;5 lembar daun jeruk"
                              style="width: 100%;"></textarea>
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                        Tuliskan setiap bahan dalam baris terpisah
                    </small>
                </div>

                <!-- Langkah-langkah -->
                <div style="margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: var(--primary-color);">
                        <i class="fas fa-tasks"></i> Langkah-langkah <span style="color: var(--danger-color);">*</span>
                    </h4>
                    <textarea name="langkah" required rows="10"
                              placeholder="Tuliskan langkah-langkah memasak, satu langkah per baris.&#10;Contoh:&#10;1. Haluskan semua bumbu rempah&#10;2. Panaskan minyak, tumis bumbu halus hingga harum&#10;3. Masukkan daging, aduk hingga berubah warna"
                              style="width: 100%;"></textarea>
                    <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">
                        Tuliskan setiap langkah dalam baris terpisah, dimulai dengan nomor
                    </small>
                </div>

                <!-- Submit Button -->
                <div style="text-align: center; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="min-width: 200px; font-size: 1.1rem;">
                        <i class="fas fa-paper-plane"></i> Kirim Resep
                    </button>
                    <a href="index.php" class="btn btn-outline" style="min-width: 200px; font-size: 1.1rem; margin-left: 1rem;">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?> 