<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Mahasiswa TI UIR - Yogi Mirza Mustaqim</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <!-- FontAwesome untuk Ikon Minimalis -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <!-- Navigation Bar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="#hero" class="nav-logo">Yogi<span>.</span></a>
            <ul class="nav-links">
                <li><a href="#hero">Home</a></li>
                <li><a href="#about">Tentang</a></li>
                <li><a href="#education">Pendidikan</a></li>
                <li><a href="#todo-app">Tasks</a></li>
                <li><a href="#contact" class="btn-nav-contact">Kontak</a></li>
            </ul>
            <div class="navbar-utilities">
                <button id="theme-toggle" class="btn-theme-toggle" aria-label="Toggle Theme">
                    <i class="fa-regular fa-sun" id="theme-icon"></i>
                </button>
                <button id="mobile-menu-btn" class="btn-mobile-menu" aria-label="Open Menu">
                    <i class="fa-solid fa-bars" id="menu-icon"></i>
                </button>
            </div>
        </div>
        <div id="mobile-menu" class="mobile-menu hidden">
            <a href="#hero" class="mobile-nav-link">Home</a>
            <a href="#about" class="mobile-nav-link">Tentang</a>
            <a href="#education" class="mobile-nav-link">Pendidikan</a>
            <a href="#todo-app" class="mobile-nav-link">Tasks</a>
            <a href="#contact" class="mobile-nav-link text-indigo">Kontak</a>
        </div>
    </nav>

    <!-- Main Content Container -->
    <main class="container">
        
        <!-- Hero Section -->
        <section id="hero" class="hero-section">
            <div class="hero-content">
                <span class="hero-tag">Informatics Student @ UIR</span>
                <h1 class="hero-title">Halo, Saya <span>Yogi Mirza Mustaqim.</span></h1>
                <p class="hero-bio">Seorang mahasiswa Teknik Informatika yang tertarik pada pengembangan front-end web yang minimalis, intuitif, dan fungsional.</p>
                <div class="hero-actions">
                    <a href="#contact" class="btn-primary">Hubungi Saya</a>
                    <a href="#todo-app" class="btn-secondary">Eksplor Task App</a>
                </div>
            </div>
            <div class="profile-frame">
                <img src="WhatsApp Image 2026-06-12 at 08.26.14.jpeg" alt="Yogi Mirza" class="profile-img" onerror="handleImageError(this)">
            </div>
        </section>

        <!-- About Section -->
        <section id="about" class="about-section">
            <div class="section-header">
                <h2>Tentang Saya</h2>
                <span class="section-subtitle">Short biography</span>
            </div>
            <div class="about-content">
                <p>Saya adalah mahasiswa angkatan 2024 di program studi <strong style="color: var(--text-primary);">Teknik Informatika, Universitas Islam Riau</strong>. Fokus utama saya saat ini adalah mengeksplorasi teknologi pengembangan situs web modern di bagian antarmuka pengguna.</p>
                <p>Saya menyukai desain yang bersih, fungsionalitas yang ringkas, serta struktur kode yang mudah dipelihara.</p>
            </div>
        </section>

        <!-- Education Section -->
        <section id="education" class="edu-section">
            <div class="section-header">
                <h2>Riwayat Pendidikan</h2>
                <span class="section-subtitle">Academic history</span>
            </div>
            <div class="edu-container">
                <table class="edu-table">
                    <thead>
                        <tr>
                            <th>Tahun</th>
                            <th>Institusi</th>
                            <th>Jurusan / Bidang</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="edu-year">2024 - Sekarang</td>
                            <td class="edu-inst">Universitas Islam Riau</td>
                            <td>Teknik Informatika</td>
                        </tr>
                        <tr>
                            <td class="edu-year">2021 - 2024</td>
                            <td class="edu-inst">SMA Negeri 1 Bangko</td>
                            <td>Ilmu Pengetahuan Alam (IPA)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Todo Section -->
        <section id="todo-app" class="todo-section">
            <div class="section-header">
                <h2>My Task</h2>
                <span class="section-subtitle">Interaktivitas penyimpanan lokal</span>
            </div>
            <div class="todo-wrapper">
                <div class="todo-header-container">
                    <h3>My Task</h3>
                </div>
                <form action="proses_todo.php" method="POST" class="todo-input-group">
                    <input type="text" name="task_text" id="todo-input" placeholder="Tuliskan tugas baru..." required>
                    <button type="submit" name="add_task">Tambah</button>
                </form>
                <div class="todo-list-container">
                    <ul id="todo-list">
                        <?php
                        include 'koneksi.php';
                        $todos_query = mysqli_query($conn, "SELECT * FROM todos ORDER BY id DESC");
                        while ($todo = mysqli_fetch_assoc($todos_query)) {
                            $completedClass = $todo['completed'] ? 'completed' : 'normal';
                            ?>
                            <li class="todo-item <?php echo $completedClass; ?>">
                                <div class="todo-item-left" onclick="window.location.href='proses_todo.php?toggle=<?php echo $todo['id']; ?>&status=<?php echo $todo['completed']; ?>'">
                                    <button type="button" class="todo-checkbox-btn">
                                        <i class="<?php echo $todo['completed'] ? 'fa-solid fa-circle-check' : 'fa-regular fa-circle'; ?>"></i>
                                    </button>
                                    <span class="todo-text"><?php echo htmlspecialchars($todo['task_text']); ?></span>
                                </div>
                                <a href="proses_todo.php?delete=<?php echo $todo['id']; ?>" class="todo-delete-btn" style="text-decoration: none;" title="Hapus">
                                    <i class="fa-solid fa-xmark"></i>
                                </a>
                            </li>
                            <?php
                        }
                        ?>
                    </ul>
                </div>
            </div>
        </section>

        <!-- Contact Section -->
        <section id="contact" class="contact-section">
            <div class="section-header">
                <h2>Hubungi Saya</h2>
                <span class="section-subtitle">Get in touch</span>
            </div>
            <div class="contact-wrapper">
                <form action="proses_kontak.php" method="POST" class="contact-form">
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" name="nama" id="name" placeholder="Masukkan nama" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" name="email" id="email" placeholder="contoh@email.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Pesan</label>
                        <textarea name="pesan" id="message" rows="3" placeholder="Tulis pesan Anda..." required></textarea>
                    </div>
                    <button type="submit" name="kirim_pesan" class="btn-submit">
                        <i class="fa-regular fa-paper-plane"></i>
                        <span>Kirim Pesan</span>
                    </button>
                </form>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="footer-container">
            <div class="footer-left">
                <p>&copy; 2026 Teknik Informatika UIR. Hak Cipta Dilindungi.</p>
                <p style="font-size: 10px; color: var(--text-muted);">Disusun oleh Yogi Mirza Mustaqim.</p>
            </div>
            <div class="footer-right">
                <a href="#" aria-label="GitHub"><i class="fa-brands fa-github"></i></a>
                <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin"></i></a>
                <a href="#" aria-label="Email"><i class="fa-regular fa-envelope"></i></a>
            </div>
        </div>
    </footer>

    <script src="skript.js?v=<?php echo time(); ?>"></script>
</body>
</html>