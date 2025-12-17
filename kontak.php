<?php
include 'header.php';
include 'koneksi.php';

$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'] ?? '';
    $email = $_POST['email'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $message = $_POST['message'] ?? '';
    
    if (!empty($nama) && !empty($email) && !empty($message)) {
        $sql = "INSERT INTO contact_messages (name, email, subject, message) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $nama, $email, $subject, $message);
        
        if ($stmt->execute()) {
            $success_message = "Pesan Anda berhasil dikirim! Kami akan segera menghubungi Anda.";
        } else {
            $error_message = "Gagal mengirim pesan. Silakan coba lagi.";
        }
        $stmt->close();
    } else {
        $error_message = "Mohon lengkapi semua field yang wajib diisi.";
    }
}
?>

<main>
    <!-- Hero Section -->
    <section class="hero" style="min-height: 300px;">
        <div class="hero-content">
            <h2><i class="fas fa-envelope"></i> Hubungi Kami</h2>
            <p>Kami senang mendengar dari Anda! Kirimkan pesan, saran, atau pertanyaan Anda</p>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="container" style="padding: 3rem 1.5rem;">
        <?php if ($success_message): ?>
            <div style="background: var(--success-gradient); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem; text-align: center; box-shadow: var(--shadow-lg);">
                <i class="fas fa-check-circle" style="font-size: 3rem; margin-bottom: 1rem;"></i>
                <h3 style="color: white; margin-bottom: 0.5rem;">Terima Kasih!</h3>
                <p><?php echo $success_message; ?></p>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div style="background: var(--danger-color); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
            <!-- Contact Info -->
            <div class="card scroll-reveal">
                <div style="text-align: center; margin-bottom: 2rem;">
                    <div style="width: 80px; height: 80px; margin: 0 auto 1rem; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 2.5rem;">
                        <i class="fas fa-utensils"></i>
                    </div>
                    <h3>Kuliner Nusantara</h3>
                    <p style="color: var(--text-muted);">Platform Berbagi Resep Masakan Indonesia</p>
                </div>

                <div style="margin-bottom: 2rem;">
                    <h4 style="margin-bottom: 1rem; color: var(--primary-color);">
                        <i class="fas fa-info-circle"></i> Informasi Kontak
                    </h4>
                    
                    <div style="margin-bottom: 1rem; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md);">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                            <i class="fas fa-map-marker-alt" style="color: var(--primary-color); font-size: 1.25rem;"></i>
                            <div>
                                <strong>Alamat</strong>
                                <p style="margin: 0; color: var(--text-secondary);">Jl. Kink Nosesu No. 123, Tuban, Indonesia</p>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom: 1rem; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md);">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                            <i class="fas fa-phone" style="color: var(--primary-color); font-size: 1.25rem;"></i>
                            <div>
                                <strong>Telepon</strong>
                                <p style="margin: 0; color: var(--text-secondary);">(021) 123-4567</p>
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom: 1rem; padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md);">
                        <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.75rem;">
                            <i class="fas fa-envelope" style="color: var(--primary-color); font-size: 1.25rem;"></i>
                            <div>
                                <strong>Email</strong>
                                <p style="margin: 0; color: var(--text-secondary);">info@kuliner-nusantara.com</p>
                            </div>
                        </div>
                    </div>

                    <div style="padding: 1rem; background: var(--bg-secondary); border-radius: var(--radius-md);">
                        <div style="display: flex; align-items: center; gap: 1rem;">
                            <i class="fas fa-clock" style="color: var(--primary-color); font-size: 1.25rem;"></i>
                            <div>
                                <strong>Jam Operasional</strong>
                                <p style="margin: 0; color: var(--text-secondary);">Senin - Jumat: 09:00 - 17:00</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="text-align: center;">
                    <h4 style="margin-bottom: 1rem;">Ikuti Kami</h4>
                    <div style="display: flex; justify-content: center; gap: 1rem;">
                        <a href="#" style="width: 45px; height: 45px; background: var(--primary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem;">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" style="width: 45px; height: 45px; background: var(--secondary-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem;">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" style="width: 45px; height: 45px; background: var(--accent-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem;">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" style="width: 45px; height: 45px; background: var(--success-gradient); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.25rem;">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="card scroll-reveal">
                <h3 style="margin-bottom: 2rem; text-align: center;">
                    <i class="fas fa-paper-plane"></i> Kirim Pesan
                </h3>

                <form method="POST">
                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Nama Lengkap <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="nama" required 
                               placeholder="Masukkan nama lengkap Anda"
                               style="width: 100%;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Email <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="email" name="email" required 
                               placeholder="email@example.com"
                               style="width: 100%;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Subjek
                        </label>
                        <input type="text" name="subject" 
                               placeholder="Subjek pesan Anda"
                               style="width: 100%;">
                    </div>

                    <div style="margin-bottom: 1.5rem;">
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Pesan <span style="color: var(--danger-color);">*</span>
                        </label>
                        <textarea name="message" required rows="6"
                                  placeholder="Tuliskan pesan, saran, atau pertanyaan Anda di sini..."
                                  style="width: 100%;"></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 1.1rem;">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="container" style="padding: 2rem 1.5rem;">
        <div style="background: var(--primary-gradient); color: white; padding: 2.5rem; border-radius: 1.5rem; text-align: center; box-shadow: var(--shadow-xl);">
            <h3 style="color: white; font-size: 2rem; margin-bottom: 1rem;">Punya Resep Favorit?</h3>
            <p style="font-size: 1.1rem; margin-bottom: 1.5rem; color: rgba(255,255,255,0.9);">Bagikan resep masakan favorit Anda dengan komunitas kami!</p>
            <a href="kirim_resep.php" class="btn" style="background: white; color: var(--primary-color); font-size: 1.1rem;">
                <i class="fas fa-plus-circle"></i> Kirim Resep Sekarang
            </a>
        </div>
    </section>
</main>

<?php include 'footer.php'; ?>