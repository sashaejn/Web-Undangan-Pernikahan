<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WeddingInvite - Platform Undangan Pernikahan Digital</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <script defer src="assets/js/script.js"></script>
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="#" class="logo">WeddingInvite</a>
                <ul class="nav-links">
                    <li><a href="#home">Beranda</a></li>
                    <li><a href="#services">Layanan</a></li>
                    <li><a href="#how-it-works">Cara Kerja</a></li>
                    <li><a href="#pricing">Paket & Harga</a></li>
                    <li><a href="#testimonials">Testimoni</a></li>
                    <li><a href="#faq">FAQ</a></li>
                    <?php if(isset($_SESSION['loggedin'])): ?>
                        
                        <li><a href="process/logout.php" class="btn btn-outline">Logout</a></li>
                    <?php else: ?>
                        <li><a href="login.html" class="btn btn-outline">Login</a></li>
                    <?php endif; ?>
                    <li><a href="<?php echo isset($_SESSION['loggedin']) ? 'pemesanan.php' : 'login.html'; ?>" class="btn">Pesan Sekarang</a></li>
                </ul>

                <div class="mobile-menu">☰</div>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero">
        <div class="container">
            <h1>Undangan Pernikahan Digital yang Elegan dan Praktis</h1>
            <p>Buat momen spesial Anda lebih berkesan dengan undangan pernikahan digital yang dapat disesuaikan dengan tema pernikahan Anda. Mudah, cepat, dan ramah lingkungan.</p>
            <a href="<?php echo isset($_SESSION['loggedin']) ? 'pemesanan.php' : 'login.html'; ?>" class="btn">Pesan Sekarang</a>
            <a href="#how-it-works" class="btn btn-outline">Pelajari Lebih Lanjut</a>
        </div>
    </section>

    <!-- Layanan Section -->
    <section id="services" class="services">
        <div class="container">
            <h2>Layanan Kami</h2>
            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">💌</div>
                    <h3>Desain Elegan</h3>
                    <p>Pilih dari berbagai template undangan yang dirancang khusus untuk mencerminkan kepribadian dan tema pernikahan Anda.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">📱</div>
                    <h3>Responsif</h3>
                    <p>Undangan yang dapat diakses dengan sempurna di semua perangkat, baik desktop, tablet, maupun smartphone.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🔔</div>
                    <h3>Notifikasi Otomatis</h3>
                    <p>Kirim pengingat acara secara otomatis kepada tamu undangan melalui WhatsApp, email, atau SMS.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">📊</div>
                    <h3>RSVP Digital</h3>
                    <p>Keluar dengan mudah konfirmasi kehadiran tamu dan kelola daftar tamu secara real-time.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">📍</div>
                    <h3>Integrasi Peta</h3>
                    <p>Sertakan peta lokasi acara yang dapat diakses langsung dari undangan digital Anda.</p>
                </div>
                <div class="service-card">
                    <div class="service-icon">🎵</div>
                    <h3>Musik & Galeri</h3>
                    <p>Tambahkan musik latar dan galeri foto prewedding untuk membuat undangan lebih personal.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Cara Kerja Section -->
    <section id="how-it-works" class="how-it-works">
        <div class="container">
            <h2>Cara Kerja</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Pilih Paket</h3>
                    <p>Pilih paket undangan digital yang sesuai dengan kebutuhan dan budget Anda.</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Isi Data</h3>
                    <p>Isi formulir dengan data mempelai, tanggal acara, lokasi, dan informasi lainnya.</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Pembayaran</h3>
                    <p>Lakukan pembayaran sesuai dengan paket yang dipilih.</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Akses Undangan</h3>
                    <p>Setelah pembayaran dikonfirmasi, undangan Anda akan aktif dan dapat diakses.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Paket & Harga Section -->
    <section id="pricing" class="pricing">
        <div class="container">
            <h2>Paket & Harga</h2>
            <div class="pricing-grid">
                <div class="pricing-card">
                    <h3>Basic</h3>
                    <div class="price">Rp 150.000<span>/undangan</span></div>
                    <ul class="features">
                        <li>Template standar</li>
                        <li>Domain khusus</li>
                        <li>Form RSVP</li>
                        <li>Integrasi peta</li>
                        <li>Masa aktif 3 bulan</li>
                    </ul>
                    <a href="<?php echo isset($_SESSION['loggedin']) ? 'pemesanan.html' : 'login.html'; ?>" class="btn">Pilih Paket</a>
                </div>
                <div class="pricing-card featured">
                    <h3>Premium</h3>
                    <div class="price">Rp 300.000<span>/undangan</span></div>
                    <ul class="features">
                        <li>Template premium</li>
                        <li>Domain khusus</li>
                        <li>Form RSVP</li>
                        <li>Integrasi peta</li>
                        <li>Musik latar</li>
                        <li>Galeri foto</li>
                        <li>Countdown timer</li>
                        <li>Masa aktif 6 bulan</li>
                    </ul>
                    <a href="<?php echo isset($_SESSION['loggedin']) ? 'pemesanan.html' : 'login.html'; ?>" class="btn">Pilih Paket</a>
                </div>
                <div class="pricing-card">
                    <h3>Exclusive</h3>
                    <div class="price">Rp 500.000<span>/undangan</span></div>
                    <ul class="features">
                        <li>Template eksklusif</li>
                        <li>Domain khusus</li>
                        <li>Form RSVP</li>
                        <li>Integrasi peta</li>
                        <li>Musik latar</li>
                        <li>Galeri foto</li>
                        <li>Countdown timer</li>
                        <li>Ucapan tamu</li>
                        <li>Notifikasi WhatsApp</li>
                        <li>Masa aktif 1 tahun</li>
                    </ul>
                    <a href="<?php echo isset($_SESSION['loggedin']) ? 'pemesanan.html' : 'login.html'; ?>" class="btn">Pilih Paket</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimoni Section -->
    <section id="testimonials" class="testimonials">
        <div class="container">
            <h2>Apa Kata Pelanggan Kami</h2>
            <div class="testimonial-grid">
                <div class="testimonial-card">
                    <p class="testimonial-text">"Undangan digital dari WeddingInvite sangat memudahkan kami. Tamu-tamu juga memberikan feedback yang positif karena desainnya yang elegan dan mudah diakses."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">RD</div>
                        <div>
                            <h4>Rina & Dito</h4>
                            <p>Jakarta, 2023</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"Proses pembuatannya cepat dan hasilnya memuaskan. Tim support juga sangat responsif membantu kami menyesuaikan beberapa elemen desain."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">AS</div>
                        <div>
                            <h4>Anisa & Surya</h4>
                            <p>Bandung, 2023</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p class="testimonial-text">"Kami memilih paket premium dan sangat puas dengan hasilnya. Tamu-tamu terkesan dengan undangan digital yang kami kirimkan."</p>
                    <div class="testimonial-author">
                        <div class="author-avatar">MF</div>
                        <div>
                            <h4>Maya & Fajar</h4>
                            <p>Surabaya, 2024</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="faq">
        <div class="container">
            <h2>Pertanyaan Umum</h2>
            <div class="faq-container">
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Berapa lama proses pembuatan undangan digital?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Setelah Anda menyelesaikan pembayaran dan mengisi data yang diperlukan, undangan digital Anda akan aktif dalam waktu 1-2 hari kerja.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Apakah undangan bisa dikustomisasi sesuai keinginan?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Ya, kami menyediakan berbagai template yang dapat disesuaikan dengan warna, font, dan elemen desain lainnya. Untuk kustomisasi lebih lanjut, Anda dapat menghubungi tim support kami.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Bagaimana cara mengirim undangan kepada tamu?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Anda akan mendapatkan link unik untuk undangan Anda. Link ini dapat dibagikan melalui WhatsApp, email, media sosial, atau pesan teks kepada tamu undangan.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Apakah ada batasan jumlah tamu yang bisa diundang?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Tidak ada batasan jumlah tamu yang bisa diundang. Semua paket kami mendukung jumlah tamu yang tidak terbatas.</p>
                    </div>
                </div>
                <div class="faq-item">
                    <div class="faq-question">
                        <span>Bagaimana jika saya ingin memperpanjang masa aktif undangan?</span>
                        <span>+</span>
                    </div>
                    <div class="faq-answer">
                        <p>Anda dapat memperpanjang masa aktif undangan dengan biaya tambahan. Silakan hubungi tim support kami untuk informasi lebih lanjut.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>WeddingInvite</h3>
                    <p>Platform undangan pernikahan digital terdepan yang membantu pasangan membuat momen spesial mereka lebih berkesan.</p>
                </div>
                <div class="footer-column">
                    <h3>Tautan Cepat</h3>
                    <ul class="footer-links">
                        <li><a href="#home">Beranda</a></li>
                        <li><a href="#services">Layanan</a></li>
                        <li><a href="#how-it-works">Cara Kerja</a></li>
                        <li><a href="#pricing">Paket & Harga</a></li>
                        <li><a href="#testimonials">Testimoni</a></li>
                        <li><a href="#faq">FAQ</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Kontak Kami</h3>
                    <ul class="footer-links">
                        <li>Email: info@weddinginvite.com</li>
                        <li>Telepon: (021) 1234-5678</li>
                        <li>WhatsApp: +62 812-3456-7890</li>
                        <li>Alamat: Jl. No. 123, Surakarta</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 WeddingInvite. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>