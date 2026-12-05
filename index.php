<?php
session_start();

if (isset($_POST['hantar'])) {
    $_SESSION['name'] = $_POST['name'];
    $_SESSION['matricId'] = $_POST['matricId'];
    $_SESSION['class'] = $_POST['class'];
    $_SESSION['course'] = $_POST['course'];
    $submitted = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BIODATA MK_1</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <?php if (isset($submitted)): ?>
            <h2>Maklumat Biodata Pelajar</h2>
            <p><strong>Nama:</strong> <?php echo htmlspecialchars($_SESSION['name']); ?></p>
            <p><strong>No.Matrik:</strong> <?php echo htmlspecialchars($_SESSION['matricId']); ?></p>
            <p><strong>Kelas:</strong> <?php echo htmlspecialchars($_SESSION['class']); ?></p>
            <p><strong>Kursus:</strong> <?php echo htmlspecialchars($_SESSION['course']); ?></p>
            <br>
            <a href="index.php">Isi Semula</a>
        <?php else: ?>
            <h1>Borang Biodata Pelajar</h1>
            <p>Sila isi borang dengan maklumat yang diperlukan</p>
            <hr>

            <form action="index.php" method="POST">
                <input type="text" name="name" placeholder="Nama" required><br>
                <input type="text" name="matricId" placeholder="No.Matrik" required><br>
                <input type="text" name="class" placeholder="Kelas" required><br>
                <input type="text" name="course" placeholder="Kursus" required><br>
                <input type="submit" name="hantar" value="Hantar">
            </form>
        <?php endif; ?>
    </div>
</body>
</html>