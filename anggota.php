
<?php
session_start();

if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

if (($_SESSION['role'] ?? '') !== 'anggota') {
    http_response_code(403);
    exit("Akses ditolak. Halaman khusus anggota.");
}

$nama = htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8');
require_once "koneksi.php";


$query_buku = mysqli_query(
    $db,
    "SELECT judul, penulis, penerbit, tahun, stok
     FROM buku
     ORDER BY judul ASC"
);

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard Anggota | PustakaSiswa</title>
<style>
*{box-sizing:border-box}
body{margin:0;font-family:Arial,sans-serif;background:#f1f5f9;color:#1e293b}
header{background:#173b70;color:white;padding:22px 6%;
display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap}
header h2{margin:0}
header p{margin:6px 0 0;color:#dbeafe}
.logout{background:#ef4444;color:white;text-decoration:none;padding:10px 16px;border-radius:8px}
.container{max-width:1100px;margin:35px auto;padding:0 20px}
.hero{padding:28px;border-radius:16px;background:linear-gradient(120deg,#1d4ed8,#60a5fa);color:white}
.hero h1{margin-top:0}
.section{background:white;padding:24px;border-radius:14px;margin-top:25px;
box-shadow:0 4px 15px #0f172a0b;overflow-x:auto}
table{width:100%;border-collapse:collapse;margin-top:15px}
th,td{text-align:left;padding:13px;border-bottom:1px solid #e2e8f0}
th{background:#eff6ff;color:#1e40af}
.available{color:#15803d;font-weight:bold}
.empty{color:#64748b}
footer{text-align:center;padding:30px;color:#64748b}
</style>
</head>
<body>
<header>
    <div>
        <h2>📚 PustakaSiswa</h2>
        <p>Area Anggota Perpustakaan</p>
    </div>
    <a class="logout" href="log_out.php">Logout</a>
</header>

<main class="container">
    <section class="hero">
        <h1>Halo, <?= $nama ?>!</h1>
        <p>Temukan buku yang menarik dan perluas pengetahuanmu.</p>
    </section>

    <section class="section">
        <h2>📖 Katalog Buku</h2>
        <p>Daftar koleksi buku yang tersedia di perpustakaan.</p>

        <table>
            <thead>
                <tr>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
            <?php if (mysqli_num_rows($query_buku) > 0): ?>
                <?php while ($buku = mysqli_fetch_assoc($query_buku)): ?>
                <tr>
                    <td><?= htmlspecialchars($buku['judul']) ?></td>
                    <td><?= htmlspecialchars($buku['penulis']) ?></td>
                    <td><?= htmlspecialchars($buku['penerbit'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($buku['tahun'] ?? '-') ?></td>
                    <td class="<?= $buku['stok'] > 0 ? 'available' : '' ?>">
                        <?= (int)$buku['stok'] > 0
                            ? 'Tersedia (' . (int)$buku['stok'] . ')'
                            : 'Stok habis' ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" class="empty">
                        Belum ada data buku. Silakan cek kembali nanti.
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </section>
</main>
<footer>PustakaSiswa &copy; 2026 — Selamat Membaca!</footer>
</body>
</html>
