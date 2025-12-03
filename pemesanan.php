<?php
session_start();
if (!isset($_SESSION['loggedin'])) {
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemesanan - WeddingInvite</title>
    <link rel="stylesheet" href="assets/css/pemesanan.css">
    <script defer src="assets/js/pemesanan.js"></script>

</head>

<body>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">WeddingInvite</a>
                <ul class="nav-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="index.php#services">Layanan</a></li>
                    <li><a href="index.php#pricing">Paket</a></li>
                    <li><a href="index.php#testimonials">Testimoni</a></li>
                    <li><a href="index.php#faq">FAQ</a></li>
                    <li><a href="#" class="btn">Pesan Sekarang</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Order Section -->
    <section class="order-section">
        <div class="container">
            <div class="order-title">
                <h1>Pesan Undangan Pernikahan Digital</h1>
                <p>Isi formulir di bawah ini untuk memesan undangan pernikahan digital Anda. Pastikan semua data diisi
                    dengan benar.</p>
            </div>

            <div class="order-container">
                <div class="order-form-container">
                    <form id="orderForm">
                        <!-- Step 1: Data Diri -->
                        <div class="form-step">
                            <div class="step-header">
                                <div class="step-number">1</div>
                                <h3 class="step-title">Data Diri</h3>
                            </div>

                            <div class="form-group">
                                <label for="username">Nama *</label>
                                <input type="text" id="username" name="username" required>

                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email *</label>
                                    <input type="email" id="email" name="email" required>
                                    <div class="form-note">Email akan digunakan untuk mengirim informasi pemesanan</div>
                                </div>
                                <!-- <div class="form-group">
                                    <label for="password">Password *</label>
                                    <input type="password" id="password" name="password" required>
                                </div> -->
                            </div>
                        </div>

                        <!-- Step 2: Pilih Paket -->
                        <div class="form-step">
                            <div class="step-header">
                                <div class="step-number">2</div>
                                <h3 class="step-title">Pilih Paket</h3>
                            </div>

                            <div class="package-options">
                                <div class="package-option" data-package="basic">
                                    <div class="package-name">Basic</div>
                                    <div class="package-price">Rp 150.000</div>
                                    <ul class="package-features">
                                        <li>Template standar</li>
                                        <li>Domain khusus</li>
                                        <li>Form RSVP</li>
                                        <li>Integrasi peta</li>
                                        <li>Masa aktif 3 bulan</li>
                                    </ul>
                                    <div class="form-note">Pilihan ekonomis dengan fitur penting</div>
                                </div>

                                <div class="package-option selected" data-package="premium">
                                    <div class="package-name">Premium</div>
                                    <div class="package-price">Rp 300.000</div>
                                    <ul class="package-features">
                                        <li>Template premium</li>
                                        <li>Domain khusus</li>
                                        <li>Form RSVP</li>
                                        <li>Integrasi peta</li>
                                        <li>Musik latar</li>
                                        <li>Galeri foto</li>
                                        <li>Countdown timer</li>
                                        <li>Masa aktif 6 bulan</li>
                                    </ul>
                                    <div class="form-note">Pilihan terpopuler dengan fitur lengkap</div>
                                </div>

                                <div class="package-option" data-package="exclusive">
                                    <div class="package-name">Exclusive</div>
                                    <div class="package-price">Rp 500.000</div>
                                    <ul class="package-features">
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
                                    <div class="form-note">Pengalaman undangan digital terbaik</div>
                                </div>
                            </div>

                            <input type="hidden" id="package" name="package" value="premium">
                        </div>

                        <!-- Step 3: Data Mempelai -->
                        <div class="form-step">
                            <div class="step-header">
                                <div class="step-number">3</div>
                                <h3 class="step-title">Data Mempelai</h3>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama_pria">Nama Mempelai Pria *</label>
                                    <input type="text" id="nama_pria" name="nama_pria" required>
                                </div>
                                <div class="form-group">
                                    <label for="panggilan_pria">Nama Panggilan Mempelai Pria</label>
                                    <input type="text" id="panggilan_pria" name="panggilan_pria">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama_wanita">Nama Mempelai Wanita *</label>
                                    <input type="text" id="nama_wanita" name="nama_wanita" required>
                                </div>
                                <div class="form-group">
                                    <label for="panggilan_wanita">Nama Panggilan Mempelai Wanita</label>
                                    <input type="text" id="panggilan_wanita" name="panggilan_wanita">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="foto_pria">Foto Mempelai Pria</label>
                                <input type="file" id="foto_pria" name="foto_pria">
                                <div class="form-note">Unggah foto mempelai pria (format JPG/PNG, maks. 5MB)</div>
                            </div>

                            <div class="form-group">
                                <label for="foto_wanita">Foto Mempelai Wanita</label>
                                <input type="file" id="foto_wanita" name="foto_wanita">
                                <div class="form-note">Unggah foto mempelai wanita (format JPG/PNG, maks. 5MB)</div>
                            </div>
                        </div>

                        <!-- Step 4: Data Orang Tua -->
                        <div class="form-step">
                            <div class="step-header">
                                <div class="step-number">4</div>
                                <h3 class="step-title">Data Orang Tua</h3>
                            </div>

                            <h4>Orang Tua Mempelai Pria</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama_ayah_pria">Nama Ayah</label>
                                    <input type="text" id="nama_ayah_pria" name="nama_ayah_pria">
                                </div>
                                <div class="form-group">
                                    <label for="gelar_ayah_pria">Gelar Ayah</label>
                                    <input type="text" id="gelar_ayah_pria" name="gelar_ayah_pria"
                                        placeholder="Contoh: Bapak">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama_ibu_pria">Nama Ibu</label>
                                    <input type="text" id="nama_ibu_pria" name="nama_ibu_pria">
                                </div>
                                <div class="form-group">
                                    <label for="gelar_ibu_pria">Gelar Ibu</label>
                                    <input type="text" id="gelar_ibu_pria" name="gelar_ibu_pria"
                                        placeholder="Contoh: Ibu">
                                </div>
                            </div>

                            <h4 style="margin-top: 30px;">Orang Tua Mempelai Wanita</h4>
                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama_ayah_wanita">Nama Ayah</label>
                                    <input type="text" id="nama_ayah_wanita" name="nama_ayah_wanita">
                                </div>
                                <div class="form-group">
                                    <label for="gelar_ayah_wanita">Gelar Ayah</label>
                                    <input type="text" id="gelar_ayah_wanita" name="gelar_ayah_wanita"
                                        placeholder="Contoh: Bapak">
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama_ibu_wanita">Nama Ibu</label>
                                    <input type="text" id="nama_ibu_wanita" name="nama_ibu_wanita">
                                </div>
                                <div class="form-group">
                                    <label for="gelar_ibu_wanita">Gelar Ibu</label>
                                    <input type="text" id="gelar_ibu_wanita" name="gelar_ibu_wanita"
                                        placeholder="Contoh: Ibu">
                                </div>
                            </div>
                        </div>

                        <!-- Step 5: Data Acara -->
                        <div class="form-step">
                            <div class="step-header">
                                <div class="step-number">5</div>
                                <h3 class="step-title">Data Acara</h3>
                            </div>

                            <div class="form-group">
                                <label for="tanggal_akad">Tanggal Akad Nikah *</label>
                                <input type="date" id="tanggal_akad" name="tanggal_akad" required>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="tanggal_resepsi">Tanggal Resepsi</label>
                                    <input type="date" id="tanggal_resepsi" name="tanggal_resepsi">
                                </div>
                                <div class="form-group">
                                    <label for="waktu_resepsi">Waktu Resepsi</label>
                                    <input type="time" id="waktu_resepsi" name="waktu_resepsi">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="lokasi_resepsi">Lokasi Resepsi</label>
                                <input type="text" id="lokasi_resepsi" name="lokasi_resepsi"
                                    placeholder="Nama dan alamat lengkap venue">
                            </div>

                            <div class="form-group">
                                <label for="lokasi_akad">Lokasi Akad Nikah</label>
                                <input type="text" id="lokasi_akad" name="lokasi_akad"
                                    placeholder="Nama dan alamat lengkap venue">
                            </div>
                        </div>

                        <!-- Step 6: Pembayaran -->
                        <div class="form-step">
                            <div class="step-header">
                                <div class="step-number">6</div>
                                <h3 class="step-title">Metode Pembayaran</h3>
                            </div>

                            <div class="payment-options">
                                <div class="payment-option selected" data-payment="transfer">
                                    <div class="payment-icon">🏦</div>
                                    <div>Transfer Bank</div>
                                </div>
                                <div class="payment-option" data-payment="qris">
                                    <div class="payment-icon">📱</div>
                                    <div>QRIS</div>
                                </div>
                                <div class="payment-option" data-payment="gopay">
                                    <div class="payment-icon">💚</div>
                                    <div>GoPay</div>
                                </div>
                                <div class="payment-option" data-payment="ovo">
                                    <div class="payment-icon">💜</div>
                                    <div>OVO</div>
                                </div>
                            </div>

                            <input type="hidden" id="payment_method" name="payment_method" value="transfer">

                            <div class="form-group" style="margin-top: 30px;">
                                <label for="referring">Kode Referral (jika ada)</label>
                                <input type="text" id="referring" name="referring" placeholder="Masukkan kode referral">
                            </div>

                            <div class="form-group">
                                <label for="domain_link">Domain Kustom</label>
                                <input type="text" id="domain_link" name="domain_link"
                                    placeholder="contoh: nama-pasangan" required>
                                <div class="form-note">Domain Anda akan menjadi: https://nama-pasangan.weddinginvite.com
                                </div>
                            </div>

                            <div class="form-actions">
                                <button type="button" class="btn btn-outline" id="prevBtn">Kembali</button>
                                <button type="submit" class="btn" id="submitBtn">Pesan Sekarang</button>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="order-summary">
                    <h3>Ringkasan Pesanan</h3>

                    <div class="summary-item">
                        <span>Paket:</span>
                        <span id="summary-package">Premium</span>
                    </div>

                    <div class="summary-item">
                        <span>Domain:</span>
                        <span id="summary-domain">-</span>
                    </div>

                    <div class="summary-item">
                        <span>Tanggal Akad:</span>
                        <span id="summary-date">-</span>
                    </div>

                    <div class="summary-item">
                        <span>Metode Pembayaran:</span>
                        <span id="summary-payment">Transfer Bank</span>
                    </div>

                    <div class="summary-total">
                        <span>Total:</span>
                        <span id="summary-total">Rp 300.000</span>
                    </div>

                    <div style="margin-top: 20px; padding: 15px; background-color: var(--accent); border-radius: 5px;">
                        <p style="font-size: 0.9rem; margin-bottom: 0;">Setelah pembayaran dikonfirmasi, undangan Anda
                            akan aktif dalam 1-2 hari kerja.</p>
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
                    <p>Platform undangan pernikahan digital terdepan yang membantu pasangan membuat momen spesial mereka
                        lebih berkesan.</p>
                </div>
                <div class="footer-column">
                    <h3>Tautan Cepat</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="index.php#services">Layanan</a></li>
                        <li><a href="index.php#pricing">Paket & Harga</a></li>
                        <li><a href="index.php#testimonials">Testimoni</a></li>
                        <li><a href="index.php#faq">FAQ</a></li>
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