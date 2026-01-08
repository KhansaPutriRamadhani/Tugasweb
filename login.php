<?php
    session_start();
    include 'conn.php';

    // Perbaikan: Cek apakah tombol login sudah ditekan
    if (isset($_POST['login'])) {
        $username = mysqli_real_escape_string($koneksi, $_POST['username']);
        $password = mysqli_real_escape_string($koneksi, $_POST['password']);

        $sql = "SELECT * FROM user WHERE username='$username' AND password='$password'";
        $query = mysqli_query($koneksi, $sql);

        if (!$query) {
            die("Query error: " . mysqli_error($koneksi));
        }

        $cek  = mysqli_num_rows($query);
        
        if ($cek > 0) {
            $data = mysqli_fetch_assoc($query);
            $_SESSION['login'] = true;
            $_SESSION['username'] = $data['username'];
            header("location:dashboard.php");
            exit; // Penting untuk menghentikan script setelah redirect
        } else {
            $error = true; // Set variabel error untuk ditampilkan di bawah
        }
    }
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Login</title>
        <style>
            .box { max-width: 400px; margin: 50px auto; padding: 30px; border: 1px solid #ccc; border-radius: 10px; }
            .box input { width: 100%; padding: 12px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
            .error-msg { background: #ffcccc; color: #cc0000; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: center; }
        </style>
    </head>
    <body>
        <section class="container">
            <div class="box">
                <h2 style="text-align: center;">Login Verifikasi</h2>
                
                <?php if(isset($error)): ?>
                    <div class="error-msg">
                        Username atau Password Salah!
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <label>Username:</label>
                    <input type="text" name="username" placeholder="Masukkan Username" required autofocus>
                    
                    <label>Password:</label>
                    <input type="password" name="password" placeholder="Masukkan Password" required>
                    
                    <button type="submit" name="login" style="width:100%; cursor: pointer; font-weight: bold; margin-top: 10px; padding: 10px;">
                        MASUK
                    </button>
                </form>
            </div>
        </section>
    </body>
</html>