<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | NH</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #0f0c29;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            color: white;
            overflow: hidden;
        }
        /* Efek background tambahan agar senada dengan portofolio */
        body::before {
            content: "";
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(-45deg, #0f0c29, #302b63, #24243e, #00d2ff);
            background-size: 400% 400%;
            z-index: -1;
            animation: gradientBG 15s ease infinite;
        }
        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .login-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(20px);
            padding: 40px;
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            width: 100%;
            max-width: 350px;
            text-align: center;
            box-shadow: 0 25px 50px rgba(0,0,0,0.3);
        }
        h2 { margin-bottom: 20px; letter-spacing: 2px; }
        input {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: 1px solid rgba(255,255,255,0.1);
            background: rgba(255,255,255,0.05);
            color: white;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }
        input:focus {
            border-color: #00d2ff;
            background: rgba(255,255,255,0.1);
        }
        button {
            width: 100%;
            padding: 12px;
            background: #00d2ff;
            border: none;
            border-radius: 8px;
            font-weight: 800;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.4s;
            text-transform: uppercase;
        }
        button:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 210, 255, 0.4);
        }
        .back-link {
            display: block;
            margin-top: 20px;
            color: rgba(255,255,255,0.5);
            font-size: 0.8rem;
            text-decoration: none;
            transition: 0.3s;
        }
        .back-link:hover { color: #fff; }
    </style>
</head>
<body>
    <div class="login-card">
        <h2 style="color: #00d2ff;">LOGIN ADMIN</h2>
        <form onsubmit="handlingLogin(event)">
            <input type="text" id="u" placeholder="Username" required>
            <input type="password" id="p" placeholder="Password" required>
            <button type="submit">MASUK PORTOFOLIO</button>
        </form>
        <a href="https://github.com/nabillhandika" target="_blank" class="back-link">Built by Nabill Handika</a>
    </div>

    <script>
        async function handlingLogin(event) {
            event.preventDefault();
            const username = document.getElementById('u').value;
            const password = document.getElementById('p').value;

            try {
                const response = await fetch('http://localhost:5000/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ username, password })
                });
                
                const hasil = await response.json();
                
                if(hasil.success) {
                    // Beri alert sukses
                    alert("Login Berhasil! Mengalihkan ke Portofolio...");
                    
                    // PINDAH KE HALAMAN PORTOFOLIO
                    window.location.href = '/portofolio'; 
                } else {
                    // Jika gagal (username/password salah)
                    alert("Gagal: " + hasil.message);
                }
            } catch (err) {
                // Jika server Node.js mati
                alert("Error: Server Back-End (Node.js) belum dijalankan!");
            }
        }
    </script>
</body>
</html>