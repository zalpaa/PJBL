<?php
session_start()
include "koneksi.php";

if(!isset($_SESSION['id_user'])) {
    header("location:login.php?");
    exit;
}


$user_id = 1;

$sql = "SELECT t.*, c.category FROM todo t
JOIN category c ON t.id_category = c.id_category
WHERE t.id_user = '$user_id'"; 

$query = mysqli_query($koneksi, $sql);

?>
<!DOCTYPE html>
<html>
<head>
    <title>To Do List</title>
</head>
<body>

<h1>To Do List</h1>
<a href="tambah.php">Tambah Tugas</a><br>
<a href="logout.php">Logout</a><br><br>


<table border="1">
    <tr>
        <th>Judul</th>
        <th>Deskripsi</th>
        <th>Kategori</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    <?php while($todo = mysqli_fetch_assoc($query)) { ?>
    <tr>
        <td><?= $todo['title'] ?></td>
        <td><?= $todo['description'] ?></td>
        <td><?= $todo['category'] ?></td>
        <td><?= $todo['status'] ?></td>
        <td>
            <a href="edit.php?id_todo=<?= $todo['id_todo'] ?>">Edit</a> 
            <a href="hapus.php?id_todo=<?= $todo['id_todo'] ?>">Hapus</a>
        </td>
    </tr>
    <?php } ?>

</table>

</body>
</html>
