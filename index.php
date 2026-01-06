<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Belajar API PHP</title>
    <style>
        :root {
            --lavender-main: #E6E6FA; /* Dasar Lavender */
            --lavender-deep: #D8BFD8; /* Thistle / Lavender agak gelap */
            --iphone-purple: #BDB5D5; /* Ungu khas iPhone */
            --text-dark: #4A4A4A;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            background-color: var(--lavender-main);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            color: var(--text-dark);
        }

        .container {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px); /* Efek kaca iPhone */
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 380px;
            border: 1px solid white;
        }

        h1 { text-align: center; font-weight: 500; font-size: 1.5rem; margin-bottom: 25px; }

        label { display: block; margin-bottom: 5px; font-size: 0.9rem; font-weight: 600; }

        input, textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 12px;
            box-sizing: border-box;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--iphone-purple);
            box-shadow: 0 0 0 3px rgba(189, 181, 213, 0.4);
        }

        button {
            width: 100%;
            padding: 14px;
            background-color: var(--iphone-purple);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s ease;
        }

        button:hover { background-color: #ae9dd1ff; }

        .api-link { text-align: center; margin-top: 15px; font-size: 0.8rem; }
        .api-link a { color: var(--text-dark); text-decoration: none; opacity: 0.7; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Message Form</h1>
        <form id="messageForm">
            <label>Nama</label>
            <input type="text" name="nama" placeholder="Nama Lengkap" required>

            <label>Email</label>
            <input type="email" name="email" placeholder="example@gmail.com" required>

            <label>Nomor HP</label>
            <input type="text" name="phone" placeholder="081234..." required>

            <label>Pesan</label>
            <textarea name="pesan" rows="3" placeholder="Apa yang ingin kamu sampaikan?"></textarea>

            <button type="submit">Kirim Pesan</button>
        </form>
        <div id="responseBox" style="display: none; margin-top: 20px; padding: 15px; border-radius: 12px; font-size: 0.9rem; text-align: center;"></div>
        <div class="api-link">
            <a href="submit.php">🔗 Lihat API Status</a>
        </div>
    </div>
    <script>
        const form = document.getElementById('messageForm');
        const responseBox = document.getElementById('responseBox');

        form.addEventListener('submit', async (e) => {
            e.preventDefault(); // Mencegah halaman pindah ke submit.php

            const formData = new FormData(form);
            responseBox.style.display = 'block';
            responseBox.innerHTML = 'Sedang mengirim...';
            responseBox.style.backgroundColor = '#f0f0f0';

            try {
                const response = await fetch('submit.php', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (result.success) {
                    // Jika Sukses (Warna Hijau Lavender)
                    responseBox.style.backgroundColor = '#D1E7DD';
                    responseBox.style.color = '#0F5132';
                    responseBox.innerHTML = `<strong>Berhasil!</strong><br>${result.message}`;
                    form.reset(); // Mengosongkan form otomatis
                } else {
                    // Jika Gagal (Warna Merah Soft)
                    responseBox.style.backgroundColor = '#F8D7DA';
                    responseBox.style.color = '#842029';
                    // Menampilkan pesan error dari server
                    const errorMsg = result.errors ? Object.values(result.errors).join('<br>') : result.message;
                    responseBox.innerHTML = `<strong>Gagal:</strong><br>${errorMsg}`;
                }
            } catch (error) {
                responseBox.style.backgroundColor = '#F8D7DA';
                responseBox.innerHTML = 'Terjadi kesalahan koneksi ke server.';
            }
        });
    </script>
</body>
</html>