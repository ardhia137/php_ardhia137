<?php
$koneksi = new mysqli("localhost", "root", "root", "testdb");

if ($koneksi->connect_error) {
    die("Koneksi gagal: " . $koneksi->connect_error);
}
$search = "";
if (isset($_GET['search'])) {
    $search = $_GET['search'];
}
$sql = "SELECT hobi, COUNT(DISTINCT person_id) as jumlah 
        FROM hobi";

if ($search != "") {
    $sql .= " WHERE hobi LIKE '%$search%'";
}
$sql .= " GROUP BY hobi";
$result = mysqli_query($koneksi, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Laporan Hobi</title>
</head>
<body>
    <h2>Laporan Hobi</h2>

    <form method="get">
        <input type="text" name="search" placeholder="Cari hobi..." value="<?php echo $search; ?>">
        <button type="submit">Cari</button>
    </form>

    <br>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>Hobi</th>
            <th>Jumlah Person</th>
        </tr>
        <?php
        if (mysqli_num_rows($result) > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                echo "<tr>";
                echo "<td>" . $row['hobi'] . "</td>";
                echo "<td>" . $row['jumlah'] . "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='2'>Data tidak ada</td></tr>";
        }
        ?>
    </table>
</body>
</html>
