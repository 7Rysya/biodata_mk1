<?php
session_start();

if (!isset($_SESSION['name'])) {
    echo "Tiada data ditemui. Sila isi borang dahulu <a href='index.php'>di sini</a>.";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paparan Biodata</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Maklumat Biodata Pelajar</h2>

        <p><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['name']); ?></p>
        <p><strong>No.Matrik:</strong> <?php echo htmlspecialchars($_SESSION['matricId']); ?></p>
        <p><strong>Kelas:</strong> <?php echo htmlspecialchars($_SESSION['class']); ?></p>
        <p><strong>Kursus:</strong> <?php echo htmlspecialchars($_SESSION['course']); ?></p>
        <br>

        <a href="index.php">Isi Semula</a>
    </div>
</body>
</html>