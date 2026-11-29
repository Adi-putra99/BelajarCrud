<?php
include("koneksi.php");

$no = isset($_GET['no']) ? intval($_GET['no']) : 0;

// 1. Ambil data yang akan diedit berdasarkan parameter ?no=... di URL
$query_ambil = mysqli_query($koneksi, "SELECT * FROM data WHERE no = $no");
$baris = mysqli_fetch_assoc($query_ambil);

if (!$baris) {
    die("Data tidak ditemukan.");
}

// 2. Proses update saat tombol Simpan ditekan
if (isset($_POST['simpan'])) {
    $nama      = mysqli_real_escape_string($koneksi, trim($_POST['nama'] ?? ''));
    $email     = mysqli_real_escape_string($koneksi, trim($_POST['email'] ?? ''));
    $handphone = mysqli_real_escape_string($koneksi, trim($_POST['handphone'] ?? ''));

    $query_update = "UPDATE data 
                     SET nama = '$nama', email = '$email', handphone = '$handphone' 
                     WHERE no = $no";

    if (mysqli_query($koneksi, $query_update)) {
        header("Location: readdata.php");
        exit();
    } else {
        die("Gagal mengupdate data: " . mysqli_error($koneksi));
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Formulir</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        html, body {
            width: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: linear-gradient(135deg, #eef2ff 0%, #f1f5f9 100%);
            color: #1e293b;
            display: flex;
            flex-direction: column;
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

        /* Area utama di bawah navbar */
        .main-content {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 16px;
        }

        .form-card {
            width: 100%;
            max-width: 720px;
            background-color: #ffffff;
            border-radius: 10px;
            padding: 20px 20px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
            border: 1px solid #e2e8f0;
        }

        .form-card h1 {
            font-size: 1.65rem;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 6px;
        }

        .form-card p {
            font-size: 0.92rem;
            color: #64748b;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 10px;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 15px;
            font-size: 0.95rem;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            background-color: #f8fafc;
            color: #0f172a;
            transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
        }

        .form-group input:focus {
            outline: none;
            background-color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }

        .form-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-top: 24px;
        }

        .btn-submit {
            flex: 0 0 auto;
            width: auto;
            padding: 10px 100px;
            font-size: 0.96rem;
            font-weight: 600;
            color: #ffffff;
            background-color: #2563eb;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s ease, transform 0.1s ease;
        }

        .btn-submit:hover {
            background-color: #1d4ed8;
        }

        .btn-submit:active {
            transform: scale(0.99);
        }

        .btn-batal {
            display: inline-block;
            padding: 12px 100px;
            font-size: 0.94rem;
            font-weight: 600;
            color: #334155;
            background-color: #e2e8f0;
            text-decoration: none;
            border-radius: 8px;
            transition: background-color 0.2s ease;
        }

        .btn-batal:hover {
            background-color: #cbd5e1;
        }

        /* Responsif untuk layar kecil / HP */
        @media (max-width: 576px) {
            .navbar-container {
                padding: 12px 16px;
            }

            .navbar-nav {
                gap: 14px;
            }

            .main-content {
                padding: 20px 14px;
            }

            .form-card {
                max-width: 100%;
                padding: 24px 20px;
                border-radius: 12px;
            }

            .form-card h1 {
                font-size: 1.4rem;
            }

            .form-actions {
                flex-direction: column-reverse;
                align-items: stretch;
            }

            .btn-batal {
                text-align: center;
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
                <li><a href="readdata.php">Data Terdaftar</a></li>
                <!-- <li><a href="#features">Features</a></li> -->
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="form-card">
            <h1>Edit Data</h1>
            <p>Silahkan Edit Data Dibawah Ini.</p>

            <form action="" method="POST">
                <div class="form-group">
                    <label for="nama">Nama :</label>
                    <input type="text" id="nama" name="nama" value="<?php echo htmlspecialchars($baris['nama'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="email">Email :</label>
                    <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($baris['email'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="handphone">handphone :</label>
                    <input type="text" id="handphone" name="handphone" value="<?php echo htmlspecialchars($baris['handphone'] ?? ''); ?>" required>
                </div>

                <div class="form-actions">
                    <a href="readdata.php" class="btn-batal">Batal</a>
                    <button type="submit" name="simpan" class="btn-submit">Simpan</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>