<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola User</title>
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
        input, button { padding: 8px; margin: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Kelola User</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="user.php">User</a>
            <a href="dompet.php">Dompet</a>
            <a href="kategori.php">Kategori</a>
            <a href="transaksi.php">Transaksi</a>
        </nav>

        <h2>Tambah User Baru</h2>
        <form action="user.php" method="post">
            <input type="text" name="nama" placeholder="Nama" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="add_user">Tambah User</button>
        </form>

        <h2>Daftar User</h2>
        <table>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Tanggal Daftar</th>
                <th>Aksi</th>
            </tr>
            <?php
            include 'config.php';

            if (isset($_POST['add_user'])) {
                $nama = $_POST['nama'];
                $email = $_POST['email'];
                $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $tanggal_daftar = date('Y-m-d');

                $sql = "INSERT INTO user (nama, email, password, tanggal_daftar) VALUES ('$nama', '$email', '$password', '$tanggal_daftar')";
                if ($conn->query($sql) === TRUE) {
                    echo "<p>User berhasil ditambahkan.</p>";
                } else {
                    echo "<p>Error: " . $sql . "<br>" . $conn->error . "</p>";
                }
            }

            if (isset($_GET['delete'])) {
                $id = $_GET['delete'];
                $sql = "DELETE FROM user WHERE id_user=$id";
                if ($conn->query($sql) === TRUE) {
                    echo "<p>User berhasil dihapus.</p>";
                } else {
                    echo "<p>Error: " . $conn->error . "</p>";
                }
            }

            $sql = "SELECT * FROM user";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . $row["id_user"]. "</td>
                            <td>" . $row["nama"]. "</td>
                            <td>" . $row["email"]. "</td>
                            <td>" . $row["tanggal_daftar"]. "</td>
                            <td><a href='user.php?delete=" . $row["id_user"] . "'>Hapus</a></td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>Tidak ada data user.</td></tr>";
            }

            $conn->close();
            ?>
        </table>
    </div>
</body>
</html>