<?php

require_once "koneksi.php";

// Memeriksa apakah formulir dikirim menggunakan POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['daftar'])) {

    // Mengambil data dari formulir
    $nama = trim($_POST['nama'] ?? '');
    $alamat = trim($_POST['alamat'] ?? '');
    $jk = $_POST['jenis_kelamin'] ?? '';
    $agama = $_POST['agama'] ?? '';
    $sekolah = trim($_POST['sekolah_asal'] ?? '');

    // Validasi data
    if (
        $nama == '' ||
        $alamat == '' ||
        $jk == '' ||
        $agama == '' ||
        $sekolah == ''
    ) {
        die("Semua data wajib diisi!");
    }

    // Menyimpan data menggunakan prepared statement
    $sql = "INSERT INTO calon_siswa
            (nama, alamat, jenis_kelamin, agama, sekolah_asal)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param(
        $stmt,
        "sssss",
        $nama,
        $alamat,
        $jk,
        $agama,
        $sekolah
    );

    // Mengeksekusi query
    if (mysqli_stmt_execute($stmt)) {

        // Jika berhasil, kembali ke halaman formulir
        mysqli_stmt_close($stmt);

        header("Location: Form-daftar.php?status=sukses");
        exit();

    } else {

        mysqli_stmt_close($stmt);

        header("Location: Form-daftar.php?status=gagal");
        exit();
    }

} else {

    die("Akses dilarang...");

}

?>