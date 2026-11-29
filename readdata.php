<?php
include("koneksi.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama      = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
    $email     = mysqli_real_escape_string($koneksi, trim($_POST['email'] ?? ''));
    $handphone = mysqli_real_escape_string($koneksi, trim($_POST['handphone'] ?? ''));

    if ($nama !== '' && $email !== '' && $handphone !== '') {
        $query = "INSERT INTO data (nama, email, handphone) VALUES ('$nama', '$email', '$handphone')";
        if (mysqli_query($koneksi, $query)) {
            header("Location: readdata.php");
            exit();
        } else {
            die("Gagal menyimpan data: " . mysqli_error($koneksi));
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Formulir</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html, body {
            width: 100%;
            margin: 0;
            padding: 0;
            background-color: #f1f5f9;
            color: #1e293b;
        }

        /* Navbar penuh dari ujung ke ujung */
        .navbar {
            width: 100%;
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar-container {
            max-width: 980px;
            margin: 0 auto;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .navbar-brand {
            font-size: 1.15rem;
            font-weight: 700;
            color: #0f172a;
            text-decoration: none;
        }

        .navbar-nav {
            list-style: none;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .navbar-nav a {
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            color: #475569;
            transition: color 0.2s ease;
        }

        .navbar-nav a:hover,
        .navbar-nav a.active {
            color: #2563eb;
        }

        /* Area konten utama */
        .page-wrapper {
            padding: 28px 16px;
        }

        .container {
            max-width: 980px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 28px 32px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e2e8f0;
        }

        .header-top h1 {
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 4px;
        }

        .header-top p {
            font-size: 14px;
            color: #64748b;
        }

        /* Tombol Tambah Data */
        .btn-tambah {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background-color: #2563eb;
            color: #ffffff;
            text-decoration: none;
            padding: 10px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-tambah:hover {
            background-color: #1d4ed8;
        }

        .btn-tambah:active {
            transform: scale(0.98);
        }

        /* Tabel */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: 600;
            text-align: left;
            padding: 13px 16px;
            letter-spacing: 0.3px;
        }

        thead th:first-child,
        tbody td:first-child {
            text-align: center;
            width: 60px;
        }

        thead th:last-child,
        tbody td:last-child {
            text-align: center;
            width: 170px;
            white-space: nowrap;
        }

        tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            vertical-align: middle;
        }

        tbody tr:nth-child(even) {
            background-color: #f8fafc;
        }

        tbody tr:hover {
            background-color: #eff6ff;
        }

        /* Tombol Aksi */
        .btn-aksi {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s ease, background-color 0.2s ease;
        }

        .btn-aksi:hover {
            opacity: 0.88;
        }

        .btn-edit {
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fcd34d;
            margin-right: 6px;
        }

        .btn-hapus {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fca5a5;
        }

        @media (max-width: 576px) {
            .container {
                padding: 20px 16px;
            }

            .header-top h1 {
                font-size: 20px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">Navbar</a>
            <ul class="navbar-nav">
                <li><a href="index.php">Home</a></li>
                <li><a href="readdata.php" class="active">Data Terdaftar</a></li>
                <!-- <li><a href="#features">Features</a></li> -->
            </ul>
        </div>
    </nav>

    <main class="page-wrapper">
        <div class="container">
            <div class="header-top">
                <div>
                    <h1>Data Formulir</h1>
                    <p>Berikut adalah data yang sudah terdaftar.</p>
                </div>
                <a href="index.php" class="btn-tambah">+ Tambah Data</a>
            </div>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Handphone</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    <?php
                    include("koneksi.php");

                    $tampildata = mysqli_query($koneksi, "SELECT * FROM data");
                    $no = 0;
                    while ($baris = mysqli_fetch_assoc($tampildata)) {
                        $no++;
                    ?>
                        <tr>
                            <td><?php echo $no; ?></td>
                            <td><?php echo htmlspecialchars($baris['nama']); ?></td>
                            <td><?php echo htmlspecialchars($baris['email']); ?></td>
                            <td><?php echo htmlspecialchars($baris['handphone']); ?></td>
                            <td>
                                <a href="edit.php?no=<?php echo $baris['no']; ?>" class="btn-aksi btn-edit" onclick="return confirm('apakah anda yakin ingin mengedit data ini?')">EDIT</a>
                                <a href="hapus.php?no=<?php echo $baris['no']; ?>" class="btn-aksi btn-hapus" onclick="return confirm('apakah anda yakin ingin menghapus data ini?')">HAPUS</a>
                            </td>
                        </tr>
                    <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>