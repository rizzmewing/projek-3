<?php
include 'koneksi.php';

$pesan = "";

// Proses form submit untuk tambah peminjaman
if (isset($_POST['id_anggota'], $_POST['id_buku'], $_POST['tanggal_pinjam'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];

    $query = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam) 
              VALUES ('$id_anggota', '$id_buku', '$tanggal_pinjam')";
    if ($koneksi->query($query)) {
        $pesan = "Data berhasil disimpan!";
    } else {
        $pesan = "Error: " . $koneksi->error;
    }
}

// Ambil data anggota & buku untuk dropdown
$anggota = $koneksi->query("SELECT * FROM anggota");
$buku = $koneksi->query("SELECT * FROM buku");

// Ambil daftar peminjaman
$sql = "SELECT p.id_peminjaman, a.nama AS nama_anggota, b.judul AS judul_buku, 
        p.tanggal_pinjam, p.tanggal_kembali, p.status
        FROM peminjaman p
        JOIN anggota a ON p.id_anggota = a.id_anggota
        JOIN buku b ON p.id_buku = b.id_buku
        ORDER BY p.id_peminjaman DESC";
$result = $koneksi->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Peminjaman Perpustakaan</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f9; padding:20px; }
        h2 { color:#333; }
        form { background:#fff; padding:20px; border-radius:8px; margin-bottom:30px; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        form select, form input { padding:10px; margin-right:10px; border-radius:5px; border:1px solid #ccc; font-size:14px; }
        form button { background:#28a745; color:#fff; border:none; padding:10px 20px; border-radius:5px; cursor:pointer; transition:0.3s; }
        form button:hover { background:#218838; }
        .pesan { margin-bottom:15px; font-weight:bold; color:green; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 6px rgba(0,0,0,0.1); }
        th, td { padding:12px 15px; text-align:left; }
        th { background:#007bff; color:#fff; text-transform:uppercase; }
        tr:nth-child(even){ background:#f8f9fa; }
        tr:hover{ background:#e2e6ea; }
        .btn-hapus { background:#dc3545; color:#fff; padding:6px 12px; border-radius:5px; text-decoration:none; font-size:13px; transition:0.3s; }
        .btn-hapus:hover { background:#c82333; }
    </style>
</head>
<body>
    <h2>📘 Form Peminjaman Buku</h2>
    <?php if(!empty($pesan)) echo "<p class='pesan'>$pesan</p>"; ?>
    <form method="post">
        <label>Anggota:</label>
        <select name="id_anggota" required>
            <?php while($row = $anggota->fetch_assoc()): ?>
                <option value="<?= $row['id_anggota']; ?>"><?= $row['nama']; ?></option>
            <?php endwhile; ?>
        </select>

        <label>Buku:</label>
        <select name="id_buku" required>
            <?php while($row = $buku->fetch_assoc()): ?>
                <option value="<?= $row['id_buku']; ?>"><?= $row['judul']; ?></option>
            <?php endwhile; ?>
        </select>

        <label>Tanggal Pinjam:</label>
        <input type="date" name="tanggal_pinjam" required>

        <button type="submit">Simpan</button>
    </form>

    <h2>📖 Daftar Peminjaman</h2>
    <table>
        <tr>
            <th>Nama Anggota</th>
            <th>Judul Buku</t
