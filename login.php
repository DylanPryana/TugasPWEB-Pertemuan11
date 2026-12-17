<?php
include("config.php");
$judul = "Login";
$root = "";

// kalau udah login langsung ke dashboard masing-masing
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: admin/index.php");
    } else {
        header("Location: siswa/dashboard.php");
    }
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = mysqli_prepare($db, "SELECT * FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $akun = mysqli_fetch_assoc($hasil);

    // cocokin password sama hash di database
    if ($akun && password_verify($pass, $akun['password'])) {
        $_SESSION['user_id'] = $akun['id'];
        $_SESSION['nama'] = $akun['nama'];
        $_SESSION['role'] = $akun['role'];

        if ($akun['role'] == 'admin') {
            header("Location: admin/index.php");
        } else {
            header("Location: siswa/dashboard.php");
        }
        exit;
    } else {
        $error = "Email atau password salah!";
    }
}

include("includes/header.php");
?>

<div class="card form-box">
    <div class="card-body p-4">
        <h4 class="mb-1">Login</h4>
        <p class="text-muted small">Masuk sebagai calon siswa atau admin.</p>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'daftar-sukses'): ?>
            <div class="alert alert-success py-2">Registrasi berhasil! Silakan login.</div>
        <?php endif; ?>

        <?php if ($error != ""): ?>
            <div class="alert alert-danger py-2"><?php echo $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo aman($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
        </form>

        <p class="text-center small mt-3 mb-0">Belum punya akun? <a href="register.php">Daftar di sini</a></p>
    </div>
</div>

<?php include("includes/footer.php"); ?>
