<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulir Pendaftaran Siswa Baru | SMK Coding</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="container">
        <h1>Form Pendaftaran</h1>
        <p class="subtitle">Silakan isi data calon siswa dengan benar.</p>

        <form action="proses-pendaftaran-2.php" method="POST">

            <label>Nama Lengkap</label>
            <input type="text" name="nama">

            <label>Alamat</label>
            <textarea name="alamat"></textarea>

            <label>Jenis Kelamin</label>
            <div class="radio-group">
                <label>
                    <input type="radio" name="jenis_kelamin" value="Laki-laki">
                    Laki-laki
                </label>

                <label>
                    <input type="radio" name="jenis_kelamin" value="Perempuan">
                    Perempuan
                </label>
            </div>

            <label>Agama</label>
            <select name="agama">
                <option value="">Pilih Agama</option>
                <option value="Islam">Islam</option>
                <option value="Kristen">Kristen</option>
                <option value="Katolik">Katolik</option>
                <option value="Hindu">Hindu</option>
                <option value="Buddha">Buddha</option>
                <option value="Konghucu">Konghucu</option>
            </select>

            <label>Sekolah Asal</label>
            <input type="text" name="sekolah_asal">

            <input type="submit" name="daftar" value="Daftar">

        </form>
    </div>

</body>
</html>