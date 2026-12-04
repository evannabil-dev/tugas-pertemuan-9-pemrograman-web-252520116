<?php
include "koneksi.php";
$query = "SELECT * FROM mahasiswa ORDER BY nim ASC";
$result = mysqli_query($koneksi, $query);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <style>
        table { border-collapse: collapse; width: 80%; }
        th, td { border: 1px solid #333; padding: 6px; }
        th { background: #ddd; }
    </style>
</head>
<body>
    <h2>Daftar Mahasiswa</h2>
<table>
    <tr><th>No</th><th>NIM</th><th>Nama</th>
        <th>Jurusan</th><th>Angkatan</th></tr>
        <?php
$no = 1;
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $no++ . "</td>";
    echo "<td>" . htmlspecialchars($row["nim"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["nama"]) . "</td>";
    echo "<td>" . htmlspecialchars($row["jurusan"]) . "</td>";
    echo "<td>" . $row["angkatan"] . "</td>";
    echo "</tr>";
    }
    ?>
    </table>
    <p>Total: <?php echo mysqli_num_rows($result); ?> mahasiswa</p>
</body>
</html>

 
<?php
$query = "SELECT * FROM matakuliah ORDER BY kode_mk ASC";
$result = mysqli_query($koneksi, $query);
?>


<?php
$query = "SELECT * FROM matakuliah ORDER BY kode_mk ASC";
$result = mysqli_query($koneksi, $query);
?>

<h2>DAFTAR DATA MATA KULIAH</h2>

<table>
    <tr>
        <th>No</th>
        <th>Kode MK</th>
        <th>Nama Mata Kuliah</th>
        <th>SKS</th>
        <th>Semester</th>
        <th>Jenis</th>
        <th>Dosen Pengampu</th>
    </tr>

    <?php
    $no = 1;
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $no++ . "</td>";
        echo "<td>" . htmlspecialchars($row["kode_mk"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["nama_mk"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["sks"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["semester"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["jenis"]) . "</td>";
        echo "<td>" . htmlspecialchars($row["dosen_pengampu"]) . "</td>";
        echo "</tr>";
    }
    ?>
</table>
<?php
    $query_sks = "SELECT SUM(sks) AS total_sks FROM matakuliah";
    $result_sks = mysqli_query($koneksi, $query_sks);
    $data_sks = mysqli_fetch_assoc($result_sks);
    ?>

    <p>
        Total Seluruh SKS:
        <?php echo $data_sks["total_sks"] ?? 0; ?> SKS
    </p>

<p>Total: <?php echo mysqli_num_rows($result); ?> mata kuliah</p>
