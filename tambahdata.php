
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Kampus</title>
    <link rel="stylesheet" href="style.css?v=2">
</head>
<body>

    <div class="orb orb-one"></div>
    <div class="orb orb-two"></div>

    <main class="container">

        <div class="header">
            <div class="logo">
                <svg width="32" height="32" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor" stroke-width="1.6">
                    <rect x="5" y="3" width="15" height="18" rx="3"/>
                    <path d="M3 7h4M3 12h4M3 17h4M10 8h6M10 12h6M10 16h4"/>
                </svg>
            </div>

            <span class="subtitle">DIGITAL GUESTBOOK</span>

            <h1>Buku Tamu Kampus</h1>

            <p>Selamat datang! Tinggalkan pesan dan kesan Anda.</p>
        </div>

        <form action="proses.php" method="post">

            <div class="form-group">
                <label for="nama">Nama Lengkap</label>
                <input type="text" id="nama" name="nama"
                    placeholder="Masukkan nama Anda"
                    maxlength="80" required>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email</label>
                <input type="email" id="email" name="email"
                    placeholder="nama@email.com"
                    maxlength="120" required>
            </div>

            <div class="form-group">
                <label for="pesan">Pesan</label>
                <textarea id="pesan" name="pesan"
                    rows="5" maxlength="500"
                    placeholder="Tuliskan pesan Anda di sini..."
                    required></textarea>

                <div class="counter">
                    <span id="jumlah">0</span> / 500 karakter
                </div>
            </div>

            <button type="submit" id="kirim">
                Kirim Pesan &nbsp; ➤
            </button>

        </form>

        <div class="info">
            ◈ Data akan disimpan ke database
        </div>

    </main>

    <footer>
        BUKU TAMU KAMPUS &bull; 2026
    </footer>

    <script>
        const pesan = document.getElementById("pesan");
        const jumlah = document.getElementById("jumlah");

        pesan.addEventListener("input", function () {
            jumlah.textContent = pesan.value.length;
        });

        document.querySelector("form")
            .addEventListener("submit", function () {
                const tombol = document.getElementById("kirim");
                tombol.innerHTML = "Menyimpan data...";
                tombol.disabled = true;
            });
    </script>

</body>
</html>
