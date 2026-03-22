<x-master title="Mot de passe oublié">

    <link
        href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <style>
        .ig-auth-page {
            min-height: calc(100vh - 60px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fafafa;
            font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            padding: 40px 16px;
        }

        .ig-auth-forms-col {
            display: flex;
            flex-direction: column;
            gap: 10px;
            width: 100%;
            max-width: 350px;
        }

        /* ── Card ── */
        .ig-auth-card {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 4px;
            padding: 32px 40px 24px;
            text-align: center;
        }

        /* Lock icon */
        .ig-fp-lock {
            width: 72px;
            height: 72px;
            border-radius: 50%;
            border: 2px solid #262626;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
            font-size: 28px;
            color: #262626;
        }

        .ig-fp-title {
            font-size: 16px;
            font-weight: 600;
            color: #262626;
            margin-bottom: 10px;
        }

        .ig-fp-desc {
            font-size: 14px;
            color: #8e8e8e;
            line-height: 1.55;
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
            margin-bottom: 14px;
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
            margin-bottom: 8px;
            text-align: left;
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

        .ig-auth-input:focus~.ig-auth-input-label,
        .ig-auth-input:not(:placeholder-shown)~.ig-auth-input-label {
            top: 5px;
            transform: none;
            font-size: 10px;
        }

        .ig-auth-input:focus,
        .ig-auth-input:not(:placeholder-shown) {
            padding-top: 14px;
            padding-bottom: 2px;
        }

        /* Error */
        .ig-auth-error {
            font-size: 12px;
            color: #ed4956;
            margin: 2px 0 6px;
            text-align: left;
        }

        /* Success */
        .ig-fp-success {
            display: none;
            background: #e8f5e9;
            border: 1px solid #a5d6a7;
            border-radius: 4px;
            padding: 10px 14px;
            font-size: 13px;
            color: #2e7d32;
            text-align: left;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .ig-fp-success.show {
            display: flex;
            gap: 8px;
            align-items: flex-start;
        }

        /* Submit */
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
            font-family: 'DM Sans', sans-serif;
            transition: background .15s, opacity .15s;
            margin-top: 4px;
        }

        .ig-auth-submit:hover {
            background: #1877f2;
        }

        .ig-auth-submit:disabled {
            opacity: .5;
            cursor: default;
        }

        /* Separator */
        .ig-fp-separator {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #8e8e8e;
            font-weight: 600;
            margin: 18px 0 0;
        }

        .ig-fp-separator::before,
        .ig-fp-separator::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #dbdbdb;
        }

        /* Back to login */
        .ig-fp-back {
            display: block;
            text-align: center;
            padding: 14px 0 2px;
            font-size: 14px;
            font-weight: 600;
            color: #262626;
            text-decoration: none;
        }

        .ig-fp-back:hover {
            color: #8e8e8e;
        }

        .ig-fp-back i {
            margin-right: 6px;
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

        @media (max-width: 768px) {
            .ig-auth-card {
                padding: 24px 16px 18px;
            }
        }
    </style>

    <div class="ig-auth-page">
        <div class="ig-auth-forms-col">

            {{-- Forgot password card --}}
            <div class="ig-auth-card">

                {{-- Lock icon --}}
                <div class="ig-fp-lock">
                    <i class="fa-solid fa-lock"></i>
                </div>

                <div class="ig-fp-title">Problème de connexion ?</div>

                <p class="ig-fp-desc">
                    Saisis ton adresse e-mail et nous t'enverrons un lien pour accéder de nouveau à ton compte.
                </p>

                {{-- Success message (shown after submit) --}}
                @if (session('status'))
                    <div class="ig-fp-success show">
                        <i class="fa-solid fa-circle-check" style="margin-top:2px;flex-shrink:0;"></i>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <div class="ig-auth-divider">OU</div>

                <form method="POST" action="{{ route('forgetPassword') }}" id="ig-fp-form">
                    @csrf

                    <div class="ig-auth-input-wrap">
                        <input type="email" class="ig-auth-input @error('email') is-invalid @enderror"
                            id="ig-fp-email" name="email" value="{{ old('email') }}" placeholder=" "
                            autocomplete="email" required>
                        <label class="ig-auth-input-label" for="ig-fp-email">Adresse e-mail</label>
                    </div>

                    @error('email')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="ig-auth-submit" id="ig-fp-submit">
                        Envoyer le lien de connexion
                    </button>
                </form>

                <div class="ig-fp-separator">OU</div>

                <a href="{{ route('showRegister') }}"
                    style="
                display:block; text-align:center;
                padding: 14px 0 6px;
                font-size: 14px; font-weight: 600;
                color: #262626; text-decoration: none;">
                    Créer un nouveau compte
                </a>

                <div class="ig-fp-separator" style="margin:6px 0 0;"></div>

                <a href="{{ route('showLogin') }}" class="ig-fp-back">
                    <i class="fa-solid fa-chevron-left"></i> Retour à la connexion
                </a>
            </div>

            {{-- Help card --}}
            <div class="ig-auth-register-card">
                Tu peux aussi
                <a href="{{ route('showLogin') }}">te connecter</a>
                ou
                <a href="{{ route('showRegister') }}">créer un compte</a>.
            </div>

        </div>
    </div>

    <script>
        document.getElementById('ig-fp-form').addEventListener('submit', function() {
            const btn = document.getElementById('ig-fp-submit');
            btn.disabled = true;
            btn.textContent = 'Envoi en cours…';
        });
    </script>

</x-master>
