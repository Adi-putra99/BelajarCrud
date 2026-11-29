<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document Formulir</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="navbar-container">
            <a href="index.php" class="navbar-brand">Navbar</a>
            <ul class="navbar-nav">
                <li><a href="index.php" class="active">Home</a></li>
                <li><a href="readdata.php">Data Terdaftar</a></li>
                <!-- <li><a href="#features">Features</a></li> -->
            </ul>
        </div>
    </nav>

    <main class="main-content">
        <div class="form-card">
            <h1>Formulir Pendaftaran</h1>
            <p>Silahkan Isi Data Dibawah Ini Dengan Benar.</p>

            <form action="readdata.php" method="POST">
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" placeholder="Input Nama Anda" required>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Input Email Anda" required>
                </div>

                <div class="form-group">
                    <label for="handphone">Handphone</label>
                    <input type="number" id="handphone" name="handphone" placeholder="Inputkan nomor Handphone Anda" required>
                </div>

                <button type="submit" class="btn-submit">Simpan</button>
            </form>

            <!-- <a href="readdata.php" class="nav-link">Lihat Data Terdaftar</a> -->
        </div>
    </main>
</body>
</html>