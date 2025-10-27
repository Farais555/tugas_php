<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $nilai = $_POST["nilai"];

    // Struktur kendali
    if ($nilai > 100) {
        $status = "Bagaimana Mungkin...";
    } elseif ($nilai > 70) {
        $status = "Lulus";
    } else {
        $status = "Remedial";
    }


    // Tampilkan hasil
    echo "<h2>Hasil Ujian</h2>";
    echo "Nama: $nama<br>";
    echo "Email: $email<br>";
    echo "Nilai: $nilai<br>";
    echo "Status: <strong>$status</strong>";
} else {
    echo "Form belum dikirim.";
}
?>