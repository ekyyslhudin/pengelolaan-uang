<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { background-color: #f4f4f4; padding: 10px; }
        nav a { margin-right: 20px; text-decoration: none; color: #333; }
        nav a:hover { color: #007bff; }
        .container { max-width: 1200px; margin: 0 auto; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        form { margin-bottom: 20px; }
        input, select, button { padding: 8px; margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kelola Kategori</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="user.php">User</a>
            <a href="dompet.php">Dompet</a>
            <a href="kategori.php">Kategori</a>
            <a href="transaksi.php">Transaksi</a>
        </nav>

        <h2>Tambah Kategori Baru</h2>
        <form action="kategori.php" method="post">
            <input type="text" name="nama_kategori" placeholder="Nama Kategori" required>
            <select name="tipe" required>
                <option value="">Pilih Tipe</option>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
            <button type="submit" name="add_kategori">Tambah Kategori</button>
        </form>

        <h2>Daftar Kategori</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Kategori</th>
                <th>Tipe</th>
                <th>Aksi</th>
            </tr>
            <?php
            include 'config.php';

            // Add default categories if not exist
            $default_categories = [
                ['nama_kategori' => 'Makanan dan Minuman', 'tipe' => 'pengeluaran'],
                ['nama_kategori' => 'Hobi', 'tipe' => 'pengeluaran'],
                ['nama_kategori' => 'Kang Gufron', 'tipe' => 'pengeluaran']
            ];

            foreach ($default_categories as $cat) {
                $nama = $cat['nama_kategori'];
                $tipe = $cat['tipe'];
                $sql_check = "SELECT id_kategori FROM kategori WHERE nama_kategori='$nama'";
                $result_check = $conn->query($sql_check);
                if ($result_check->num_rows == 0) {
                    $sql_insert = "INSERT INTO kategori (nama_kategori, tipe) VALUES ('$nama', '$tipe')";
                    $conn->query($sql_insert);
                }
            }

            if (isset($_POST['add_kategori'])) {
                $nama_kategori = $_POST['nama_kategori'];
                $tipe = $_POST['tipe'];

                $sql = "INSERT INTO kategori (nama_kategori, tipe) VALUES ('$nama_kategori', '$tipe')";
                if ($conn->query($sql) === TRUE) {
                    echo "<p>Kategori berhasil ditambahkan.</p>";
                } else {
                    echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
                }
            }

            if (isset($_GET['delete'])) {
                $id = $_GET['delete'];
                $sql = "DELETE FROM kategori WHERE id_kategori=$id";
                if ($conn->query($sql) === TRUE) {
                    echo "<p>Kategori berhasil dihapus.</p>";
                } else {
                    echo "<p>Error: " . $conn->error . "</p>";
                }
            }

            $sql = "SELECT * FROM kategori";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id_kategori"]. "</td>
                            <td>" . $row["nama_kategori"]. "</td>
                            <td>" . $row["tipe"]. "</td>
                            <td><a href='kategori.php?delete=" . $row["id_kategori"] . "'>Hapus</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tidak ada data kategori.</td></tr>";
            }

            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>