<!DOCTYPE html>
<html lang="pt-AO">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login | FONTE DE SABER - Complexo Escolar Privado</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets/image/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('assets/image/logo.png') }}">

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,600;14..32,700&display=swap"
        rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            --bg-primary: #0a0a10;
            --bg-secondary: #12121a;
            --bg-card: rgba(255, 255, 255, 0.04);
            --border: rgba(255, 255, 255, 0.1);
            --text-title: #f0f0f5;
            --text-body: #a0a0b0;
            --accent: #F59E0B;
            /* secondary dourado */
            --accent-hover: #D97706;
            /* escurecido */
            --input-bg: #1a1a24;
            --input-border: #2e2e40;
            --input-focus: #F59E0B;
            --primary-dark: #0F172A;
        }

        html,
        body {
            height: 100%;
            font-family: 'Encode Sans', sans-serif;
            background: var(--bg-primary);
            color: var(--text-title);
        }

        /* ===== LAYOUT ===== */
        .page {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .main {
            display: flex;
            flex: 1;
        }

        /* ===== LEFT PANEL ===== */
        .panel-left {
            width: 420px;
            min-width: 380px;
            flex-shrink: 0;
            background-color: rgb(15 23 42 / var(--tw-bg-opacity, 1))
                /* #0f172a */
            ;
            display: flex;
            flex-direction: column;
            padding: 64px 56px 56px;
            position: relative;
            z-index: 2;
        }

        .login-title {
            font-size: 2.4rem;
            font-weight: 300;
            line-height: 1.1;
            color: var(--text-title);
            margin-bottom: 6px;
            letter-spacing: -0.02em;
        }

        .login-subtitle {
            font-size: 1rem;
            color: var(--text-body);
            margin-bottom: 40px;
            font-weight: 300;
        }

        /* ===== FORM ===== */
        .signin-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .input-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .input-label {
            font-size: 0.82rem;
            font-weight: 500;
            color: var(--text-body);
            letter-spacing: 0.01em;
        }

        .input-wrapper {
            position: relative;
        }

        .input-field {
            width: 100%;
            background: rgb(15 23 42 / var(--tw-bg-opacity, 1))
                /* #0f172a */
            ;
            border: 1px solid var(--input-border);
            border-radius: 6px;
            padding: 12px 14px;
            font-size: 0.95rem;
            color: var(--text-title);
            font-family: inherit;
            outline: none;
            transition: border-color 0.2s;
        }

        .input-field:focus {
            border-color: var(--input-focus);
        }

        .input-field::placeholder {
            color: #3a3a50;
        }

        .input-field.has-icon {
            padding-right: 44px;
        }

        .eye-btn {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: var(--text-body);
            display: flex;
            align-items: center;
            padding: 4px;
            transition: color 0.2s;
        }

        .eye-btn:hover {
            color: var(--text-title);
        }

        .btn-primary {
            width: 100%;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 13px 20px;
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            transition: background 0.2s;
            font-family: inherit;
            margin-top: 8px;
        }

        .btn-primary:hover {
            background: var(--accent-hover);
        }

        .btn-google {
            width: 100%;
            background: transparent;
            color: var(--text-body);
            border: 1px solid var(--input-border);
            border-radius: 6px;
            padding: 12px 20px;
            font-size: 0.88rem;
            font-weight: 400;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: border-color 0.2s, color 0.2s;
            font-family: inherit;
            text-decoration: none;
        }

        .btn-google:hover {
            border-color: rgba(255, 255, 255, 0.25);
            color: var(--text-title);
        }

        .btn-link {
            background: none;
            border: none;
            color: var(--text-body);
            font-size: 0.85rem;
            cursor: pointer;
            text-decoration: underline;
            font-family: inherit;
            text-align: center;
            padding: 4px;
            transition: color 0.2s;
        }

        .btn-link:hover {
            color: var(--text-title);
        }

        /* ===== DOTS SEPARATOR ===== */
        .dots {
            margin-top: auto;
            padding-top: 48px;
            opacity: 0.35;
        }

        .dots svg {
            width: 100%;
        }

        /* ===== RIGHT PANEL ===== */
        .panel-right {
            flex: 1;
            position: relative;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
           
        }

       /* Imagem de fundo - sem zoom excessivo */
/* Imagem de fundo - sem repetição, com ajuste inteligente */
.panel-right::before {
    content: "";
    position: absolute;
    inset: 0;
    background: url('/assets/image/background.jpg') no-repeat center center;
    background-size: cover;
    z-index: 0;
    
}


        .bg-image {
            position: absolute;
            inset: 0;

            z-index: 1;
            
        }

        .particles {
            position: absolute;
            inset: 0;
            z-index: 2;
            background-image:
                radial-gradient(circle 1px at 20% 30%, rgba(245, 158, 11, 0.6) 0%, transparent 100%),
                radial-gradient(circle 1.5px at 35% 20%, rgba(245, 158, 11, 0.5) 0%, transparent 100%),
                radial-gradient(circle 1px at 55% 15%, rgba(245, 158, 11, 0.4) 0%, transparent 100%),
                radial-gradient(circle 2px at 70% 25%, rgba(245, 158, 11, 0.7) 0%, transparent 100%),
                radial-gradient(circle 1px at 80% 10%, rgba(245, 158, 11, 0.5) 0%, transparent 100%),
                radial-gradient(circle 1.5px at 15% 50%, rgba(245, 158, 11, 0.5) 0%, transparent 100%),
                radial-gradient(circle 1px at 45% 55%, rgba(245, 158, 11, 0.6) 0%, transparent 100%),
                radial-gradient(circle 2px at 60% 45%, rgba(245, 158, 11, 0.4) 0%, transparent 100%),
                radial-gradient(circle 1px at 25% 65%, rgba(245, 158, 11, 0.5) 0%, transparent 100%),
                radial-gradient(circle 1.5px at 85% 55%, rgba(245, 158, 11, 0.6) 0%, transparent 100%);
        }

        .corner-logo {
            position: absolute;
            top: 30px;
            right: 30px;
            z-index: 5;
        }

        .corner-logo .logo-img {
            width: 200px;
            height: auto;
            filter: drop-shadow(0 0 8px rgba(0, 0, 0, 0.3));
        }

        /* Animação de entrada do logo */
.corner-logo {
    animation: logoFloatIn 0.8s ease-out forwards;
}

.corner-logo .logo-img {
    transition: all 0.3s cubic-bezier(0.2, 0.9, 0.4, 1.1);
}

/* Efeito hover: leve aumento e brilho dourado */
.corner-logo .logo-img:hover {
    transform: scale(1.05);
    filter: drop-shadow(0 0 12px rgba(245, 158, 11, 0.6));
}

@keyframes logoFloatIn {
    0% {
        opacity: 0;
        transform: translateY(-20px) scale(0.95);
    }
    100% {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}


.corner-logo .logo-img {
    animation: softPulse 3s infinite ease-in-out;
}

@keyframes softPulse {
    0%, 100% { transform: scale(1); filter: drop-shadow(0 0 8px rgba(245,158,11,0.2)); }
    50% { transform: scale(1.02); filter: drop-shadow(0 0 15px rgba(245,158,11,0.5)); }
}


        .panel-right-content {
            position: relative;
            z-index: 4;
            text-align: center;
            padding: 24px 48px;
            margin-top: 400px;
            /* empurra o conteúdo para baixo */
        }

        .logo-large {
            font-size: 4.5rem;
            font-weight: 300;
            letter-spacing: -0.04em;
            color: #fff;
            margin-bottom: 48px;
            font-family: 'Encode Sans', sans-serif;
            text-shadow: 0 0 60px rgba(245, 158, 11, 0.3);
        }

        .register-box {
            background: rgba(255, 255, 255, 0.06);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 28px 48px;
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            gap: 16px;
            min-width: 320px;
        }

        .register-title {
            font-size: 1.2rem;
            font-weight: 300;
            color: var(--text-title);
        }

        .btn-outline {
            background: transparent;
            color: var(--text-body);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 6px;
            padding: 10px 28px;
            font-size: 0.82rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            cursor: pointer;
            font-family: inherit;
            text-decoration: none;
            display: inline-block;
            transition: border-color 0.2s, color 0.2s;
        }

        .btn-outline:hover {
            border-color: rgba(255, 255, 255, 0.5);
            color: #fff;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .main {
                flex-direction: column;
            }

            .panel-left {
                width: 100%;
                min-width: unset;
                padding: 32px 24px 24px;
            }

            .panel-right {
                display: none;
            }
        }

        /* Google icon SVG inline */
        .google-svg {
            width: 18px;
            height: 18px;
        }

        .chevron-svg {
            width: 14px;
            height: 14px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
        }

        .eye-svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 1.8;
        }
    </style>
