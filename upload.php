<?php
$target_dir = "uploads/";
if (!file_exists($target_dir)) {
    mkdir($target_dir, 0777, true);
}

$target_file = $target_dir . basename($_FILES["fileToUpload"]["name"]);
$uploadOk = 1;
$fileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

// 1. Periksa apakah berkas benar-benar gambar asli (Cek isi/MIME file)
if(isset($_POST["submit"])) {
    $check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
    if($check !== false) {
        $uploadOk = 1;
    } else {
        echo "<style>body{background-color:#141414;color:white;font-family:sans-serif;padding:40px;text-align:center;} a{color:#dc2626;text-decoration:none;font-weight:bold;}</style>";
        echo "<h2>Format ditolak: Berkas bukan merupakan gambar asli.</h2><br>";
        echo "<a href='index.html'>« Kembali</a>";
        $uploadOk = 0;
    }
}

// 2. Periksa apakah berkas sudah ada
if ($uploadOk != 0 && file_exists($target_file)) {
    echo "<style>body{background-color:#141414;color:white;font-family:sans-serif;padding:40px;text-align:center;} a{color:#dc2626;text-decoration:none;font-weight:bold;}</style>";
    echo "<h2>Maaf, berkas sudah ada di katalog.</h2><br>";
    echo "<a href='index.html'>« Kembali</a>";
    $uploadOk = 0;
}

// 3. Periksa ukuran berkas (Maksimal 500KB)
if ($uploadOk != 0 && $_FILES["fileToUpload"]["size"] > 500000) {
    echo "<style>body{background-color:#141414;color:white;font-family:sans-serif;padding:40px;text-align:center;} a{color:#dc2626;text-decoration:none;font-weight:bold;}</style>";
    echo "<h2>Maaf, berkas Anda terlalu besar (Maks. 500KB).</h2><br>";
    echo "<a href='index.html'>« Kembali</a>";
    $uploadOk = 0;
}

// 4. Hanya izinkan format gambar tertentu (Cek Ekstensi)
if($uploadOk != 0 && $fileType != "jpg" && $fileType != "png" && $fileType != "jpeg" && $fileType != "gif" ) {
    echo "<style>body{background-color:#141414;color:white;font-family:sans-serif;padding:40px;text-align:center;} a{color:#dc2626;text-decoration:none;font-weight:bold;}</style>";
    echo "<h2>Maaf, hanya berkas JPG, JPEG, PNG & GIF yang diperbolehkan.</h2><br>";
    echo "<a href='index.html'>« Kembali</a>";
    $uploadOk = 0;
}

// Proses pemindahan file jika lolos semua validasi
if ($uploadOk == 0) {
    // Pesan jika gagal validasi (sudah ditangani di atas per kategori)
} else {
    if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
        echo "<style>body{background-color:#141414;color:white;font-family:sans-serif;padding:40px;text-align:center;} a{color:#dc2626;text-decoration:none;font-weight:bold;margin:0 10px;}</style>";
        echo "<h2>Sukses! Berkas ". htmlspecialchars(basename($_FILES["fileToUpload"]["name"])). " telah ditambahkan ke katalog.</h2><br>";
        echo "<a href='index.html'>« Unggah Lagi</a> | <a href='files.php'>Buka Katalog »</a>";
    } else {
        echo "<style>body{background-color:#141414;color:white;font-family:sans-serif;padding:40px;text-align:center;} a{color:#dc2626;text-decoration:none;font-weight:bold;}</style>";
        echo "<h2>Maaf, terjadi kesalahan internal saat mengunggah berkas Anda.</h2><br>";
        echo "<a href='index.html'>« Kembali</a>";
    }
}
?>