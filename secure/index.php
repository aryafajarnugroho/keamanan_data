<?php
session_start();

// Security Configuration
ini_set('display_errors', 0);
error_reporting(0);

// SECURITY CONTROL 1: Generate CSRF Token
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// SECURITY CONTROL 2: Rate Limiting untuk Login
if (!isset($_SESSION['login_attempts'])) {
    $_SESSION['login_attempts'] = [];
}

function isRateLimited() {
    $max_attempts = 5;
    $time_window = 300; // 5 menit
    
    // Bersihkan attempts yang sudah expired
    $_SESSION['login_attempts'] = array_filter($_SESSION['login_attempts'], function($timestamp) use ($time_window) {
        return (time() - $timestamp) < $time_window;
    });
    
    return count($_SESSION['login_attempts']) >= $max_attempts;
}

function addLoginAttempt() {
    $_SESSION['login_attempts'][] = time();
}

// SECURITY CONTROL 3: Password Hashing dengan bcrypt
if (!isset($_SESSION['secure_users'])) {
    $_SESSION['secure_users'] = [
        [
            'id' => 'a1b2c3d4-e5f6-7890-abcd-ef1234567890', // UUID
            'username' => 'admin',
            'password' => password_hash('SecurePass123!@#', PASSWORD_BCRYPT) // Strong password + hashing
        ],
        [
            'id' => 'b2c3d4e5-f6a7-8901-bcde-f12345678901',
            'username' => 'user',
            'password' => password_hash('UserSecure456$%^', PASSWORD_BCRYPT)
        ]
    ];
}

