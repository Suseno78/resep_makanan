<?php
include 'header.php';
include 'koneksi.php';

$success_message = '';
$error_message = '';

// Handle new post submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_post'])) {
    $title = $_POST['title'] ?? '';
    $content = $_POST['content'] ?? '';
    $author = $_POST['author'] ?? '';
    $category = $_POST['category'] ?? 'Diskusi Umum';
    
    if (!empty($title) && !empty($content) && !empty($author)) {
        $sql = "INSERT INTO forum_posts (title, content, author, category) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssss", $title, $content, $author, $category);
        
        if ($stmt->execute()) {
            $success_message = "Postingan berhasil dibuat!";
        } else {
            $error_message = "Gagal membuat postingan.";
        }
        $stmt->close();
    } else {
        $error_message = "Mohon lengkapi semua field.";
    }
}

// Handle reply submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_reply'])) {
    $post_id = $_POST['post_id'] ?? 0;
    $reply_content = $_POST['reply_content'] ?? '';
    $reply_author = $_POST['reply_author'] ?? '';
    
    if (!empty($reply_content) && !empty($reply_author) && $post_id > 0) {
        $sql = "INSERT INTO forum_replies (post_id, content, author) VALUES (?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("iss", $post_id, $reply_content, $reply_author);
        
        if ($stmt->execute()) {
            $success_message = "Balasan berhasil ditambahkan!";
        } else {
            $error_message = "Gagal menambahkan balasan.";
        }
        $stmt->close();
    }
}

// Fetch forum posts with reply count
$sql = "SELECT p.*, 
        (SELECT COUNT(*) FROM forum_replies WHERE post_id = p.id) as reply_count 
        FROM forum_posts p 
        ORDER BY p.created_at DESC";
$posts_result = $conn->query($sql);
?>

