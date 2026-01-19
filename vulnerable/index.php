<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vulnerable Web App - UAS Keamanan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 1200px; 
            margin: 0 auto; 
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 10px 50px rgba(0,0,0,0.3);
        }
        h1 { 
            color: #333; 
            margin-bottom: 30px;
            text-align: center;
            font-size: 2.5em;
        }
        .warning {
            background: #ff4444;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-weight: bold;
            text-align: center;
        }
        .module {
            background: #f5f5f5;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 8px;
            border-left: 5px solid #667eea;
        }
        .module h2 {
            color: #667eea;
            margin-bottom: 15px;
        }
        .module p {
            color: #666;
            margin-bottom: 10px;
        }
        input[type="text"], input[type="password"], textarea {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px 0;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        button, input[type="submit"] {
            background: #667eea;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        button:hover, input[type="submit"]:hover {
            background: #5568d3;
        }
        .success {
            background: #4CAF50;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .error {
            background: #f44336;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
        }
        .comments-list {
            background: white;
            padding: 15px;
            border-radius: 5px;
            margin-top: 20px;
        }
        .comment-item {
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
        }
        .file-content {
            background: #f9f9f9;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-top: 10px;
            white-space: pre-wrap;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔓 VULNERABLE WEB APPLICATION</h1>
        <div class="warning">
            ⚠️ PERINGATAN: Ini adalah versi VULNERABLE untuk tujuan pembelajaran! 
            JANGAN GUNAKAN DI PRODUCTION!
        </div>

        <?php
        // Simulasi database sederhana
        if (!isset($_SESSION['users'])) {
            $_SESSION['users'] = [
                ['username' => 'admin', 'password' => '123456'], // Password lemah!
                ['username' => 'user', 'password' => 'password']
            ];
        }
        if (!isset($_SESSION['comments'])) {
            $_SESSION['comments'] = [];
        }
        ?>

        <!-- MODUL 1: LOGIN (Vulnerable to Brute Force) -->
        <div class="module">
            <h2>🔐 Modul 1: Login (Vulnerable)</h2>
            <p><strong>Kerentanan:</strong> Brute Force Attack - Tidak ada rate limiting, password lemah disimpan dalam plaintext</p>
            
            <?php
            if (isset($_POST['login'])) {
                $username = $_POST['username'];
                $password = $_POST['password'];
                
                // VULNERABILITY 1: No rate limiting
                // VULNERABILITY 2: Password stored in plaintext
                $found = false;
                foreach ($_SESSION['users'] as $user) {
                    if ($user['username'] === $username && $user['password'] === $password) {
                        $_SESSION['logged_in'] = true;
                        $_SESSION['username'] = $username;
                        echo "<div class='success'>✓ Login berhasil! Selamat datang, $username</div>";
                        $found = true;
                        break;
                    }
                }
                if (!$found) {
                    echo "<div class='error'>✗ Username atau password salah!</div>";
                }
            }
            
            if (isset($_GET['logout'])) {
                session_destroy();
                header("Location: index.php");
                exit;
            }
            ?>
            
            <?php if (!isset($_SESSION['logged_in'])): ?>
            <form method="POST">
                <label>Username:</label>
                <input type="text" name="username" required>
                <label>Password:</label>
                <input type="password" name="password" required>
                <input type="submit" name="login" value="Login">
            </form>
            <p style="color: #999; font-size: 12px; margin-top: 10px;">
                Hint untuk testing: username: admin, password: 123456
            </p>
            <?php else: ?>
            <div class="success">Anda sudah login sebagai: <?php echo $_SESSION['username']; ?></div>
            <a href="?logout=1"><button>Logout</button></a>
            <?php endif; ?>
        </div>

        <!-- MODUL 2: INPUT KOMENTAR (Vulnerable to XSS & CSRF) -->
        <div class="module">
            <h2>💬 Modul 2: Input Komentar (Vulnerable)</h2>
            <p><strong>Kerentanan:</strong> XSS (Cross-Site Scripting) dan CSRF (Cross-Site Request Forgery)</p>
            
            <?php
            if (isset($_POST['submit_comment'])) {
                // VULNERABILITY 3: No CSRF token validation
                // VULNERABILITY 4: No input sanitization (XSS)
                $comment = $_POST['comment'];
                $_SESSION['comments'][] = [
                    'user' => isset($_SESSION['username']) ? $_SESSION['username'] : 'Anonymous',
                    'text' => $comment, // Tidak di-sanitasi!
                    'time' => date('Y-m-d H:i:s')
                ];
                echo "<div class='success'>✓ Komentar berhasil ditambahkan!</div>";
            }
            ?>
            
            <form method="POST">
                <label>Komentar:</label>
                <textarea name="comment" rows="4" placeholder="Tulis komentar Anda..."></textarea>
                <input type="submit" name="submit_comment" value="Kirim Komentar">
            </form>
            
            <div class="comments-list">
                <h3>Daftar Komentar:</h3>
                <?php foreach ($_SESSION['comments'] as $idx => $comment): ?>
                    <div class="comment-item">
                        <strong><?php echo $comment['user']; ?></strong> 
                        <span style="color: #999; font-size: 12px;">(<?php echo $comment['time']; ?>)</span>
                        <p><?php echo $comment['text']; ?></p> <!-- VULNERABLE: No escaping! -->
                    </div>
                <?php endforeach; ?>
            </div>
            
            <p style="color: #999; font-size: 12px; margin-top: 10px;">
                Coba payload XSS: <code>&lt;script&gt;alert('XSS')&lt;/script&gt;</code>
            </p>
        </div>

        <!-- MODUL 3: FILE VIEWER (Vulnerable to LFI) -->
        <div class="module">
            <h2>📁 Modul 3: File Viewer (Vulnerable)</h2>
            <p><strong>Kerentanan:</strong> Local File Inclusion (LFI) - Path Traversal Attack</p>
            
            <?php
            if (isset($_GET['file'])) {
                $file = $_GET['file'];
                // VULNERABILITY 5: No input validation/sanitization
                // VULNERABILITY 6: Direct file inclusion
                if (file_exists($file)) {
                    echo "<div class='success'>✓ File ditemukan: $file</div>";
                    echo "<div class='file-content'>";
                    echo htmlspecialchars(file_get_contents($file));
                    echo "</div>";
                } else {
                    echo "<div class='error'>✗ File tidak ditemukan!</div>";
                }
            }
            ?>
            
            <form method="GET">
                <label>Path File:</label>
                <input type="text" name="file" placeholder="contoh: test.txt">
                <button type="submit">Buka File</button>
            </form>
            
            <p style="color: #999; font-size: 12px; margin-top: 10px;">
                Buat file test.txt di folder yang sama untuk testing normal.<br>
                Coba payload LFI: <code>../../../../etc/passwd</code> (Linux) atau <code>../../../../windows/system32/drivers/etc/hosts</code> (Windows)
            </p>
        </div>

    </div>
</body>
</html>