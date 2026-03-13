<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Annyeong! - Tastegarden Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&family=Noto+Sans+KR:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --korean-pink: #ffafcc;
            --korean-blue: #a2d2ff;
            --glass-bg: rgba(255, 255, 255, 0.2);
        }

        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, var(--korean-pink), var(--korean-blue));
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        /* Ornamen Dekorasi Background */
        .circle {
            position: absolute;
            background: white;
            border-radius: 50%;
            filter: blur(80px);
            z-index: 0;
            opacity: 0.5;
        }

        .login-container {
            position: relative;
            z-index: 1;
            background: var(--glass-bg);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 40px;
            border-radius: 25px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            width: 350px;
            text-align: center;
        }

        h2 {
            font-family: 'Noto Sans KR', sans-serif;
            color: #ffffff;
            font-size: 2rem;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.1);
        }

        p { color: white; font-size: 0.9rem; margin-bottom: 30px; opacity: 0.9; }

        .input-group { margin-bottom: 20px; text-align: left; }

        input {
            width: 100%;
            padding: 12px 15px;
            border-radius: 12px;
            border: none;
            background: rgba(255, 255, 255, 0.8);
            outline: none;
            box-sizing: border-box;
            transition: 0.3s;
        }

        input:focus { box-shadow: 0 0 10px var(--korean-pink); }

        button {
            width: 100%;
            padding: 12px;
            border-radius: 12px;
            border: none;
            background: #ffffff;
            color: #ff8fab;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        button:hover {
            transform: translateY(-3px);
            background: #ffc2d1;
            color: white;
        }

        .footer-text { margin-top: 20px; font-size: 0.8rem; color: white; }
    </style>
</head>
<body>
    <div class="circle" style="width: 300px; height: 300px; top: -50px; left: -50px;"></div>
    <div class="circle" style="width: 250px; height: 250px; bottom: -50px; right: -50px; background: #fb6f92;"></div>

    <div class="login-container">
        <h2>TASTEGARDEN</h2>
        <p>Selamat Datang Kembali! ✨</p>
        
        <form action="proses-login.php" method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <button type="submit" name="login">Masuk ke Restoran</button>
        </form>

        <div class="footer-text">
            &copy; 2026 Tastegarden K-Food
        </div>
    </div>
</body>
</html>