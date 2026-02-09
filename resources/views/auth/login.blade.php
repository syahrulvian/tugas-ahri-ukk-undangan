<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Wedding | Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Pinyon+Script&family=Lato:wght@300;400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            /* Palette Mewah */
            --gold-primary: #b88a44;
            --gold-dark: #8a6225;
            --gold-darker: #5a4215;
            --gold-light: #f3e9d9;
            --bg-cream: #fdfcf8;
            --text-main: #3d3d3d;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-cream);
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* --- LEFT SIDE: ATMOSPHERIC IMAGE --- */
        .visual-side {
            flex: 1.4;
            position: relative;
            overflow: hidden;
            /* Gambar Wedding Mewah */
            background-image: url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
        }

        /* Gradient Overlay untuk nuansa dramatis */
        .visual-side::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(20, 15, 5, 0.6), rgba(184, 138, 68, 0.2));
        }

        .visual-content {
            position: relative;
            z-index: 2;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: #fff;
            text-align: center;
            padding: 0 40px;
        }

        .visual-content h2 {
            font-family: 'Pinyon Script', cursive;
            font-size: 6rem;
            margin-bottom: 10px;
            color: var(--gold-light);
            text-shadow: 0 4px 20px rgba(0,0,0,0.3);
            animation: fadeIn 1.5s ease-out;
        }

        .visual-content p {
            font-family: 'Playfair Display', serif;
            letter-spacing: 3px;
            text-transform: uppercase;
            font-size: 1rem;
            border-top: 1px solid var(--gold-primary);
            border-bottom: 1px solid var(--gold-primary);
            padding: 10px 30px;
            background: rgba(0,0,0,0.2);
            backdrop-filter: blur(5px);
            animation: slideUp 1.5s ease-out;
        }

        /* --- RIGHT SIDE: THE "CARD" FORM --- */
        .form-side {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--bg-cream);
            position: relative;
            padding: 40px;
        }

        /* Dekorasi Sudut Background */
        .bg-ornament {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(184, 138, 68, 0.08) 0%, transparent 70%);
            border-radius: 50%;
            z-index: 0;
        }
        .ornament-1 { top: -50px; right: -50px; }
        .ornament-2 { bottom: -50px; left: -50px; }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 50px 40px;
            position: relative;
            z-index: 10;
            /* Efek Kartu Fisik */
            box-shadow: 0 20px 50px rgba(90, 66, 21, 0.1);
            border: 1px solid rgba(184, 138, 68, 0.1);
            animation: cardEntrance 1s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        /* Efek Bingkai Ganda (Double Border) pada Kartu */
        .login-card::before {
            content: '';
            position: absolute;
            top: 10px; left: 10px; right: 10px; bottom: 10px;
            border: 1px solid var(--gold-primary);
            pointer-events: none;
            opacity: 0.3;
        }

        .card-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .card-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--gold-darker);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .card-header span {
            display: block;
            width: 40px;
            height: 2px;
            background: var(--gold-primary);
            margin: 15px auto;
        }

        .card-header p {
            color: #888;
            font-size: 0.9rem;
            font-style: italic;
        }

        /* Input Styling yang Elegan */
        .input-group {
            position: relative;
            margin-bottom: 30px;
        }

        .input-group label {
            position: absolute;
            left: 0;
            top: -22px;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold-dark);
            font-weight: 700;
            transition: 0.3s;
        }

        .input-wrapper {
            position: relative;
            border-bottom: 1px solid #ddd;
            transition: 0.3s;
        }

        .input-wrapper::after {
            content: '';
            position: absolute;
            bottom: -1px; left: 0; width: 0; height: 2px;
            background: var(--gold-primary);
            transition: width 0.4s ease;
        }

        .input-wrapper:focus-within::after {
            width: 100%;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 35px 12px 0;
            border: none;
            background: transparent;
            font-family: 'Playfair Display', serif; /* Font Serif di input agar klasik */
            font-size: 1.1rem;
            color: var(--text-main);
            outline: none;
        }

        .input-wrapper i {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            color: #ccc;
            font-size: 1rem;
            transition: 0.3s;
        }

        .input-wrapper input:focus + i {
            color: var(--gold-primary);
        }

        #toggleEye { cursor: pointer; }

        /* Button Premium */
        .btn-submit {
            width: 100%;
            padding: 18px;
            background-color: var(--gold-dark);
            color: #fff;
            border: none;
            font-family: 'Lato', sans-serif;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            margin-top: 10px;
        }

        .btn-submit:hover {
            background-color: var(--gold-primary);
            letter-spacing: 5px; /* Efek melebar saat hover */
            box-shadow: 0 10px 20px rgba(138, 98, 37, 0.2);
        }

        .links {
            text-align: center;
            margin-top: 25px;
            font-size: 0.85rem;
        }

        .links a {
            color: var(--gold-dark);
            text-decoration: none;
            font-style: italic;
            border-bottom: 1px solid transparent;
            transition: 0.3s;
        }

        .links a:hover {
            border-color: var(--gold-dark);
        }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes cardEntrance { from { opacity: 0; transform: scale(0.95) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }

        /* Responsive */
        @media (max-width: 900px) {
            .visual-side { display: none; }
            .form-side { background: url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070&auto=format&fit=crop'); background-size: cover; }
            .form-side::before { content: ''; position: absolute; inset: 0; background: rgba(253, 252, 248, 0.9); z-index: 0; }
        }
    </style>
</head>
<body>

    <div class="visual-side">
        <div class="visual-content">
            <h2>The Wedding</h2>
            <p>Digital Invitation Platform</p>
        </div>
    </div>

    <div class="form-side">
        <div class="bg-ornament ornament-1"></div>
        <div class="bg-ornament ornament-2"></div>

        <div class="login-card">
            <div class="card-header">
                <h1>Welcome</h1>
                <span></span>
                <p>Please login to manage your guest list.</p>
            </div>

            <form action="{{ route('login.submit') }}" method="POST" id="loginForm">
                @csrf

                <div class="input-group">
                    <label>Email Address</label>
                    <div class="input-wrapper">
                        <input type="email" name="email" required placeholder="example@wedding.com">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="password" required placeholder="••••••••">
                        <i class="fas fa-eye" id="toggleEye"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btnSubmit">
                    Sign In
                </button>
<div class="links">
    <p>Belum memiliki akun?</p>
    <a href="{{ route('signin') }}" class="btn-outline">Daftar Sekarang</a>
</div>
            </form>
        </div>
    </div>

    <script>
        // Toggle Password Visibility
        const toggleEye = document.getElementById('toggleEye');
        const passwordInput = document.getElementById('password');

        toggleEye.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            toggleEye.classList.toggle('fa-eye-slash');
            toggleEye.style.color = type === 'text' ? '#b88a44' : '#ccc';
        });

        // Button Animation on Click
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('btnSubmit');
            btn.innerHTML = 'AUTHENTICATING...';
            btn.style.opacity = '0.7';
            btn.style.letterSpacing = '1px';
        });
    </script>
</body>
</html>