<main>
    <!-- Hero Section -->
    <section class="hero" style="min-height: 300px;">
        <div class="hero-content">
            <h2><i class="fas fa-comments"></i> Forum Diskusi</h2>
            <p>Berbagi tips, trik, dan pengalaman memasak dengan komunitas</p>
        </div>
    </section>

    <!-- Content Section -->
    <section class="container" style="padding: 3rem 1.5rem;">
        <?php if ($success_message): ?>
            <div style="background: var(--success-gradient); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem; text-align: center;">
                <i class="fas fa-check-circle"></i> <?php echo $success_message; ?>
            </div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div style="background: var(--danger-color); color: white; padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem;">
                <i class="fas fa-exclamation-circle"></i> <?php echo $error_message; ?>
            </div>
        <?php endif; ?>

        <!-- New Post Form -->
        <div class="card scroll-reveal" style="margin-bottom: 2rem;">
            <h3 style="margin-bottom: 1.5rem;">
                <i class="fas fa-plus-circle"></i> Buat Topik Baru
            </h3>

            <form method="POST">
                <input type="hidden" name="submit_post" value="1">
                
                <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 1rem; margin-bottom: 1rem;">
                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                            Nama Anda <span style="color: var(--danger-color);">*</span>
                        </label>
                        <input type="text" name="author" required 
                               placeholder="Masukkan nama Anda"
                               style="width: 100%;">
                    </div>

                    <div>
                        <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">Kategori</label>
                        <select name="category" style="width: 100%;">
                            <option value="Diskusi Umum">Diskusi Umum</option>
                            <option value="Tips Memasak">Tips Memasak</option>
                            <option value="Resep">Resep</option>
                            <option value="Tanya Jawab">Tanya Jawab</option>
                            <option value="Review">Review</option>
                        </select>
                    </div>
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                        Judul Topik <span style="color: var(--danger-color);">*</span>
                    </label>
                    <input type="text" name="title" required 
                           placeholder="Contoh: Tips membuat rendang yang empuk"
                           style="width: 100%;">
                </div>

                <div style="margin-bottom: 1rem;">
                    <label style="display: block; margin-bottom: 0.5rem; font-weight: 600;">
                        Isi Diskusi <span style="color: var(--danger-color);">*</span>
                    </label>
                    <textarea name="content" required rows="5"
                              placeholder="Tuliskan pertanyaan atau topik diskusi Anda..."
                              style="width: 100%;"></textarea>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-paper-plane"></i> Posting
                </button>
            </form>
        </div>

        <!-- Forum Posts List -->
        <h3 style="margin-bottom: 1.5rem;">
            <i class="fas fa-list"></i> Topik Diskusi
        </h3>

        <?php if ($posts_result && $posts_result->num_rows > 0): ?>
            <div style="display: flex; flex-direction: column; gap: 1rem;">
                <?php while($post = $posts_result->fetch_assoc()): ?>
                    <div class="card scroll-reveal">
                        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 1rem;">
                            <div style="flex: 1;">
                                <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                                    <div style="width: 45px; height: 45px; border-radius: 50%; background: var(--secondary-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                                        <?php echo strtoupper(substr($post['author'], 0, 1)); ?>
                                    </div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($post['author']); ?></strong>
                                        <br>
                                        <small style="color: var(--text-muted);">
                                            <i class="fas fa-clock"></i> 
                                            <?php echo date('d M Y, H:i', strtotime($post['created_at'])); ?>
                                        </small>
                                    </div>
                                </div>

                                <h4 style="margin-bottom: 0.5rem; color: var(--primary-color);">
                                    <?php echo htmlspecialchars($post['title']); ?>
                                </h4>

                                <p style="color: var(--text-secondary); line-height: 1.7; margin-bottom: 1rem;">
                                    <?php echo nl2br(htmlspecialchars(substr($post['content'], 0, 200))); ?>
                                    <?php if (strlen($post['content']) > 200): ?>
                                        <span style="color: var(--primary-color); cursor: pointer;" onclick="toggleContent(<?php echo $post['id']; ?>)">
                                            ... Baca selengkapnya
                                        </span>
                                        <span id="full-content-<?php echo $post['id']; ?>" style="display: none;">
                                            <?php echo nl2br(htmlspecialchars(substr($post['content'], 200))); ?>
                                        </span>
                                    <?php endif; ?>
                                </p>

                                <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
                                    <span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;">
                                        <i class="fas fa-tag"></i> <?php echo htmlspecialchars($post['category']); ?>
                                    </span>
                                    <span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;">
                                        <i class="fas fa-comments"></i> <?php echo $post['reply_count']; ?> Balasan
                                    </span>
                                    <span style="background: var(--bg-secondary); padding: 0.25rem 0.75rem; border-radius: 2rem; font-size: 0.875rem;">
                                        <i class="fas fa-eye"></i> <?php echo $post['views']; ?> Views
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Replies Section -->
                        <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color);">
                            <button onclick="toggleReplies(<?php echo $post['id']; ?>)" class="btn btn-outline" style="margin-bottom: 1rem;">
                                <i class="fas fa-reply"></i> Lihat/Balas (<?php echo $post['reply_count']; ?>)
                            </button>

                            <div id="replies-<?php echo $post['id']; ?>" style="display: none;">
                                <?php
                                // Fetch replies for this post
                                $replies_sql = "SELECT * FROM forum_replies WHERE post_id = ? ORDER BY created_at ASC";
                                $stmt = $conn->prepare($replies_sql);
                                $stmt->bind_param("i", $post['id']);
                                $stmt->execute();
                                $replies_result = $stmt->get_result();
                                
                                if ($replies_result && $replies_result->num_rows > 0):
                                    while($reply = $replies_result->fetch_assoc()):
                                ?>
                                    <div style="background: var(--bg-secondary); padding: 1rem; border-radius: var(--radius-md); margin-bottom: 1rem; border-left: 3px solid var(--accent-color);">
                                        <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.5rem;">
                                            <div style="width: 35px; height: 35px; border-radius: 50%; background: var(--accent-gradient); display: flex; align-items: center; justify-content: center; color: white; font-weight: bold; font-size: 0.875rem;">
                                                <?php echo strtoupper(substr($reply['author'], 0, 1)); ?>
                                            </div>
                                            <div>
                                                <strong style="font-size: 0.9rem;"><?php echo htmlspecialchars($reply['author']); ?></strong>
                                                <br>
                                                <small style="color: var(--text-muted); font-size: 0.8rem;">
                                                    <?php echo date('d M Y, H:i', strtotime($reply['created_at'])); ?>
                                                </small>
                                            </div>
                                        </div>
                                        <p style="margin: 0; line-height: 1.6; font-size: 0.95rem;">
                                            <?php echo nl2br(htmlspecialchars($reply['content'])); ?>
                                        </p>
                                    </div>
                                <?php
                                    endwhile;
                                endif;
                                $stmt->close();
                                ?>

                                <!-- Reply Form -->
                                <form method="POST" style="margin-top: 1rem;">
                                    <input type="hidden" name="submit_reply" value="1">
                                    <input type="hidden" name="post_id" value="<?php echo $post['id']; ?>">
                                    
                                    <div style="margin-bottom: 1rem;">
                                        <input type="text" name="reply_author" required 
                                               placeholder="Nama Anda"
                                               style="width: 100%;">
                                    </div>

                                    <div style="margin-bottom: 1rem;">
                                        <textarea name="reply_content" required rows="3"
                                                  placeholder="Tulis balasan Anda..."
                                                  style="width: 100%;"></textarea>
                                    </div>

                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-reply"></i> Kirim Balasan
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; padding: 3rem; background: var(--bg-secondary); border-radius: var(--radius-lg);">
                <i class="fas fa-comments" style="font-size: 5rem; color: var(--text-muted); margin-bottom: 1rem;"></i>
                <h4>Belum Ada Topik Diskusi</h4>
                <p style="color: var(--text-muted);">Jadilah yang pertama memulai diskusi!</p>
            </div>
        <?php endif; ?>
    </section>
</main>

<script>
function toggleReplies(postId) {
    const repliesDiv = document.getElementById('replies-' + postId);
    repliesDiv.style.display = repliesDiv.style.display === 'none' ? 'block' : 'none';
}

function toggleContent(postId) {
    const fullContent = document.getElementById('full-content-' + postId);
    fullContent.style.display = fullContent.style.display === 'none' ? 'inline' : 'none';
}
</script>

<?php include 'footer.php'; ?>