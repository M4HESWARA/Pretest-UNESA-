<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Catatan - Method GET</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            text-align: center;
        }
        .method-info {
            background-color: #e3f2fd;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
            color: #1976d2;
        }
        form {
            margin-bottom: 30px;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
        }
        input[type="text"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
        }
        button {
            background-color: #2196F3;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        button:hover {
            background-color: #0b7dda;
        }
        .catatan {
            background-color: #e8f5e9;
            padding: 15px;
            border-left: 4px solid #4caf50;
            border-radius: 5px;
            margin-top: 20px;
        }
        .catatan h3 {
            margin-top: 0;
            color: #333;
        }
        .empty-message {
            text-align: center;
            color: #999;
            font-style: italic;
        }
        .alert {
            background-color: #fff3e0;
            border-left: 4px solid #ff9800;
            padding: 10px;
            margin-top: 10px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Aplikasi Catatan (Method GET)</h1>
        <div class="method-info">
            ⚠️ Method GET - Data catatan akan terlihat di URL
        </div>
        
        <form method="get" action="">
            <label for="catatan">Masukkan Catatan:</label>
            <input type="text" name="isi_catatan" id="catatan" placeholder="Tulis catatan Anda di sini..." required>
            <button type="submit">Simpan Catatan</button>
        </form>
        
        <div class="catatan">
            <h3>📝 Daftar Catatan:</h3>
            <?php
            // Memulai session untuk menyimpan catatan
            session_start();
            
            // Inisialisasi array catatan jika belum ada
            if (!isset($_SESSION['daftar_catatan_get'])) {
                $_SESSION['daftar_catatan_get'] = array();
            }
            
            // Menampilkan informasi URL jika ada parameter GET
            if (!empty($_GET)) {
                echo "<div class='alert'>";
                echo "📌 URL saat ini mengandung parameter GET: <br>";
                echo "<code>" . htmlspecialchars($_SERVER['REQUEST_URI']) . "</code>";
                echo "</div>";
            }
            
            // Proses penyimpanan catatan dengan method GET
            if (isset($_GET['isi_catatan']) && !empty($_GET['isi_catatan'])) {
                $catatan_baru = htmlspecialchars($_GET['isi_catatan']);
                array_unshift($_SESSION['daftar_catatan_get'], $catatan_baru); // Tambah di awal
            }
            
            // Menampilkan semua catatan
            if (count($_SESSION['daftar_catatan_get']) > 0) {
                echo "<ul>";
                foreach ($_SESSION['daftar_catatan_get'] as $index => $catatan) {
                    echo "<li><strong>Catatan " . ($index + 1) . ":</strong> " . $catatan . "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p class='empty-message'>Belum ada catatan. Silakan tambahkan catatan di atas.</p>";
            }
            ?>
        </div>
    </div>
</body>
</html>