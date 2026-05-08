<?php include 'verifikator.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Digital Signature - Premium</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Digital Signature System</h2>
        <form method="POST">
            <div class="form-group">
                <label>Pilih Aksi:</label>
                <select name="aksi">
                    <option value="generate" <?= (isset($_POST['aksi']) && $_POST['aksi'] == 'generate') ? 'selected' : '' ?>>1. Generate Keypair</option>
                    <option value="sign" <?= (isset($_POST['aksi']) && $_POST['aksi'] == 'sign') ? 'selected' : '' ?>>2. Sign Dokumen</option>
                    <option value="verify" <?= (isset($_POST['aksi']) && $_POST['aksi'] == 'verify') ? 'selected' : '' ?>>3. Verifikasi Dokumen</option>
                </select>
            </div>

            <div class="form-group">
                <label>Dokumen:</label>
                <textarea name="dokumen" placeholder="Masukkan isi dokumen di sini..."><?= isset($_POST['dokumen']) ? htmlspecialchars($_POST['dokumen']) : '' ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Signature (Untuk Verifikasi):</label>
                <textarea name="signature" placeholder="Paste Base64 signature di sini..."><?= isset($_POST['signature']) ? htmlspecialchars($_POST['signature']) : '' ?></textarea>
            </div>
            
            <div class="form-group">
                <label>Kunci (Private untuk Sign / Public untuk Verify):</label>
                <textarea name="kunci" placeholder="Masukkan kunci (dengan header PEM)..."><?= isset($_POST['kunci']) ? htmlspecialchars($_POST['kunci']) : '' ?></textarea>
            </div>
            
            <button type="submit">Jalankan Proses</button>
        </form>

        <?php if (!empty($hasil)): ?>
            <div class="hasil-container">
                <div class="hasil-title">Output Server</div>
                <div class="hasil"><?php echo htmlspecialchars($hasil); ?></div>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>