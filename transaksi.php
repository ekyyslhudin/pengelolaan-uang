<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Transaksi</title>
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
        <h1>Kelola Transaksi</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="user.php">User</a>
            <a href="dompet.php">Dompet</a>
            <a href="kategori.php">Kategori</a>
            <a href="transaksi.php">Transaksi</a>
        </nav>

        <h2>Tambah Transaksi Baru</h2>
        <form action="transaksi.php" method="post">
            <input type="number" step="0.01" name="jumlah" placeholder="Jumlah" required>
            <input type="date" name="tanggal" required>
            <select name="jenis" required>
                <option value="">Pilih Jenis</option>
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
            <select name="id_kategori" required>
                <option value="">Pilih Kategori</option>
                <?php
                include 'config.php';
                $sql = "SELECT id_kategori, nama_kategori FROM kategori";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['id_kategori'] . "'>" . $row['nama_kategori'] . "</option>";
                }
                ?>
            </select>
            <select name="id_dompet" required>
                <option value="">Pilih Dompet</option>
                <?php
                $sql = "SELECT id_dompet, nama_dompet FROM dompet";
                $result = $conn->query($sql);
                while($row = $result->fetch_assoc()) {
                    echo "<option value='" . $row['id_dompet'] . "'>" . $row['nama_dompet'] . "</option>";
                }
                ?>
            </select>
            <button type="submit" name="add_transaksi">Tambah Transaksi</button>
        </form>

        <h2>Daftar Transaksi</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Jumlah</th>
                <th>Tanggal</th>
                <th>Jenis</th>
                <th>Kategori</th>
                <th>Dompet</th>
                <th>Aksi</th>
            </tr>
            <?php
            if (isset($_POST['add_transaksi'])) {
                $jumlah = $_POST['jumlah'];
                $tanggal = $_POST['tanggal'];
                $jenis = $_POST['jenis'];
                $id_kategori = $_POST['id_kategori'];
                $id_dompet = $_POST['id_dompet'];

                // Start transaction
                $conn->begin_transaction();

                try {
                    // Insert transaction
                    $sql = "INSERT INTO transaksi (jumlah, tanggal, jenis, id_kategori, id_dompet) VALUES ('$jumlah', '$tanggal', '$jenis', '$id_kategori', '$id_dompet')";
                    $conn->query($sql);

                    // Update wallet balance
                    if ($jenis == 'pemasukan') {
                        $sql = "UPDATE dompet SET saldo_akhir = saldo_akhir + $jumlah WHERE id_dompet = $id_dompet";
                    } else {
                        $sql = "UPDATE dompet SET saldo_akhir = saldo_akhir - $jumlah WHERE id_dompet = $id_dompet";
                    }
                    $conn->query($sql);

                    $conn->commit();
                    echo "<p>Transaksi berhasil ditambahkan.</p>";
                } catch (Exception $e) {
                    $conn->rollback();
                    echo "<p>Error: " . $e->getMessage() . "</p>";
                }
            }

            if (isset($_GET['delete'])) {
                $id = $_GET['delete'];

                // Get transaction details
                $sql = "SELECT * FROM transaksi WHERE id_transaksi=$id";
                $result = $conn->query($sql);
                $transaksi = $result->fetch_assoc();

                $conn->begin_transaction();

                try {
                    // Reverse the balance update
                    if ($transaksi['jenis'] == 'pemasukan') {
                        $sql = "UPDATE dompet SET saldo_akhir = saldo_akhir - " . $transaksi['jumlah'] . " WHERE id_dompet = " . $transaksi['id_dompet'];
                    } else {
                        $sql = "UPDATE dompet SET saldo_akhir = saldo_akhir + " . $transaksi['jumlah'] . " WHERE id_dompet = " . $transaksi['id_dompet'];
                    }
                    $conn->query($sql);

                    // Delete transaction
                    $sql = "DELETE FROM transaksi WHERE id_transaksi=$id";
                    $conn->query($sql);

                    $conn->commit();
                    echo "<p>Transaksi berhasil dihapus.</p>";
                } catch (Exception $e) {
                    $conn->rollback();
                    echo "<p>Error: " . $e->getMessage() . "</p>";
                }
            }

            $sql = "SELECT t.*, k.nama_kategori, d.nama_dompet FROM transaksi t JOIN kategori k ON t.id_kategori = k.id_kategori JOIN dompet d ON t.id_dompet = d.id_dompet";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id_transaksi"]. "</td>
                            <td>" . $row["jumlah"]. "</td>
                            <td>" . $row["tanggal"]. "</td>
                            <td>" . $row["jenis"]. "</td>
                            <td>" . $row["nama_kategori"]. "</td>
                            <td>" . $row["nama_dompet"]. "</td>
                            <td><a href='transaksi.php?delete=" . $row["id_transaksi"] . "'>Hapus</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='7'>Tidak ada data transaksi.</td></tr>";
            }

            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>