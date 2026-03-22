<x-master title="Se Connecter">

    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap"
        rel="stylesheet">

    <style>
        /* ══════════════════════════════════════
   LAYOUT
══════════════════════════════════════ */
        .ig-auth-page {
            min-height: calc(100vh - 60px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafa;
            font-family: 'DM Sans', sans-serif;
            padding: 40px 16px;
            gap: 32px;
        }

        /* ══════════════════════════════════════
   PHONE MOCKUP (desktop only)
══════════════════════════════════════ */
        .ig-auth-phone-col {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .ig-auth-phone {
            width: 220px;
            background: #fff;
            border-radius: 30px;
            border: 7px solid #1a1a1a;
            box-shadow: 0 32px 64px rgba(0, 0, 0, .18), 0 0 0 1px #333;
            overflow: hidden;
            position: relative;
            animation: auth-float 4s ease-in-out infinite;
        }

        @keyframes auth-float {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-12px);
            }
        }

        .ig-auth-phone::before {
            content: '';
            display: block;
            width: 70px;
            height: 16px;
            background: #1a1a1a;
            border-radius: 0 0 10px 10px;
            margin: 0 auto;
        }

        .ig-auth-phone-screen {
            padding: 10px 0 14px;
        }

        .ig-auth-phone-hdr {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 4px 12px 8px;
        }

        .ig-auth-phone-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 17px;
            font-weight: 700;
            color: #262626;
        }

        .ig-auth-phone-hdr-icons {
            display: flex;
            gap: 10px;
            color: #262626;
            font-size: 16px;
        }

        /* stories */
        .ig-auth-stories {
            display: flex;
            gap: 8px;
            padding: 0 10px 10px;
            overflow: hidden;
        }

        .ig-auth-story {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            flex-shrink: 0;
        }

        .ig-auth-story-ring {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            padding: 2px;
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .ig-auth-story-av {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            border: 2px solid #fff;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
        }

        .ig-auth-story-name {
            font-size: 8px;
            color: #262626;
        }

        /* mini post */
        .ig-auth-post {
            border-top: 1px solid #dbdbdb;
        }

        .ig-auth-post-hdr {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 6px 10px;
        }

        .ig-auth-post-av {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 9px;
            color: #fff;
        }

        .ig-auth-post-user {
            font-size: 10px;
            font-weight: 600;
            color: #262626;
        }

        .ig-auth-post-img {
            width: 100%;
            display: block;
        }

        .ig-auth-post-actions {
            display: flex;
            gap: 10px;
            padding: 6px 10px 2px;
            font-size: 16px;
            color: #262626;
        }

        .ig-auth-post-likes {
            padding: 0 10px 2px;
            font-size: 9px;
            font-weight: 600;
        }

        .ig-auth-post-cap {
            padding: 0 10px 8px;
            font-size: 8px;
            color: #8e8e8e;
        }

        /* ══════════════════════════════════════
   FORM COLUMN
══════════════════════════════════════ */
        .ig-auth-forms-col {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            max-width: 350px;
        }

        /* Card */
        .ig-auth-card {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 4px;
            padding: 32px 40px 24px;
        }

        /* Logo */
        .ig-auth-logo {
            font-family: 'Dancing Script', cursive;
            font-size: 42px;
            font-weight: 700;
            text-align: center;
            color: #262626;
            margin-bottom: 20px;
            letter-spacing: -0.5px;
        }

        /* Tagline */
        .ig-auth-tagline {
            font-size: 17px;
            font-weight: 600;
            color: #8e8e8e;
            text-align: center;
            line-height: 1.4;
            margin-bottom: 20px;
        }

        /* Divider */
        .ig-auth-divider {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #8e8e8e;
            font-weight: 600;
            margin: 4px 0 16px;
        }

        .ig-auth-divider::before,
        .ig-auth-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #dbdbdb;
        }

        /* Input */
        .ig-auth-input-wrap {
            position: relative;
            margin-bottom: 6px;
        }

        .ig-auth-input {
            width: 100%;
            background: #fafafa;
            border: 1px solid #dbdbdb;
            border-radius: 3px;
            padding: 9px 10px 7px;
            font-size: 12px;
            color: #262626;
            outline: none;
            transition: border-color .15s;
            font-family: 'DM Sans', sans-serif;
            box-sizing: border-box;
        }

        .ig-auth-input:focus {
            border-color: #a8a8a8;
            background: #fff;
        }

        .ig-auth-input.is-invalid {
            border-color: #ed4956;
        }

        .ig-auth-input-label {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 12px;
            color: #8e8e8e;
            pointer-events: none;
            transition: all .1s ease;
            font-family: 'DM Sans', sans-serif;
        }

        /* floating label */
        .ig-auth-input:focus~.ig-auth-input-label,
        .ig-auth-input:not(:placeholder-shown)~.ig-auth-input-label {
            top: 6px;
            transform: none;
            font-size: 10px;
        }

        .ig-auth-input:focus,
        .ig-auth-input:not(:placeholder-shown) {
            padding-top: 14px;
            padding-bottom: 2px;
        }

        /* Password toggle */
        .ig-pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            color: #262626;
            font-family: 'DM Sans', sans-serif;
            padding: 0;
        }

        /* Error */
        .ig-auth-error {
            font-size: 12px;
            color: #ed4956;
            margin-top: 2px;
            margin-bottom: 2px;
        }

        /* Submit btn */
        .ig-auth-submit {
            width: 100%;
            background: #0095f6;
            color: #fff;
            border: none;
            border-radius: 8px;
            padding: 8px 0;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 8px;
            font-family: 'DM Sans', sans-serif;
            transition: background .15s, opacity .15s;
        }

        .ig-auth-submit:hover {
            background: #1877f2;
        }

        .ig-auth-submit:disabled {
            opacity: .6;
            cursor: default;
        }

        /* Forgot */
        .ig-auth-forgot {
            text-align: center;
            margin-top: 14px;
            font-size: 12px;
        }

        .ig-auth-forgot a {
            color: #00376b;
            text-decoration: none;
            font-size: 12px;
        }

        /* Register card */
        .ig-auth-register-card {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 4px;
            padding: 20px;
            text-align: center;
            font-size: 14px;
            color: #262626;
        }

        .ig-auth-register-card a {
            color: #0095f6;
            font-weight: 600;
            text-decoration: none;
        }

        /* App download */
        .ig-auth-app {
            text-align: center;
            font-size: 14px;
            color: #262626;
            margin-top: 10px;
        }

        .ig-auth-app-badges {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 12px;
        }

        .ig-auth-badge {
            border: 1px solid #262626;
            border-radius: 6px;
            padding: 6px 14px;
            font-size: 12px;
            color: #262626;
            font-weight: 500;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .ig-auth-badge:hover {
            background: #f5f5f5;
            color: #262626;
        }

        /* ══════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════ */
        @media (max-width: 768px) {
            .ig-auth-phone-col {
                display: none;
            }

            .ig-auth-card {
                padding: 24px 16px 18px;
            }

            .ig-auth-page {
                padding: 24px 16px;
            }
        }
    </style>

    <div class="ig-auth-page">

        {{-- ── Phone mockup ── --}}
        <div class="ig-auth-phone-col">
            <div class="ig-auth-phone">
                <div class="ig-auth-phone-screen">
                    <div class="ig-auth-phone-hdr">
                        <span class="ig-auth-phone-logo">Network</span>
                        <div class="ig-auth-phone-hdr-icons">
                            <i class="fa-regular fa-heart"></i>
                            <i class="fa-regular fa-paper-plane"></i>
                        </div>
                    </div>
                    <div class="ig-auth-stories">
                        @foreach ([['A', '#e6683c'], ['M', '#0095f6'], ['S', '#bc1888'], ['K', '#fcaf45']] as $s)
                            <div class="ig-auth-story">
                                <div class="ig-auth-story-ring">
                                    <div class="ig-auth-story-av" style="background:{{ $s[1] }}">
                                        {{ $s[0] }}</div>
                                </div>
                                <span class="ig-auth-story-name">user_{{ strtolower($s[0]) }}</span>
                            </div>
                        @endforeach
                    </div>
                    <div class="ig-auth-post">
                        <div class="ig-auth-post-hdr">
                            <div class="ig-auth-post-av" style="background:linear-gradient(45deg,#f09433,#bc1888)">A
                            </div>
                            <span class="ig-auth-post-user">ayoub_dev</span>
                        </div>
                        <svg class="ig-auth-post-img" viewBox="0 0 206 130" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                                <linearGradient id="agl" x1="0" y1="0" x2="1"
                                    y2="1">
                                    <stop offset="0%" stop-color="#833ab4" />
                                    <stop offset="50%" stop-color="#e1306c" />
                                    <stop offset="100%" stop-color="#f77737" />
                                </linearGradient>
                            </defs>
                            <rect width="206" height="130" fill="url(#agl)" />
                            <text x="103" y="72" text-anchor="middle" font-size="32"
                                fill="rgba(255,255,255,.35)">📸</text>
                        </svg>
                        <div class="ig-auth-post-actions">
                            <i class="fa-regular fa-heart"></i>
                            <i class="fa-regular fa-comment"></i>
                            <i class="fa-regular fa-paper-plane"></i>
                        </div>
                        <div class="ig-auth-post-likes">248 J'aime</div>
                        <div class="ig-auth-post-cap">Une belle journée ☀️ #network</div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Forms column ── --}}
        <div class="ig-auth-forms-col">

            {{-- Login card --}}
            <div class="ig-auth-card">

                <div class="ig-auth-logo">Network Ayoub</div>

                <p class="ig-auth-tagline">Connecte-toi pour voir les photos et vidéos de tes amis.</p>

                <div class="ig-auth-divider">OU</div>

                <form method="POST" action="{{ route('postLogin') }}" id="ig-login-form">
                    @csrf

                    {{-- Email --}}
                    <div class="ig-auth-input-wrap">
                        <input type="email" class="ig-auth-input @error('email') is-invalid @enderror" id="ig-email"
                            name="email" value="{{ old('email') }}" placeholder=" " autocomplete="email">
                        <label class="ig-auth-input-label" for="ig-email">Adresse e-mail</label>
                    </div>
                    @error('email')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror

                    {{-- Password --}}
                    <div class="ig-auth-input-wrap">
                        <input type="password" class="ig-auth-input @error('password') is-invalid @enderror"
                            id="ig-password" name="password" placeholder=" " autocomplete="current-password">
                        <label class="ig-auth-input-label" for="ig-password">Mot de passe</label>
                        <button type="button" class="ig-pw-toggle" onclick="togglePassword()" id="ig-pw-btn">
                            Afficher
                        </button>
                    </div>
                    @error('password')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="ig-auth-submit" id="ig-submit-btn">
                        Se connecter
                    </button>
                </form>

                <div class="ig-auth-forgot">
                    <a href="{{ route('showForgetPassword') }}">Mot de passe oublié ?</a>
                </div>
            </div>

            {{-- Register card --}}
            <div class="ig-auth-register-card">
                Vous n'avez pas de compte ?
                <a href="{{ route('showRegister') }}">Inscrivez-vous</a>
            </div>

            {{-- App download --}}
            <div class="ig-auth-app">
                <p style="font-size:14px;margin-bottom:0;">Télécharge l'application.</p>
                <div class="ig-auth-app-badges">
                    <a href="#" class="ig-auth-badge">
                        <i class="fa-brands fa-apple"></i> App Store
                    </a>
                    <a href="#" class="ig-auth-badge">
                        <i class="fa-brands fa-google-play"></i> Google Play
                    </a>
                </div>
            </div>

        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('ig-password');
            const btn = document.getElementById('ig-pw-btn');
            if (input.type === 'password') {
                input.type = 'text';
                btn.textContent = 'Masquer';
            } else {
                input.type = 'password';
                btn.textContent = 'Afficher';
            }
        }

        // Disable submit while submitting
        document.getElementById('ig-login-form').addEventListener('submit', function() {
            const btn = document.getElementById('ig-submit-btn');
            btn.disabled = true;
            btn.textContent = 'Connexion…';
        });
    </script>

</x-master>
