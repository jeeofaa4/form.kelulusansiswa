<!DOCTYPE html>
<html>
<head>
    <title>Hasil Kelulusan</title>
</head>
<body bgcolor="#E6F2FF">

<?php
if (isset($_POST['proses'])) {

    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];

    $indo = $_POST['indo'];
    $inggris = $_POST['inggris'];
    $mtk = $_POST['mtk'];
    $ipas = $_POST['ipas'];
    $komputer = $_POST['komputer'];

    $rata = ($indo + $inggris + $mtk + $ipas + $komputer) / 5;

    if (
        $rata > 75 &&
        $indo >= 75 &&
        $inggris >= 75 &&
        $mtk >= 75 &&
        $ipas >= 75 &&
        $komputer >= 75
    ) {
        $status = "<span style='color:green; font-weight:bold'>LULUS</span>";
    } else {
        $status = "<span style='color:red; font-weight:bold'>TIDAK LULUS</span>";
    }

    echo "<h2 style='color:plum'>Hasil Kelulusan</h2>";
    echo "Nama: $nama <br>";
    echo "NISN: $nisn <br>";
    echo "Bahasa Indonesia: $indo <br>";
    echo "Bahasa Inggris: $inggris <br>";
    echo "Matematika: $mtk <br>";
    echo "IPAS: $ipas <br>";
    echo "Dasar Komputer: $komputer <br>";
    echo "Rata-rata: $rata <br>";
    echo "Status: <b>$status</b>";

    echo "<br><a href='formlulus.html'>Kembali ke Form</a>";
} else {
    echo "<p>Silakan isi form terlebih dahulu di <a href='formkelulusan.html'>Form Kelulusan</a>.</p>";
}
?>

</body>
</html>