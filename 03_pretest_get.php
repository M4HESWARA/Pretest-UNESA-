<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Catatan - Metode GET</title>
    <!-- Rakha_19 -->
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        .container {
            max-width: 700px;
            margin: 0 auto;
        }
        .card {
            background: white;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            margin-bottom: 20px;
        }
        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 25px;
            font-size: 28px;
        }
        h1 .icon {
            font-size: 32px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-weight: 600;
            color: #555;
            margin-bottom: 8px;
            font-size: 15px;
        }
        input[type="text"], textarea {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 15px;
            font-family: inherit;
            transition: border-color 0.3s, box-shadow 0.3s;
            resize: vertical;
        }
        input[type="text"]:focus, textarea:focus {
            outline: none;
            border-color: #11998e;
            box-shadow: 0 0 0 3px rgba(17, 153, 142, 0.2);
        }
        textarea {
            min-height: 150px;
        }
        .btn {
            display: block;
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: opacity 0.3s, transform 0.2s;
            letter-spacing: 0.5px;
        }
        .btn:hover {
            opacity: 0.9;
            transform: translateY(-2px);
        }
        .result-card {
            background: white;
            border-radius: 16px;
            padding: 25px 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        .result-card h2 {
            color: #333;
            margin-bottom: 15px;
            font-size: 20px;
            border-bottom: 2px solid #11998e;
            padding-bottom: 10px;
        }
        .note-item {
            background: #f0faf9;
            border-left: 4px solid #11998e;
            padding: 15px 20px;
            border-radius: 0 10px 10px 0;
            margin-bottom: 12px;
        }
        .note-title {
            font-weight: 700;
            color: #333;
            font-size: 16px;
            margin-bottom: 6px;
        }
        .note-content {
            color: #666;
            line-height: 1.6;
        }
        .note-time {
            font-size: 12px;
            color: #999;
            margin-top: 8px;
        }
        .empty {
            text-align: center;
            color: #999;
            padding: 30px;
            font-style: italic;
        }
        .method-badge {
            display: inline-block;
            background: #11998e;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 8px;
        }
        .url-info {
            background: #fff3cd;
            border: 1px solid #ffc107;
            border-radius: 8px;
            padding: 12px 16px;
            margin-top: 15px;
            font-size: 13px;
            color: #856404;
            word-break: break-all;
        }
    </style>
</head>
<!-- Alip_02 -->
<body>
    <div class="container">
        <!-- Kartu Form Input -->
        <div class="card">
            <h1><span class="icon">📝</span> Aplikasi Catatan</h1>
            
            <!-- FORM DENGAN METODE GET (BERUBAH DARI POST) -->
            <form method="GET" action="">
                <div class="form-group">
                    <label for="judul">📌 Judul Catatan</label>
                    <input type="text" id="judul" name="judul" 
                           placeholder="Masukkan judul catatan..." required>
                </div>
                
                <div class="form-group">
                    <label for="isi">📄 Isi Catatan</label>
                    <textarea id="isi" name="isi" 
                              placeholder="Tulis isi catatan Anda di sini..." required></textarea>
                </div>
                
                <button type="submit" class="btn" name="submit">
                    💾 Simpan Catatan
                </button>
            </form>
        </div>

        <!-- Kartu Hasil Catatan -->
        <div class="result-card">
            <h2>
                📋 Daftar Catatan
                <span class="method-badge">GET</span>
            </h2>
            
            <?php
            // Bagas_01
            // PROSES DATA MENGGUNAKAN $_GET[] (BERUBAH DARI $_POST[])
            if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['submit'])) {
                $judul = isset($_GET['judul']) ? htmlspecialchars($_GET['judul']) : '';
                $isi   = isset($_GET['isi']) ? htmlspecialchars($_GET['isi']) : '';
                
                if (!empty($judul) && !empty($isi)) {
                    $waktu = date('d-m-Y H:i:s');
                    echo '
                    <div class="note-item">
                        <div class="note-title">📌 ' . $judul . '</div>
                        <div class="note-content">' . nl2br($isi) . '</div>
                        <div class="note-time">🕒 Disimpan pada: ' . $waktu . '</div>
                    </div>';
                }
            } else {
                echo '<div class="empty">📭 Belum ada catatan. Silakan tambahkan catatan baru.</div>';
            }
            ?>
            
            <!-- Heza_03  --> 
            <?php if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['submit'])): ?>
            <div class="url-info">
                🔍 <strong>Perhatikan URL di atas!</strong><br>
                Data dikirim melalui URL: <br>
                <code>?judul=...&isi=...&submit=...</code><br>
                <small>Ini adalah ciri khas metode GET, data terlihat di address bar.</small>
            </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>