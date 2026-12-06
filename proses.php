<?php
include 'db.php';

if (isset($_POST['hantar'])) {
    $name = mysqli_real_escape_string($conn, $_POST['name']);
    $matricId = mysqli_real_escape_string($conn, $_POST['matricId']);
    $class = mysqli_real_escape_string($conn, $_POST['class']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    // Masukkan data ke dalam database MySQL
    $sql = "INSERT INTO pelajar (name, matricId, class, course) VALUES ('$name', '$matricId', '$class', '$course')";
    
    if (mysqli_query($conn, $sql)) {
        // Ambil ID terakhir yang dimasukkan untuk dipaparkan
        $last_id = mysqli_insert_id($conn);
        header("Location: papar.php?id=" . $last_id);
        exit();
    } else {
        echo "Ralat: " . mysqli_error($conn);
    }
}
?>