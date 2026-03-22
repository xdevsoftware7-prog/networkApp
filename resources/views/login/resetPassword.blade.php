<x-master title="Réinitialiser le mot de passe">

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
            padding: 32px 40px 28px;
            text-align: center;
        }

        /* Shield icon */
        .ig-rp-icon {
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

        .ig-rp-title {
            font-size: 16px;
            font-weight: 600;
            color: #262626;
            margin-bottom: 8px;
        }

        .ig-rp-desc {
            font-size: 14px;
            color: #8e8e8e;
            line-height: 1.55;
            margin-bottom: 22px;
        }

        /* Email badge (readonly) */
        .ig-rp-email-badge {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #fafafa;
            border: 1px solid #dbdbdb;
            border-radius: 3px;
            padding: 10px 12px;
            margin-bottom: 8px;
            text-align: left;
        }

        .ig-rp-email-badge i {
            color: #8e8e8e;
            font-size: 14px;
            flex-shrink: 0;
        }

        .ig-rp-email-badge span {
            font-size: 13px;
            color: #262626;
            word-break: break-all;
        }

        /* Input floating label */
        .ig-auth-input-wrap {
            position: relative;
            margin-bottom: 6px;
            text-align: left;
        }

        .ig-auth-input {
            width: 100%;
            background: #fafafa;
            border: 1px solid #dbdbdb;
            border-radius: 3px;
            padding: 9px 36px 7px 10px;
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

        /* Password toggle */
        .ig-pw-toggle {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #262626;
            font-family: 'DM Sans', sans-serif;
            padding: 0;
        }

        /* Password strength */
        .ig-pw-strength {
            display: flex;
            gap: 4px;
            margin: 4px 0 2px;
        }

        .ig-pw-strength-bar {
            flex: 1;
            height: 3px;
            border-radius: 2px;
            background: #dbdbdb;
            transition: background .3s;
        }

        /* Match indicator */
        .ig-pw-match {
            font-size: 11px;
            margin: 2px 0 6px;
            text-align: left;
            display: none;
        }

        .ig-pw-match.ok {
            color: #56a044;
            display: block;
        }

        .ig-pw-match.fail {
            color: #ed4956;
            display: block;
        }

        /* Error */
        .ig-auth-error {
            font-size: 12px;
            color: #ed4956;
            margin: 2px 0 6px;
            text-align: left;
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
            margin-top: 10px;
            font-family: 'DM Sans', sans-serif;
            transition: background .15s, opacity .15s;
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
            margin: 18px 0 0;
        }

        .ig-fp-separator::before,
        .ig-fp-separator::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #dbdbdb;
        }

        /* Back link */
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

        /* Bottom card */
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
                padding: 24px 16px 20px;
            }
        }
    </style>

    <div class="ig-auth-page">
        <div class="ig-auth-forms-col">

            <div class="ig-auth-card">

                {{-- Icon --}}
                <div class="ig-rp-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>

                <div class="ig-rp-title">Crée un nouveau mot de passe</div>
                <p class="ig-rp-desc">
                    Ton nouveau mot de passe doit être différent de ceux que tu as utilisés précédemment.
                </p>

                <form method="POST" action="{{ route('postResetPassword') }}" id="ig-rp-form">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    {{-- Email readonly badge --}}
                    <div class="ig-rp-email-badge">
                        <i class="fa-solid fa-envelope"></i>
                        <span>{{ $email ?? old('email') }}</span>
                    </div>
                    <input type="hidden" name="email" value="{{ $email ?? old('email') }}">

                    {{-- New password --}}
                    <div class="ig-auth-input-wrap" style="margin-top:12px;">
                        <input type="password" class="ig-auth-input @error('password') is-invalid @enderror"
                            id="ig-rp-password" name="password" placeholder=" " required autocomplete="new-password"
                            oninput="onPasswordInput(this.value)">
                        <label class="ig-auth-input-label" for="ig-rp-password">Nouveau mot de passe</label>
                        <button type="button" class="ig-pw-toggle"
                            onclick="togglePw('ig-rp-password', this)">Afficher</button>
                    </div>

                    {{-- Strength bar --}}
                    <div class="ig-pw-strength" id="ig-pw-strength" style="display:none;">
                        <div class="ig-pw-strength-bar" id="ig-bar-1"></div>
                        <div class="ig-pw-strength-bar" id="ig-bar-2"></div>
                        <div class="ig-pw-strength-bar" id="ig-bar-3"></div>
                        <div class="ig-pw-strength-bar" id="ig-bar-4"></div>
                    </div>

                    @error('password')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror

                    {{-- Confirm password --}}
                    <div class="ig-auth-input-wrap" style="margin-top:8px;">
                        <input type="password"
                            class="ig-auth-input @error('password_confirmation') is-invalid @enderror"
                            id="ig-rp-confirm" name="password_confirmation" placeholder=" " required
                            autocomplete="new-password" oninput="checkMatch()">
                        <label class="ig-auth-input-label" for="ig-rp-confirm">Confirmer le mot de passe</label>
                        <button type="button" class="ig-pw-toggle"
                            onclick="togglePw('ig-rp-confirm', this)">Afficher</button>
                    </div>

                    {{-- Match indicator --}}
                    <div class="ig-pw-match" id="ig-pw-match"></div>

                    @error('password_confirmation')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="ig-auth-submit" id="ig-rp-submit">
                        Réinitialiser le mot de passe
                    </button>
                </form>

                <div class="ig-fp-separator"></div>

                <a href="{{ route('showLogin') }}" class="ig-fp-back">
                    <i class="fa-solid fa-chevron-left" style="font-size:12px;margin-right:4px;"></i>
                    Retour à la connexion
                </a>
            </div>

            {{-- Bottom card --}}
            <div class="ig-auth-register-card">
                Tu n'as pas de compte ?
                <a href="{{ route('showRegister') }}">S'inscrire</a>
            </div>

        </div>
    </div>

    <script>
        // ── Toggle password visibility ──────────────────────────
        function togglePw(id, btn) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
            btn.textContent = input.type === 'password' ? 'Afficher' : 'Masquer';
        }

        // ── Password strength ───────────────────────────────────
        function onPasswordInput(val) {
            const bars = document.getElementById('ig-pw-strength');
            const b = [1, 2, 3, 4].map(i => document.getElementById(`ig-bar-${i}`));

            if (!val) {
                bars.style.display = 'none';
                checkMatch();
                return;
            }
            bars.style.display = 'flex';

            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const colors = ['#ed4956', '#fd9500', '#84c37c', '#56a044'];
            b.forEach((bar, i) => {
                bar.style.background = i < score ? colors[score - 1] : '#dbdbdb';
            });

            checkMatch();
        }

        // ── Password match indicator ────────────────────────────
        function checkMatch() {
            const pw = document.getElementById('ig-rp-password').value;
            const confirm = document.getElementById('ig-rp-confirm').value;
            const el = document.getElementById('ig-pw-match');

            if (!confirm) {
                el.className = 'ig-pw-match';
                return;
            }

            if (pw === confirm) {
                el.className = 'ig-pw-match ok';
                el.innerHTML = '<i class="fa-solid fa-circle-check"></i> Les mots de passe correspondent';
            } else {
                el.className = 'ig-pw-match fail';
                el.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Les mots de passe ne correspondent pas';
            }
        }

        // ── Disable submit on send ──────────────────────────────
        document.getElementById('ig-rp-form').addEventListener('submit', function(e) {
            const pw = document.getElementById('ig-rp-password').value;
            const confirm = document.getElementById('ig-rp-confirm').value;

            if (pw !== confirm) {
                e.preventDefault();
                document.getElementById('ig-pw-match').className = 'ig-pw-match fail';
                document.getElementById('ig-pw-match').innerHTML =
                    '<i class="fa-solid fa-circle-xmark"></i> Les mots de passe ne correspondent pas';
                return;
            }

            const btn = document.getElementById('ig-rp-submit');
            btn.disabled = true;
            btn.textContent = 'Réinitialisation…';
        });
    </script>

</x-master>
