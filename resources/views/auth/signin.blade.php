<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Royal Wedding | Register</title>

    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=Pinyon+Script&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --gold-primary: #b88a44;
            --gold-dark: #8a6225;
            --gold-darker: #5a4215;
            --gold-light: #f3e9d9;
            --bg-cream: #fdfcf8;
            --text-main: #3d3d3d;
            --white: #ffffff;
            --error: #d32f2f;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Lato', sans-serif;
            background-color: var(--bg-cream);
            height: 100vh;
            display: flex;
            overflow: hidden;
        }

        /* --- LEFT SIDE: VISUAL --- */
        .visual-side {
            flex: 1.2;
            position: relative;
            background-image: url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .visual-side::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(to right, rgba(20, 15, 5, 0.7), rgba(184, 138, 68, 0.3));
        }

        .visual-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: var(--white);
            padding: 40px;
        }

        .visual-content h2 {
            font-family: 'Pinyon Script', cursive;
            font-size: clamp(3rem, 6vw, 6rem);
            color: var(--gold-light);
            margin-bottom: 10px;
            text-shadow: 0 4px 20px rgba(0,0,0,0.4);
            animation: fadeIn 1.5s ease-out;
        }

        .visual-content p {
            font-family: 'Playfair Display', serif;
            letter-spacing: 4px;
            text-transform: uppercase;
            font-size: 0.9rem;
            border-top: 1px solid var(--gold-primary);
            border-bottom: 1px solid var(--gold-primary);
            padding: 10px 20px;
            display: inline-block;
            animation: slideUp 1.5s ease-out;
        }

        /* --- RIGHT SIDE: FORM --- */
        .form-side {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
            background: var(--bg-cream);
            position: relative;
            padding: 40px;
            overflow-y: auto;
        }

        /* Decorative Ornaments */
        .bg-ornament {
            position: absolute;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(184, 138, 68, 0.1) 0%, transparent 70%);
            border-radius: 50%;
            pointer-events: none;
        }
        .ornament-1 { top: -100px; right: -100px; }
        .ornament-2 { bottom: -100px; left: -100px; }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: var(--white);
            padding: 50px 40px;
            position: relative;
            z-index: 10;
            box-shadow: 0 20px 50px rgba(90, 66, 21, 0.1);
            border: 1px solid rgba(184, 138, 68, 0.1);
            animation: cardEntrance 1s cubic-bezier(0.2, 0.8, 0.2, 1);
        }

        .login-card::before {
            content: '';
            position: absolute;
            top: 12px; left: 12px; right: 12px; bottom: 12px;
            border: 1px solid var(--gold-primary);
            pointer-events: none;
            opacity: 0.2;
        }

        .card-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .card-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: 2.2rem;
            color: var(--gold-darker);
            margin-bottom: 10px;
        }

        .card-header .divider {
            width: 50px;
            height: 2px;
            background: var(--gold-primary);
            margin: 0 auto 15px;
        }

        .card-header p {
            color: #777;
            font-size: 0.9rem;
            font-style: italic;
        }

        /* Input Styling */
        .input-group {
            position: relative;
            margin-bottom: 25px;
        }

        .input-group label {
            display: block;
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: var(--gold-dark);
            font-weight: 700;
            margin-bottom: 8px;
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

        .input-wrapper:focus-within::after { width: 100%; }

        .input-wrapper input {
            width: 100%;
            padding: 10px 35px 10px 0;
            border: none;
            background: transparent;
            font-family: 'Playfair Display', serif;
            font-size: 1rem;
            color: var(--text-main);
            outline: none;
        }

        .input-wrapper i {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            color: #ccc;
            cursor: pointer;
            transition: 0.3s;
        }

        .input-wrapper input:focus + i,
        .input-wrapper i:hover { color: var(--gold-primary); }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 16px;
            background-color: var(--gold-darker);
            color: var(--white);
            border: none;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 0.8rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s ease;
            margin-top: 15px;
        }

        .btn-submit:hover {
            background-color: var(--gold-primary);
            box-shadow: 0 10px 20px rgba(138, 98, 37, 0.2);
        }

        .links {
            text-align: center;
            margin-top: 25px;
            font-size: 0.85rem;
            color: #666;
        }

        .links a {
            color: var(--gold-dark);
            text-decoration: none;
            font-weight: 700;
            transition: 0.3s;
        }

        .links a:hover { text-decoration: underline; }

        /* Error Messages */
        .error-container { margin-bottom: 20px; }
        .error-msg {
            color: var(--error);
            font-size: 0.8rem;
            padding: 10px;
            background: #fff5f5;
            border-left: 3px solid var(--error);
            margin-bottom: 5px;
        }

        /* Animations */
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes cardEntrance { from { opacity: 0; transform: scale(0.95) translateY(20px); } to { opacity: 1; transform: scale(1) translateY(0); } }

        /* Responsive */
        @media (max-width: 950px) {
            .visual-side { display: none; }
            body { overflow-y: auto; }
            .form-side {
                min-height: 100vh;
                background-image: linear-gradient(rgba(253, 252, 248, 0.95), rgba(253, 252, 248, 0.95)), url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070&auto=format&fit=crop');
                background-size: cover;
            }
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
                <div class="divider"></div>
                <p>Register to manage your royal guest list.</p>
            </div>

            @if($errors->any())
            <div class="error-container">
                @foreach($errors->all() as $error)
                    <div class="error-msg">{{ $error }}</div>
                @endforeach
            </div>
            @endif

            <form action="{{ route('signin.submit') }}" method="POST" id="registerForm">
                @csrf

                <div class="input-group">
                    <label>Full Name</label>
                    <div class="input-wrapper">
                        <input type="text" name="name" required placeholder="John Doe" value="{{ old('name') }}">
                        <i class="fas fa-user"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Email Address</label>
                    <div class="input-wrapper">
                        <input type="email" name="email" required placeholder="example@wedding.com" value="{{ old('email') }}">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" id="password" required placeholder="••••••••">
                        <i class="fas fa-eye" id="togglePass"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Confirm Password</label>
                    <div class="input-wrapper">
                        <input type="password" name="password_confirmation" id="password_confirm" required placeholder="••••••••">
                        <i class="fas fa-eye" id="toggleConfirm"></i>
                    </div>
                </div>

                <button type="submit" class="btn-submit" id="btnSubmit">
                    Create Account
                </button>

                <div class="links">
                    Already have an account? <a href="{{ route('login') }}">Sign In</a>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Fungsi Toggle Password
        function setupPasswordToggle(toggleId, inputId) {
            const toggle = document.getElementById(toggleId);
            const input = document.getElementById(inputId);

            toggle.addEventListener('click', () => {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                toggle.classList.toggle('fa-eye');
                toggle.classList.toggle('fa-eye-slash');
            });
        }

        setupPasswordToggle('togglePass', 'password');
        setupPasswordToggle('toggleConfirm', 'password_confirm');

        // Form Submit Loading State
        document.getElementById('registerForm').addEventListener('submit', function() {
            const btn = document.getElementById('btnSubmit');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            btn.style.pointerEvents = 'none';
            btn.style.opacity = '0.8';
        });
    </script>
</body>
</html>
