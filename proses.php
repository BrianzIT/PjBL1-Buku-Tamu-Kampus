
<?php
include "koneksi.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nama = $_POST["nama"];
    $email = $_POST["email"];
    $pesan = $_POST["pesan"];

    $stmt = mysqli_prepare($koneksi,
        "INSERT INTO buku_tamu (nama, email, pesan)
         VALUES (?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "sss", $nama, $email, $pesan
    );

    if (mysqli_stmt_execute($stmt)) {
        echo '
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">
    <title>Berhasil!</title>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.9.3/dist/confetti.browser.min.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;

            background: linear-gradient(
                -45deg,
                #140407,
                #450a0a,
                #991b1b,
                #210714
            );

            background-size: 400% 400%;
            animation: backgroundMove 8s ease infinite;
        }

        @keyframes backgroundMove {
            0%, 100% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
        }

        /* ANIMASI POPUP DRAMATIS */

        @keyframes dramatic {
            0% {
                transform: scale(0.2) rotate(-15deg);
                opacity: 0;
            }

            60% {
                transform: scale(1.15) rotate(3deg);
                opacity: 1;
            }

            80% {
                transform: scale(0.95);
            }

            100% {
                transform: scale(1);
                opacity: 1;
            }
        }

        /* POPUP PUTIH */

        .dramatic-popup {
            animation: dramatic 0.9s ease both !important;

            background: #ffffff !important;
            border: 2px solid #fca5a5 !important;
            border-radius: 28px !important;

            box-shadow:
                0 0 60px rgba(239, 68, 68, 0.6),
                0 0 110px rgba(220, 38, 38, 0.3)
                !important;
        }

        .swal2-title {
            font-size: 34px !important;
            font-weight: 900 !important;
            letter-spacing: 2px;
            color: #333333 !important;
        }

        .swal2-html-container {
            color: #444444 !important;
            line-height: 1.8 !important;
        }

        /* TOMBOL MERAH */

        .swal2-confirm {
            border-radius: 12px !important;
            padding: 14px 30px !important;

            background: linear-gradient(
                135deg,
                #ef4444,
                #991b1b
            ) !important;

            color: white !important;
            font-weight: bold !important;

            box-shadow:
                0 5px 25px rgba(220, 38, 38, 0.5)
                !important;

            transition: 0.3s !important;
        }

        .swal2-confirm:hover {
            transform: translateY(-3px);

            box-shadow:
                0 9px 35px rgba(239, 68, 68, 0.7)
                !important;
        }

        /* PROGRESS BAR MERAH */

        .swal2-timer-progress-bar {
            background: #ef4444 !important;
        }

        @media (prefers-reduced-motion: reduce) {
            body, .dramatic-popup {
                animation: none !important;
            }
        }
    </style>
</head>

<body>

<script>
    const celebration = confetti.create(null, {
        resize: true,
        useWorker: true,
        disableForReducedMotion: true
    });

    const colors = [
        "#EF4444",
        "#DC2626",
        "#FFD700",
        "#FFFFFF",
        "#FF4081",
        "#00E5FF",
        "#7C4DFF",
        "#00E676"
    ];

    let fireworks;
    let active = false;
    let end;

    Swal.fire({
        icon: "success",

        // Centang tetap hijau
        iconColor: "#65c466",

        title: "BERHASIL!",

        html: "Data buku tamu berhasil disimpan.<br><br><b>Terima kasih telah mengisi buku tamu!</b>",

        confirmButtonText: "Kembali ke Form",

        background: "#ffffff",
        color: "#333333",

        width: 520,
        padding: "30px",

        timer: 7000,
        timerProgressBar: true,
        allowOutsideClick: false,

        customClass: {
            popup: "dramatic-popup"
        },

        showClass: {
            popup: "dramatic-popup"
        },

        didOpen: () => {
            active = true;
            end = Date.now() + 5500;

            /* LEDAKAN CONFETTI PEMBUKA */

            celebration({
                particleCount: 300,
                spread: 160,
                startVelocity: 60,
                origin: { y: 0.6 },
                colors: colors,
                zIndex: 9999
            });

            /* MERIAM CONFETTI KIRI DAN KANAN */

            function cannon() {
                if (!active || Date.now() >= end) {
                    return;
                }

                celebration({
                    particleCount: 6,
                    angle: 60,
                    spread: 65,
                    origin: { x: 0, y: 0.7 },
                    colors: colors,
                    zIndex: 9999
                });

                celebration({
                    particleCount: 6,
                    angle: 120,
                    spread: 65,
                    origin: { x: 1, y: 0.7 },
                    colors: colors,
                    zIndex: 9999
                });

                requestAnimationFrame(cannon);
            }

            cannon();

            /* KEMBANG API WARNA-WARNI */

            fireworks = setInterval(() => {
                if (!active || Date.now() >= end) {
                    clearInterval(fireworks);
                    return;
                }

                celebration({
                    particleCount: 90,
                    startVelocity: 40,
                    spread: 360,
                    ticks: 100,

                    origin: {
                        x: Math.random(),
                        y: Math.random() * 0.6
                    },

                    colors: colors,
                    zIndex: 9999
                });

            }, 450);
        },

        willClose: () => {
            active = false;
            clearInterval(fireworks);
            celebration.reset();
        }

    }).then(() => {
        window.location.href = "tambahdata.php";
    });
</script>

</body>
</html>';
    } else {
        echo "Data gagal disimpan.";
    }

    mysqli_stmt_close($stmt);
}
?>