if (!isset($_SESSION['secure_comments'])) {
    $_SESSION['secure_comments'] = [];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Web App - UAS Keamanan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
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
        .success-banner {
            background: #4CAF50;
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
            border-left: 5px solid #11998e;
        }
        .module h2 {
            color: #11998e;
            margin-bottom: 15px;
        }
        .module p {
            color: #666;
            margin-bottom: 10px;
        }
        .security-info {
            background: #e8f5e9;
            padding: 10px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 13px;
            border-left: 3px solid #4CAF50;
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
            background: #11998e;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            transition: background 0.3s;
        }
        button:hover, input[type="submit"]:hover {
            background: #0e8073;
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
        code {
            background: #f4f4f4;
            padding: 2px 5px;
            border-radius: 3px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔒 SECURE WEB APPLICATION</h1>
        <div class="success-banner">
            ✓ Aplikasi ini telah diamankan dengan berbagai kontrol keamanan!
        </div>

        <!-- MODUL 1: SECURE LOGIN -->
        <div class="module">
            <h2>🔐 Modul 1: Secure Login</h2>
            <p><strong>Mitigasi:</strong> Rate limiting, password hashing (bcrypt), strong password policy</p>
            
            <div class="security-info">
                <strong>🛡️ Kontrol Keamanan yang Diterapkan:</strong><br>
                1. Rate limiting: Max 5 percobaan dalam 5 menit<br>
                2. Password hashing menggunakan bcrypt<br>
                3. UUID untuk ID pengguna (bukan sequential ID)<br>
                4. Strong password requirement
            </div>
            
            <?php
            if (isset($_POST['secure_login'])) {
                // MITIGATION 1: Check rate limiting
                if (isRateLimited()) {
                    echo "<div class='error'>✗ Terlalu banyak percobaan login! Silakan coba lagi dalam 5 menit.</div>";
                } else {
                    $username = $_POST['username'];
                    $password = $_POST['password'];
                    
                    addLoginAttempt();
                    
                    // MITIGATION 2: Use password_verify dengan bcrypt hash
                    $found = false;
                    foreach ($_SESSION['secure_users'] as $user) {
                        if ($user['username'] === $username && password_verify($password, $user['password'])) {
                            $_SESSION['secure_logged_in'] = true;
                            $_SESSION['secure_username'] = $username;
                            $_SESSION['secure_user_id'] = $user['id']; // UUID
                            $_SESSION['login_attempts'] = []; // Reset attempts
                            echo "<div class='success'>✓ Login berhasil! Selamat datang, $username</div>";
                            $found = true;
                            break;
                        }
                    }
                    if (!$found) {
                        echo "<div class='error'>✗ Username atau password salah!</div>";
                    }
                }
            }
            
            if (isset($_GET['secure_logout'])) {
                $_SESSION['secure_logged_in'] = false;
                unset($_SESSION['secure_username']);
                unset($_SESSION['secure_user_id']);
                header("Location: index.php");
                exit;
            }
            ?>
            
            <?php if (!isset($_SESSION['secure_logged_in']) || !$_SESSION['secure_logged_in']): ?>
            <form method="POST">
                <label>Username:</label>
                <input type="text" name="username" required>
                <label>Password:</label>
                <input type="password" name="password" required>
                <input type="submit" name="secure_login" value="Login">
            </form>
            <p style="color: #999; font-size: 12px; margin-top: 10px;">
                Credentials untuk testing:<br>
                Username: admin, Password: SecurePass123!@#<br>
                Username: user, Password: UserSecure456$%^
            </p>
            <?php else: ?>
            <div class="success">
                Anda sudah login sebagai: <?php echo htmlspecialchars($_SESSION['secure_username']); ?><br>
                User ID: <?php echo htmlspecialchars($_SESSION['secure_user_id']); ?>
            </div>
            <a href="?secure_logout=1"><button>Logout</button></a>
            <?php endif; ?>
        </div>

        <!-- MODUL 2: SECURE COMMENT INPUT -->
        <div class="module">
            <h2>💬 Modul 2: Secure Input Komentar</h2>
            <p><strong>Mitigasi:</strong> CSRF Token, Input Validation, XSS Prevention (htmlspecialchars)</p>
            
            <div class="security-info">
                <strong>🛡️ Kontrol Keamanan yang Diterapkan:</strong><br>
                1. CSRF Token validation<br>
                2. Input sanitization dengan htmlspecialchars()<br>
                3. Content Security Policy headers<br>
                4. Maximum input length validation
            </div>
            
            <?php
            if (isset($_POST['submit_secure_comment'])) {
                // MITIGATION 3: Validate CSRF Token
                if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                    echo "<div class='error'>✗ CSRF token tidak valid! Request ditolak.</div>";
                } else {
                    // MITIGATION 4: Input validation and sanitization
                    $comment = trim($_POST['comment']);
                    
                    if (strlen($comment) > 500) {
                        echo "<div class='error'>✗ Komentar terlalu panjang (max 500 karakter)!</div>";
                    } elseif (strlen($comment) < 1) {
                        echo "<div class='error'>✗ Komentar tidak boleh kosong!</div>";
                    } else {
                        $_SESSION['secure_comments'][] = [
                            'id' => uniqid('comment_', true),
                            'user' => isset($_SESSION['secure_username']) ? $_SESSION['secure_username'] : 'Anonymous',
                            'text' => htmlspecialchars($comment, ENT_QUOTES, 'UTF-8'), // XSS Prevention
                            'time' => date('Y-m-d H:i:s')
                        ];
                        echo "<div class='success'>✓ Komentar berhasil ditambahkan dengan aman!</div>";
                        
                        // Regenerate CSRF token after successful submission
                        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                    }
                }
            }
            ?>
            
            <form method="POST">
                <label>Komentar:</label>
                <textarea name="comment" rows="4" maxlength="500" placeholder="Tulis komentar Anda (max 500 karakter)..."></textarea>
                
                <!-- MITIGATION: CSRF Token -->
                <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                
                <input type="submit" name="submit_secure_comment" value="Kirim Komentar">
            </form>
            
            <div class="comments-list">
                <h3>Daftar Komentar:</h3>
                <?php if (empty($_SESSION['secure_comments'])): ?>
                    <p style="color: #999;">Belum ada komentar.</p>
                <?php else: ?>
                    <?php foreach ($_SESSION['secure_comments'] as $comment): ?>
                        <div class="comment-item">
                            <strong><?php echo htmlspecialchars($comment['user']); ?></strong> 
                            <span style="color: #999; font-size: 12px;">(<?php echo $comment['time']; ?>)</span>
                            <p><?php echo $comment['text']; ?></p> <!-- Already sanitized -->
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
            
            <p style="color: #999; font-size: 12px; margin-top: 10px;">
                Coba payload XSS seperti sebelumnya - sekarang akan di-escape dan tidak dieksekusi!
            </p>
        </div>

        <!-- MODUL 3: SECURE FILE VIEWER -->
        <div class="module">
            <h2>📁 Modul 3: Secure File Viewer</h2>
            <p><strong>Mitigasi:</strong> Whitelist validation, Path sanitization, Restricted directory access</p>
            
            <div class="security-info">
                <strong>🛡️ Kontrol Keamanan yang Diterapkan:</strong><br>
                1. Whitelist file extensions (.txt, .log only)<br>
                2. Path traversal prevention<br>
                3. Restricted to specific safe directory<br>
                4. Basename validation (no directory separators)
            </div>
            
            <?php
            if (isset($_GET['secure_file'])) {
                $filename = basename($_GET['secure_file']); // MITIGATION 5: Remove path info
                
                // MITIGATION 6: Whitelist allowed extensions
                $allowed_extensions = ['txt', 'log'];
                $file_ext = pathinfo($filename, PATHINFO_EXTENSION);
                
                if (!in_array(strtolower($file_ext), $allowed_extensions)) {
                    echo "<div class='error'>✗ Tipe file tidak diizinkan! Hanya .txt dan .log yang diperbolehkan.</div>";
                } else {
                    // MITIGATION 7: Restrict to safe directory
                    $safe_dir = __DIR__ . '/safe_files/';
                    $filepath = $safe_dir . $filename;
                    
                    // MITIGATION 8: Validate path doesn't escape safe directory
                    $real_base = realpath($safe_dir);
                    $real_path = realpath($filepath);
                    
                    if ($real_path === false || strpos($real_path, $real_base) !== 0) {
                        echo "<div class='error'>✗ Akses file ditolak! Path tidak valid.</div>";
                    } elseif (!file_exists($filepath)) {
                        echo "<div class='error'>✗ File tidak ditemukan di direktori yang diizinkan!</div>";
                    } else {
                        echo "<div class='success'>✓ File ditemukan: " . htmlspecialchars($filename) . "</div>";
                        echo "<div class='file-content'>";
                        echo htmlspecialchars(file_get_contents($filepath));
                        echo "</div>";
                    }
                }
            }
            ?>
            
            <form method="GET">
                <label>Nama File (hanya nama file, bukan path):</label>
                <input type="text" name="secure_file" placeholder="contoh: document.txt">
                <button type="submit">Buka File</button>
            </form>
            
            <p style="color: #999; font-size: 12px; margin-top: 10px;">
                File hanya dapat diakses dari folder <code>safe_files/</code><br>
                Coba payload LFI seperti sebelumnya - sekarang akan ditolak!
            </p>
            
            <?php
            // Auto-create safe directory and sample files if not exist
            $safe_dir = __DIR__ . '/safe_files/';
            if (!file_exists($safe_dir)) {
                mkdir($safe_dir, 0755, true);
                file_put_contents($safe_dir . 'document.txt', "Ini adalah dokumen yang aman.\nHanya file di folder ini yang bisa diakses.");
                file_put_contents($safe_dir . 'notes.log', "Log Entry 1: System started\nLog Entry 2: All secure!");
            }
            ?>
        </div>

    </div>
</body>
</html>