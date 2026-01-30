<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dompet</title>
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
        <h1>Kelola Dompet</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="user.php">User</a>
            <a href="dompet.php">Dompet</a>
            <a href="kategori.php">Kategori</a>
            <a href="transaksi.php">Transaksi</a>
        </nav>

        <h2>Tambah Dompet Baru</h2>
        <form action="dompet.php" method="post">
            <input type="text" name="nama_dompet" placeholder="Nama Dompet" required>
            <select name="id_user" required>
                <option value="">Pilih User</option>
                <?php
                include 'config.php';
                $sql = "SELECT id_user, nama FROM user";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['id_user'] . "'>" . $row['nama'] . "</option>";
                }
                ?>
            </select>
            <input type="number" step="0.01" name="saldo_awal" placeholder="Saldo Awal" required>
            <button type="submit" name="add_dompet">Tambah Dompet</button>
        </form>

        <h2>Daftar Dompet</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nama Dompet</th>
                <th>User</th>
                <th>Saldo Awal</th>
                <th>Saldo Akhir</th>
                <th>Aksi</th>
            </tr>
            <?php
            if (isset($_POST['add_dompet'])) {
                $nama_dompet = $_POST['nama_dompet'];
                $id_user = $_POST['id_user'];
                $saldo_awal = $_POST['saldo_awal'];
                $saldo_akhir = $saldo_awal; // Initially same

                $sql = "INSERT INTO dompet (nama_dompet, id_user, saldo_awal, saldo_akhir) VALUES ('$nama_dompet', '$id_user', '$saldo_awal', '$saldo_akhir')";
                if ($conn->query($sql) === TRUE) {
                    echo "<p>Dompet berhasil ditambahkan.</p>";
                } else {
                    echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
                }
            }

            if (isset($_GET['delete'])) {
                $id = $_GET['delete'];
                $sql = "DELETE FROM dompet WHERE id_dompet=$id";
                if ($conn->query($sql) === TRUE) {
                    echo "<p>Dompet berhasil dihapus.</p>";
                } else {
                    echo "<p>Error: " . $conn->error . "</p>";
                }
            }

            $sql = "SELECT d.*, u.nama FROM dompet d JOIN user u ON d.id_user = u.id_user";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id_dompet"]. "</td>
                            <td>" . $row["nama_dompet"]. "</td>
                            <td>" . $row["nama"]. "</td>
                            <td>" . $row["saldo_awal"]. "</td>
                            <td>" . $row["saldo_akhir"]. "</td>
                            <td><a href='dompet.php?delete=" . $row["id_dompet"] . "'>Hapus</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='6'>Tidak ada data dompet.</td></tr>";
            }

            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>