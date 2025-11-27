<?php
include "koneksi.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="proses_tambah.php" method="GET">
        <label for="judul">Judul</label>
        <input type="text" name="judul" id="judul" required><br><br>

        <label for="description">Deskripsi</label>
        <input type="text" name="description" id="description"><br><br>


      <text>Kategory</text> <select name="category" id="category">
            <option value="">Work</option>
            <option value="">Personal</option>
            <option value="">Other</option>
        </select><br><br>

           <text>Status</text>  <select name="status" id="status">
                <option value="">Pending</option>
                <option value="">Done</option>
            </select>
            <input type="submit" value="submit">
    </form>
</body>
</html>