<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Upload Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#141414] text-white font-sans min-h-screen flex flex-col justify-between">

    <header class="p-6 bg-gradient-to-b from-black/80 to-transparent flex justify-between items-center">
        <h1 class="text-red-600 text-3xl font-extrabold tracking-wider uppercase">File Upload Dashboard</h1>
        <span class="text-sm font-semibold text-neutral-400">Assignment Mode</span>
    </header>

    <main class="flex-grow flex flex-col items-center justify-center px-4">
        <h2 class="text-3xl md:text-5xl font-medium mb-10 tracking-wide text-center">Pilih Menu Manajemen File</h2>
        
        <div class="flex flex-wrap justify-center gap-8 md:gap-12 max-w-4xl">
            
            <a href="index.html" class="flex flex-col items-center group cursor-pointer">
                <div class="w-28 h-28 md:w-36 md:h-36 bg-blue-600 rounded-md flex items-center justify-center border-2 border-transparent group-hover:border-white transition-all duration-200 shadow-lg group-hover:scale-105">
                    <svg class="w-12 md:w-16 h-12 md:h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                </div>
                <span class="mt-4 text-neutral-400 group-hover:text-white font-medium text-sm md:text-base transition-colors">Unggah Media</span>
            </a>

            <a href="files.php" class="flex flex-col items-center group cursor-pointer">
                <div class="w-28 h-28 md:w-36 md:h-36 bg-red-600 rounded-md flex items-center justify-center border-2 border-transparent group-hover:border-white transition-all duration-200 shadow-lg group-hover:scale-105">
                    <svg class="w-12 md:w-16 h-12 md:h-16 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path></svg>
                </div>
                <span class="mt-4 text-neutral-400 group-hover:text-white font-medium text-sm md:text-base transition-colors">Katalog & Aksi</span>
            </a>
        </div>

        <button onclick="alert('Keluar dari simulasi.')" class="mt-14 border border-neutral-600 text-neutral-500 hover:text-white hover:border-white px-6 py-2 tracking-widest uppercase text-sm font-medium transition-all duration-200">
            Keluar Proyek
        </button>
    </main>

    <footer class="p-6 text-center text-xs text-neutral-600 border-t border-neutral-900">
        &copy; 2026 Upload File Grid System. All Rights Reserved.
    </footer>

</body>
</html>