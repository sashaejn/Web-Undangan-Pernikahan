<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header('Location: login.html');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - WeddingInvite</title>
    <style>
        :root {
            --primary: #E6A9C4;
            --secondary: #C7E8CA;
            --accent: #E9F5E9;
            --dark: #2F2F2F;
            --light: #FAFAFA;
            --white: #FFFFFF;
            --shadow: 0 4px 6px rgba(0, 0, 0, 0.08);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            color: var(--dark);
            background-color: var(--light);
            line-height: 1.6;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 15px;
        }

        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 0;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary);
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            list-style: none;
        }

        .nav-links li {
            margin-left: 30px;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--dark);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .admin-section {
            padding: 120px 0 80px;
        }

        .admin-title {
            text-align: center;
            margin-bottom: 50px;
            position: relative;
        }

        .admin-title h1 {
            font-size: 2.5rem;
            margin-bottom: 15px;
            color: var(--dark);
        }

        .admin-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 3px;
            background-color: var(--primary);
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
            background-color: var(--white);
            box-shadow: var(--shadow);
            border-radius: 10px;
            overflow: hidden;
        }

        .orders-table th,
        .orders-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .orders-table th {
            background-color: var(--primary);
            color: var(--white);
            font-weight: 600;
        }

        .orders-table tr:hover {
            background-color: var(--accent);
        }

        .status-pending {
            color: #ff9800;
            font-weight: 600;
        }

        .status-paid {
            color: #4caf50;
            font-weight: 600;
        }

        .btn {
            display: inline-block;
            padding: 8px 15px;
            background-color: var(--primary);
            color: var(--white);
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .btn:hover {
            background-color: var(--secondary);
            color: var(--dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: 0.8rem;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--primary);
            color: var(--primary);
        }

        .btn-outline:hover {
            background-color: var(--primary);
            color: var(--white);
        }

        .action-cell {
            display: flex;
            gap: 10px;
        }

        footer {
            background-color: var(--dark);
            color: var(--white);
            padding: 60px 0 30px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }

        .footer-column h3 {
            color: var(--white);
            margin-bottom: 25px;
            font-size: 1.3rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 15px;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: var(--primary);
        }

        .copyright {
            text-align: center;
            padding-top: 30px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: #ccc;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .orders-table {
                display: block;
                overflow-x: auto;
            }

            .action-cell {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
     <div style="position: absolute; top: 20px; right: 20px;">
        <span>Halo, <?php echo $_SESSION['username']; ?>!</span>
        <a href="process/logout.php" style="margin-left: 15px; color: #E6A9C4;">Logout</a>
    </div>
    <!-- Header -->
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="index.php" class="logo">WeddingInvite</a>
                <ul class="nav-links">
                    <li><a href="index.php">Beranda</a></li>
                    <li><a href="process/logout.php" >Logout</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Admin Section -->
    <section class="admin-section">
        <div class="container">
            <div class="admin-title">
                <h1>Admin Dashboard</h1>
                <p>Kelola pesanan undangan pernikahan digital</p>
            </div>

            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Order ID</th>
                        <th>Nama Pengguna</th>
                        <th>Domain</th>
                        <th>Status Pembayaran</th>
                        <th>Tanggal Pemesanan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>ORD-0001</td>
                        <td>jack.dawson</td>
                        <td>jackness</td>
                        <td class="status-pending">pending</td>
                        <td>15/10/2025 9:30:22</td>
                        <td class="action-cell">
                            <button class="btn btn-sm" onclick="updatePaymentStatus('ORD-0001', 'paid')">Set Paid</button>
                            <button class="btn btn-outline btn-sm" onclick="viewDetail('ORD-0001')">Detail</button>
                        </td>
                    </tr>
                    <tr>
                        <td>ORD-0002</td>
                        <td>rose.bukater</td>
                        <td>rosewedding</td>
                        <td class="status-paid">paid</td>
                        <td>16/10/2025 10:15:00</td>
                        <td class="action-cell">
                            <button class="btn btn-sm" onclick="updatePaymentStatus('ORD-0002', 'pending')">Set Pending</button>
                            <button class="btn btn-outline btn-sm" onclick="viewDetail('ORD-0002')">Detail</button>
                        </td>
                    </tr>
                    <!-- Data lainnya akan dimuat di sini -->
                </tbody>
            </table>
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
                        <li>Alamat: Jl. Contoh No. 123, Jakarta</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2024 WeddingInvite. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
// Load orders when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadOrders();
});

function loadOrders() {
    fetch('api/get_orders.php')  // ← PERBAIKI PATH
    .then(response => response.json())
    .then(orders => {
        const tableBody = document.querySelector('.orders-table tbody');
        tableBody.innerHTML = '';
        
        if (orders.length === 0) {
            tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Tidak ada data pesanan</td></tr>';
            return;
        }
        
        orders.forEach(order => {
            const row = document.createElement('tr');
            const statusClass = order.payment_status === 'paid' ? 'status-paid' : 'status-pending';
            
            row.innerHTML = `
                <td>${order.order_id}</td>
                <td>${order.username || 'N/A'}</td>
                <td>${order.domain_link}</td>
                <td class="${statusClass}">${order.payment_status}</td>
                <td>${formatDate(order.created_at)}</td>
                <td class="action-cell">
                    ${order.payment_status === 'pending' ? 
                        `<button class="btn btn-sm" onclick="updatePaymentStatus('${order.order_id}', 'paid')">Set Paid</button>` : 
                        `<button class="btn btn-sm" onclick="updatePaymentStatus('${order.order_id}', 'pending')">Set Pending</button>`
                    }
                    <button class="btn btn-outline btn-sm" onclick="viewOrderDetail('${order.order_id}')">Detail</button>
                </td>
            `;
            tableBody.appendChild(row);
        });
    })
    .catch(error => {
        console.error('Error:', error);
        const tableBody = document.querySelector('.orders-table tbody');
        tableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Error loading data</td></tr>';
    });
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('id-ID') + ' ' + date.toLocaleTimeString('id-ID');
}

function updatePaymentStatus(orderId, status) {
    if (confirm(`Apakah Anda yakin ingin mengubah status pembayaran pesanan ${orderId} menjadi ${status}?`)) {
        const formData = new FormData();
        formData.append('order_id', orderId);
        formData.append('status', status);
        
        fetch('api/update_payment_status.php', {  // ← PERBAIKI PATH
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);
            loadOrders(); // Reload data
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan.');
        });
    }
}

function viewOrderDetail(orderId) {
    alert(`Melihat detail untuk order: ${orderId}`);
}
</script>
</body>
</html>