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
        <h1>Borang Biodata Pelajar</h1>
        <p>Sila isi borang dengan maklumat yang diperlukan</p>
        <hr>

        <form action="proses.php" method="POST">
            <input type="text" name="name" placeholder="Nama" required><br>
            <input type="text" name="matricId" placeholder="No.Matrik" required><br>
            <input type="text" name="class" placeholder="Kelas" required><br>
            <input type="text" name="course" placeholder="Kursus" required><br>
            
            <input type="submit" name="hantar" value="Hantar">
        </form>
    </div>
</body>
</html>