<?php
session_start();
require 'koneksi.php';
if (
    !isset($_SESSION['nama']) ||
    $_SESSION['nama'] != 'admin'
) {
    header("Location: dashboard.php");
    exit();
}
if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}
$id = $_GET['id'];
$stmt = $conn->prepare(
    "SELECT * FROM users WHERE id = ?"
);
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result(
    $db_id,
    $db_nama,
    $db_password
);

if ($stmt->fetch()) {
    $user = [
        'id' => $db_id,
        'nama' => $db_nama,
        'password' => $db_password
    ];
} else {
    header("Location: dashboard.php");
    exit();
}
if (isset($_POST['update'])) {
    $stmt->close();

    $nama = trim($_POST['nama']);
    $password = $_POST['password'];

    $hashed_password = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    $stmt = $conn->prepare(
        "UPDATE users
         SET nama = ?, password = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "ssi",
        $nama,
        $hashed_password,
        $id
    );

    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Edit Data Pengguna</title>
</head>

<body>
    <h1>Edit Data Pengguna</h1>
    <form method="POST">
        <label>Nama Pengguna:</label>
        <br>
        <input type="text" name="nama" value="<?= htmlspecialchars($user['nama']) ?>" required>
        <br><br>
        <label>Password Baru:</label>
        <br>
        <input type="password" name="password" placeholder="Masukkan password baru" required>
        <br><br>
        <button type="submit" name="update">
            Simpan Perubahan
        </button>
        <br><br>
        <a href="dashboard.php">
            <button type="button">
                Batal
            </button>
        </a>
    </form>
</body>

</html>