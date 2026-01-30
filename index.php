<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengelolaan Keuangan</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        nav { background-color: #f4f4f4; padding: 10px; }
        nav a { margin-right: 20px; text-decoration: none; color: #333; }
        nav a:hover { color: #007bff; }
        .container { max-width: 1200px; margin: 0 auto; }
        .chart-container { width: 100%; height: 400px; margin: 20px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Money Tracker</h1>
        <nav>
            <a href="index.php">Beranda</a>
            <a href="user.php">User</a>
            <a href="dompet.php">Dompet</a>
            <a href="kategori.php">Kategori</a>
            <a href="transaksi.php">Transaksi</a>
        </nav>
        <div class="content">
            <h2>Dashboard Keuangan</h2>
            <?php
            include 'config.php';

            // Data for area chart: Pengeluaran per hari dalam sebulan terakhir
            $area_labels = [];
            $area_data = [];
            $sql_area = "SELECT DATE(tanggal) as hari, SUM(jumlah) as total FROM transaksi WHERE jenis = 'pengeluaran' AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 1 MONTH) GROUP BY hari ORDER BY hari";
            $result_area = $conn->query($sql_area);
            while($row = $result_area->fetch_assoc()) {
                $area_labels[] = $row['hari'];
                $area_data[] = $row['total'];
            }

            // Data for bar chart: Saldo akhir per dompet
            $bar_labels = [];
            $bar_data = [];
            $bar_colors = [];
            $sql_bar = "SELECT nama_dompet, saldo_akhir FROM dompet";
            $result_bar = $conn->query($sql_bar);
            while($row = $result_bar->fetch_assoc()) {
                $bar_labels[] = $row['nama_dompet'];
                $bar_data[] = $row['saldo_akhir'];
                $bar_colors[] = $row['saldo_akhir'] < 0 ? 'rgba(255, 99, 132, 0.2)' : 'rgba(54, 162, 235, 0.2)';
            }

            // Data for table: Riwayat transaksi terbaru
            $sql_table = "SELECT t.*, k.nama_kategori, d.nama_dompet FROM transaksi t JOIN kategori k ON t.id_kategori = k.id_kategori JOIN dompet d ON t.id_dompet = d.id_dompet ORDER BY t.tanggal DESC LIMIT 10";
            $result_table = $conn->query($sql_table);
            ?>

            <h3>Pengeluaran per Hari (Sebulan Terakhir)</h3>
            <div class="chart-container">
                <canvas id="areaChart"></canvas>
            </div>

            <h3>Saldo per Dompet</h3>
            <div class="chart-container">
                <canvas id="barChart"></canvas>
            </div>

            <h3>Riwayat Transaksi Terbaru</h3>
            <table>
                <tr>
                    <th>Tanggal</th>
                    <th>Jenis</th>
                    <th>Jumlah</th>
                    <th>Kategori</th>
                    <th>Dompet</th>
                </tr>
                <?php
                if ($result_table->num_rows > 0) {
                    while($row = $result_table->fetch_assoc()) {
                        echo "<tr>
                                <td>" . $row["tanggal"]. "</td>
                                <td>" . $row["jenis"]. "</td>
                                <td>" . $row["jumlah"]. "</td>
                                <td>" . $row["nama_kategori"]. "</td>
                                <td>" . $row["nama_dompet"]. "</td>
                              </tr>";
                    }
                } else {
                    echo "<tr><td colspan='5'>Tidak ada data transaksi.</td></tr>";
                }
                $conn->close();
                ?>
            </table>

            <script>
                // Bar Chart for Saldo per Dompet
                const barCtx = document.getElementById('barChart').getContext('2d');
                new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: <?php echo json_encode($bar_labels); ?>,
                        datasets: [{
                            label: 'Saldo Akhir',
                            data: <?php echo json_encode($bar_data); ?>,
                            backgroundColor: <?php echo json_encode($bar_colors); ?>,
                            borderColor: 'rgba(54, 162, 235, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });

                // Line Chart for Pengeluaran per Hari
                const areaCtx = document.getElementById('areaChart').getContext('2d');
                new Chart(areaCtx, {
                    type: 'line',
                    data: {
                        labels: <?php echo json_encode($area_labels); ?>,
                        datasets: [{
                            label: 'Pengeluaran',
                            data: <?php echo json_encode($area_data); ?>,
                            fill: false,
                            backgroundColor: 'rgba(255, 99, 132, 0.2)',
                            borderColor: 'rgba(255, 99, 132, 1)',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        }
                    }
                });
            </script>
        </div>
    </div>
</body>
</html>