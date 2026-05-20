<?php
$dir = "uploads/";

if (isset($_GET['delete'])) {
    $file_to_delete = $dir . basename($_GET['delete']);
    if (file_exists($file_to_delete)) {
        unlink($file_to_delete);
        echo "<script>alert('Berkas sukses dihapus dari katalog!'); window.location='files.php';</script>";
    } else {
        echo "<script>alert('Berkas tidak ditemukan.'); window.location='files.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Catalog</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#141414] text-white font-sans min-h-screen flex flex-col justify-between">

    <header class="p-6 bg-gradient-to-b from-black/80 to-transparent flex justify-between items-center sticky top-0 z-50 backdrop-blur-md">
        <div class="flex items-center space-x-6">
            <h1 class="text-red-600 text-3xl font-extrabold tracking-wider uppercase cursor-pointer" onclick="window.location='dashboard.php'">BERKAS FILE</h1>
            <span class="text-sm font-semibold hidden md:inline text-neutral-300">Daftar Berkas Terunggah</span>
        </div>
        <a href="dashboard.php" class="border border-neutral-600 hover:bg-neutral-900 text-white font-medium px-4 py-2 rounded text-sm transition-all">
            « Menu Utama
        </a>
    </header>

    <main class="flex-grow px-6 md:px-12 py-8">
        <h2 class="text-2xl font-bold mb-6 tracking-wide text-neutral-200">Katalog Gambar Kamu</h2>
        
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-4">
            <?php
            if (is_dir($dir)) {
                $files = scandir($dir);
                $file_count = 0;
                foreach ($files as $file) {
                    if ($file != '.' && $file != '..') {
                        $file_count++;
                        $file_path = $dir . $file;
                        ?>
                        <div class="bg-neutral-900 rounded-md overflow-hidden shadow-lg group relative border border-neutral-800 transition-all duration-300 hover:scale-105 hover:border-neutral-700">
                            <div class="aspect-[2/3] w-full bg-neutral-950 flex items-center justify-center overflow-hidden relative">
                                <?php if(getimagesize($file_path)): ?>
                                    <img src="<?php echo $file_path; ?>" alt="Media" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="text-center p-4">
                                        <span class="text-xs text-red-500 font-mono block break-all"><?php echo htmlspecialchars($file); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <div class="p-3 bg-neutral-900 border-t border-neutral-800">
                                <p class="text-xs font-medium truncate text-neutral-300 mb-2" title="<?php echo htmlspecialchars($file); ?>">
                                    <?php echo htmlspecialchars($file); ?>
                                </p>
                                <div class="flex justify-between items-center text-xs">
                                    <a href="<?php echo $file_path; ?>" download class="text-emerald-400 hover:text-emerald-300 font-bold tracking-wider uppercase">Unduh</a>
                                    <a href="files.php?delete=<?php echo urlencode($file); ?>" onclick="return confirm('Hapus file ini dari katalog?')" class="text-red-500 hover:text-red-400 font-bold tracking-wider uppercase">Hapus</a>
                                </div>
                            </div>
                        </div>
                        <?php
                    }
                }
                if ($file_count == 0) {
                    echo "<div class='col-span-full text-center py-20 text-neutral-500 text-sm'>Belum ada media yang ditambahkan ke katalog.</div>";
                }
            }
            ?>
        </div>
    </main>

    <footer class="p-6 text-center text-xs text-neutral-600 border-t border-neutral-900 mt-12">
        &copy; 2026 File Catalog Assignment. All Rights Reserved.
    </footer>

</body>
</html>