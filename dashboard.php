<?php
    session_start();
    if (!isset($_SESSION['login'])) {
        header("location:login.php");
        exit;
    }

    include 'conn.php';

    // Ambil data dengan JOIN
    $sql = "SELECT 
                tbanggota.nama_anggota,
                tbdivisi.nama_divisi
            FROM tbanggota
            JOIN tbdivisi 
                ON tbanggota.id_divisi = tbdivisi.id_divisi";
    
    $query = mysqli_query($koneksi, $sql);

    // CEK APAKAH QUERY BERHASIL
    if (!$query) {
        die("Query Error: " . mysqli_error($koneksi));
    }
?>

<!DOCTYPE html>
<html>
    <head>
        <title>Dashboard Himpunan</title>
        <style>
            body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 20px; }
            .container { max-width: 800px; margin: 0 auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
            h2, h3 { color: #333; }
            .welcome { margin-bottom: 20px; border-bottom: 2px solid #eee; padding-bottom: 10px; }
            
            table { width: 100%; border-collapse: collapse; margin-top: 20px; }
            table th, table td { border: 1px solid #ddd; padding: 12px; text-align: left; }
            table th { background-color: #f8f8f8; color: #333; }
            table tr:nth-child(even) { background-color: #fafafa; }
            table tr:hover { background-color: #f1f1f1; }

            .btn-logout { display: inline-block; margin-top: 20px; padding: 10px 20px; background-color: #cc0000; color: white; text-decoration: none; border-radius: 5px; font-weight: bold; }
            .btn-logout:hover { background-color: #aa0000; }
        </style>
    </head>
    <body>

        <div class="container">
            <div class="welcome">
                <h2>Dashboard</h2>
                <p>Selamat Datang...👋</p>
            </div>

            <h3>Data Anggota Himpunan</h3>

            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Nama Anggota</th>
                        <th>Divisi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $no = 1;
                        if (mysqli_num_rows($query) > 0) {
                            while ($data = mysqli_fetch_assoc($query)) {
                        ?>
                            <tr>
                                <td><?= $no++; ?></td>
                                <td><?= htmlspecialchars($data['nama_anggota']); ?></td>
                                <td><?= htmlspecialchars($data['nama_divisi']); ?></td>
                            </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='3' style='text-align:center;'>Data tidak ditemukan</td></tr>";
                        }
                    ?>
                </tbody>
            </table>

            <br>
            <a href="logout.php" class="btn-logout" onclick="return confirm('Yakin ingin keluar?')">Logout</a>
        </div>

    </body>
</html>