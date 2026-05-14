<?php

session_start();
require 'koneksi.php';
if (!isset($_SESSION['nama'])) {

    header("Location: auth.php");
    exit();
}
if (
    isset($_GET['hapus']) &&
    $_SESSION['nama'] == 'admin'
) {
    $id = $_GET['hapus'];
    $stmt = $conn->prepare(
        "DELETE FROM users WHERE id = ?"
    );
    $stmt->bind_param("i", $id);
    $stmt->execute();
    header("Location: dashboard.php");
    exit();
}

?>
<!DOCTYPE html>
<html>

<head>
    <title>Dashboard</title>
</head>

<body>
    <h2>
        Selamat Datang,
        <?= htmlspecialchars($_SESSION['nama']) ?>
    </h2>
    <a href="logout.php">
        <button>Logout</button>
    </a>
    <hr>

    <?php if ($_SESSION['nama'] == 'admin'): ?>
        <h3>Manajemen User</h3>
        <table border="1" cellpadding="10">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Aksi</th>
            </tr>
            <?php
            $result = $conn->query(
                "SELECT id, nama FROM users"
            );
            while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td>
                        <?= $row['id'] ?>
                    </td>
                    <td>
                        <?= $row['nama'] ?>
                    </td>
                    <td>
                        <a href="edit.php?id=<?= $row['id'] ?>">
                            <button>Edit</button>
                        </a>
                        <a href="dashboard.php?hapus=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus user ini?')">
                            <button>Hapus</button>
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php endif; ?>
</body>

</html>