</head>

<body>
    <div class="page">
        <main class="main">

            <!-- LEFT PANEL -->
            <div class="panel-left">
                <section class="signin">
                    <h1 class="login-title">Bem-vindo de volta<br>ao Fonte de Saber</h1>
<p class="login-subtitle">Estudante ou funcionário, faça login e boa sorte!</p>

                    <form class="signin-form" method="POST" action="{{ route('login.authenticate') }}">
                        @csrf
                        <!-- Email -->
                        <div class="input-group">
                            <label class="input-label" for="login-email">E-mail</label>
                            <div class="input-wrapper">
                                <input class="input-field" type="email" id="login-email" name="email"
                                    autocomplete="email" required autofocus>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="input-group">
                            <label class="input-label" for="password">Senha</label>
                            <div class="input-wrapper">
                                <input class="input-field has-icon" type="password" id="password" name="password"
                                    placeholder="*********" required>
                                <button class="eye-btn" type="button" id="togglePassword" aria-label="Mostrar senha">
                                    <svg class="eye-svg" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Submit -->
                        <button class="btn-primary" type="submit">
                            ENTRAR
                            <svg class="chevron-svg" viewBox="0 0 24 24">
                                <polyline points="9 18 15 12 9 6" />
                            </svg>
                        </button>

                        <!-- Forgot password -->
                        <button class="btn-link" type="button">
                            Esqueci minha senha
                        </button>
                    </form>
                </section>

                <!-- Dots decoration -->
                <div class="dots">
                    <svg viewBox="0 0 380 56" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                        style="color:#a0a0c0">
                        <!-- Row 1 -->
                        <circle cx="4" cy="4" r="1.5" />
                        <circle cx="20" cy="4" r="1.5" />
                        <circle cx="36" cy="4" r="1.5" />
                        <circle cx="52" cy="4" r="1.5" />
                        <circle cx="68" cy="4" r="1.5" />
                        <circle cx="84" cy="4" r="1.5" />
                        <circle cx="100" cy="4" r="1.5" />
                        <circle cx="116" cy="4" r="1.5" />
                        <circle cx="132" cy="4" r="1.5" />
                        <circle cx="148" cy="4" r="1.5" />
                        <circle cx="164" cy="4" r="1.5" />
                        <circle cx="180" cy="4" r="1.5" />
                        <circle cx="196" cy="4" r="1.5" />
                        <circle cx="212" cy="4" r="1.5" />
                        <circle cx="228" cy="4" r="1.5" />
                        <circle cx="244" cy="4" r="1.5" />
                        <circle cx="260" cy="4" r="1.5" />
                        <circle cx="276" cy="4" r="1.5" />
                        <circle cx="292" cy="4" r="1.5" />
                        <circle cx="308" cy="4" r="1.5" />
                        <circle cx="324" cy="4" r="1.5" />
                        <circle cx="340" cy="4" r="1.5" />
                        <circle cx="356" cy="4" r="1.5" />
                        <circle cx="372" cy="4" r="1.5" />
                        <!-- Row 2 -->
                        <circle cx="4" cy="20" r="1.5" />
                        <circle cx="20" cy="20" r="1.5" />
                        <circle cx="36" cy="20" r="1.5" />
                        <circle cx="52" cy="20" r="1.5" />
                        <circle cx="68" cy="20" r="1.5" />
                        <circle cx="84" cy="20" r="1.5" />
                        <circle cx="100" cy="20" r="1.5" />
                        <circle cx="116" cy="20" r="1.5" />
                        <circle cx="132" cy="20" r="1.5" />
                        <circle cx="148" cy="20" r="1.5" />
                        <circle cx="164" cy="20" r="1.5" />
                        <circle cx="180" cy="20" r="1.5" />
                        <circle cx="196" cy="20" r="1.5" />
                        <circle cx="212" cy="20" r="1.5" />
                        <circle cx="228" cy="20" r="1.5" />
                        <circle cx="244" cy="20" r="1.5" />
                        <circle cx="260" cy="20" r="1.5" />
                        <circle cx="276" cy="20" r="1.5" />
                        <circle cx="292" cy="20" r="1.5" />
                        <circle cx="308" cy="20" r="1.5" />
                        <circle cx="324" cy="20" r="1.5" />
                        <circle cx="340" cy="20" r="1.5" />
                        <circle cx="356" cy="20" r="1.5" />
                        <circle cx="372" cy="20" r="1.5" />
                        <!-- Row 3 -->
                        <circle cx="4" cy="36" r="1.5" />
                        <circle cx="20" cy="36" r="1.5" />
                        <circle cx="36" cy="36" r="1.5" />
                        <circle cx="52" cy="36" r="1.5" />
                        <circle cx="68" cy="36" r="1.5" />
                        <circle cx="84" cy="36" r="1.5" />
                        <circle cx="100" cy="36" r="1.5" />
                        <circle cx="116" cy="36" r="1.5" />
                        <circle cx="132" cy="36" r="1.5" />
                        <circle cx="148" cy="36" r="1.5" />
                        <circle cx="164" cy="36" r="1.5" />
                        <circle cx="180" cy="36" r="1.5" />
                        <circle cx="196" cy="36" r="1.5" />
                        <circle cx="212" cy="36" r="1.5" />
                        <circle cx="228" cy="36" r="1.5" />
                        <circle cx="244" cy="36" r="1.5" />
                        <circle cx="260" cy="36" r="1.5" />
                        <circle cx="276" cy="36" r="1.5" />
                        <circle cx="292" cy="36" r="1.5" />
                        <circle cx="308" cy="36" r="1.5" />
                        <circle cx="324" cy="36" r="1.5" />
                        <circle cx="340" cy="36" r="1.5" />
                        <circle cx="356" cy="36" r="1.5" />
                        <circle cx="372" cy="36" r="1.5" />
                        <!-- Row 4 -->
                        <circle cx="4" cy="52" r="1.5" />
                        <circle cx="20" cy="52" r="1.5" />
                        <circle cx="36" cy="52" r="1.5" />
                        <circle cx="52" cy="52" r="1.5" />
                        <circle cx="68" cy="52" r="1.5" />
                        <circle cx="84" cy="52" r="1.5" />
                        <circle cx="100" cy="52" r="1.5" />
                        <circle cx="116" cy="52" r="1.5" />
                        <circle cx="132" cy="52" r="1.5" />
                        <circle cx="148" cy="52" r="1.5" />
                        <circle cx="164" cy="52" r="1.5" />
                        <circle cx="180" cy="52" r="1.5" />
                        <circle cx="196" cy="52" r="1.5" />
                        <circle cx="212" cy="52" r="1.5" />
                        <circle cx="228" cy="52" r="1.5" />
                        <circle cx="244" cy="52" r="1.5" />
                        <circle cx="260" cy="52" r="1.5" />
                        <circle cx="276" cy="52" r="1.5" />
                        <circle cx="292" cy="52" r="1.5" />
                        <circle cx="308" cy="52" r="1.5" />
                        <circle cx="324" cy="52" r="1.5" />
                        <circle cx="340" cy="52" r="1.5" />
                        <circle cx="356" cy="52" r="1.5" />
                        <circle cx="372" cy="52" r="1.5" />
                    </svg>
                </div>
            </div>

            <!-- RIGHT PANEL -->
            <div class="panel-right">
                <div class="bg-image"></div>
                <div class="particles"></div>
                <!-- Logo no canto superior direito -->
                <div class="corner-logo">
                    <img src="{{ asset('assets/image/logo.png') }}" alt="Fonte de Saber" class="logo-img">
                </div>


               
            </div>

        </main>
    </div>

    <script>
        // Toggle password visibility
        const togglePassword = document.getElementById('togglePassword');
        const passwordField = document.getElementById('password');

        togglePassword.addEventListener('click', () => {
            const isPassword = passwordField.type === 'password';
            passwordField.type = isPassword ? 'text' : 'password';

            const svg = togglePassword.querySelector('svg');
            if (isPassword) {
                svg.innerHTML =
                    `<path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>`;
            } else {
                svg.innerHTML =
                    `<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>`;
            }
        });
    </script>
    <x-ui.bootscreen />
</body>

</html>
