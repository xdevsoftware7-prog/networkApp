<x-master title="Créer un compte">

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=DM+Sans:ital,wght@0,300;0,400;0,500;0,600;1,400&display=swap" rel="stylesheet">

<style>
.ig-auth-page {
    min-height: calc(100vh - 60px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: #fafafa;
    font-family: 'DM Sans', sans-serif;
    padding: 40px 16px;
}

/* ── Form column ── */
.ig-auth-forms-col {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
    max-width: 350px;
}

.ig-auth-card {
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    padding: 32px 40px 24px;
}

.ig-auth-logo {
    font-family: 'Dancing Script', cursive;
    font-size: 42px; font-weight: 700;
    text-align: center; color: #262626;
    margin-bottom: 12px;
}

.ig-auth-tagline {
    font-size: 17px; font-weight: 600; color: #8e8e8e;
    text-align: center; line-height: 1.4;
    margin-bottom: 18px;
}

/* Divider */
.ig-auth-divider {
    display: flex; align-items: center; gap: 12px;
    font-size: 13px; color: #8e8e8e; font-weight: 600;
    margin-bottom: 14px;
}
.ig-auth-divider::before,
.ig-auth-divider::after { content: ''; flex: 1; height: 1px; background: #dbdbdb; }

/* Input floating label */
.ig-auth-input-wrap { position: relative; margin-bottom: 6px; }

.ig-auth-input,
.ig-auth-textarea {
    width: 100%;
    background: #fafafa;
    border: 1px solid #dbdbdb;
    border-radius: 3px;
    padding: 9px 10px 7px;
    font-size: 12px; color: #262626;
    outline: none;
    transition: border-color .15s;
    font-family: 'DM Sans', sans-serif;
    box-sizing: border-box;
}
.ig-auth-input:focus,
.ig-auth-textarea:focus  { border-color: #a8a8a8; background: #fff; }
.ig-auth-input.is-invalid,
.ig-auth-textarea.is-invalid { border-color: #ed4956; }

.ig-auth-textarea {
    resize: none; height: 72px;
    padding-top: 18px;
}

.ig-auth-input-label {
    position: absolute;
    left: 10px; top: 50%;
    transform: translateY(-50%);
    font-size: 12px; color: #8e8e8e;
    pointer-events: none;
    transition: all .1s ease;
    font-family: 'DM Sans', sans-serif;
}

/* textarea label sits at top */
.ig-auth-input-wrap--textarea .ig-auth-input-label {
    top: 12px; transform: none;
}

/* floating label active state */
.ig-auth-input:focus ~ .ig-auth-input-label,
.ig-auth-input:not(:placeholder-shown) ~ .ig-auth-input-label,
.ig-auth-textarea:focus ~ .ig-auth-input-label,
.ig-auth-textarea:not(:placeholder-shown) ~ .ig-auth-input-label {
    top: 5px; transform: none; font-size: 10px;
}
.ig-auth-input:focus,
.ig-auth-input:not(:placeholder-shown) { padding-top: 14px; padding-bottom: 2px; }

/* password toggle */
.ig-pw-toggle {
    position: absolute; right: 10px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    font-size: 13px; font-weight: 600; color: #262626;
    font-family: 'DM Sans', sans-serif; padding: 0;
}

/* password strength bar */
.ig-pw-strength { display: flex; gap: 4px; margin: 4px 0 2px; }
.ig-pw-strength-bar {
    flex: 1; height: 3px; border-radius: 2px;
    background: #dbdbdb;
    transition: background .3s;
}

/* Error */
.ig-auth-error { font-size: 12px; color: #ed4956; margin: 2px 0 4px; }

/* Submit */
.ig-auth-submit {
    width: 100%;
    background: #0095f6; color: #fff;
    border: none; border-radius: 8px;
    padding: 8px 0;
    font-size: 14px; font-weight: 600;
    cursor: pointer; margin-top: 10px;
    font-family: 'DM Sans', sans-serif;
    transition: background .15s, opacity .15s;
}
.ig-auth-submit:hover   { background: #1877f2; }
.ig-auth-submit:disabled { opacity: .5; cursor: default; }

/* Terms */
.ig-auth-terms {
    font-size: 12px; color: #8e8e8e;
    text-align: center; margin-top: 14px; line-height: 1.5;
}
.ig-auth-terms a { color: #262626; font-weight: 600; text-decoration: none; }

/* Login card */
.ig-auth-login-card {
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    padding: 20px; text-align: center;
    font-size: 14px; color: #262626;
}
.ig-auth-login-card a { color: #0095f6; font-weight: 600; text-decoration: none; }

@media (max-width: 768px) {
    .ig-auth-card { padding: 24px 16px 18px; }
    .ig-auth-page { padding: 24px 16px; align-items: flex-start; }
}
</style>

<div class="ig-auth-page">
    <div class="ig-auth-forms-col">

        {{-- Register card --}}
        <div class="ig-auth-card">

            <div class="ig-auth-logo">Network Ayoub</div>

            <p class="ig-auth-tagline">Inscris-toi pour voir les photos de tes amis.</p>

            <div class="ig-auth-divider">OU</div>

            <form method="POST" action="{{ route('postRegister') }}" id="ig-register-form">
                @csrf

                {{-- Name --}}
                <div class="ig-auth-input-wrap">
                    <input type="text"
                           class="ig-auth-input @error('name') is-invalid @enderror"
                           id="ig-name" name="name"
                           value="{{ old('name') }}"
                           placeholder=" " autocomplete="name">
                    <label class="ig-auth-input-label" for="ig-name">Nom complet</label>
                </div>
                @error('name')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                {{-- Email --}}
                <div class="ig-auth-input-wrap">
                    <input type="email"
                           class="ig-auth-input @error('email') is-invalid @enderror"
                           id="ig-email" name="email"
                           value="{{ old('email') }}"
                           placeholder=" " autocomplete="email">
                    <label class="ig-auth-input-label" for="ig-email">Adresse e-mail</label>
                </div>
                @error('email')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                {{-- Password --}}
                <div class="ig-auth-input-wrap">
                    <input type="password"
                           class="ig-auth-input @error('password') is-invalid @enderror"
                           id="ig-password" name="password"
                           placeholder=" " autocomplete="new-password"
                           oninput="updateStrength(this.value)">
                    <label class="ig-auth-input-label" for="ig-password">Mot de passe</label>
                    <button type="button" class="ig-pw-toggle"
                            onclick="togglePw('ig-password', this)">Afficher</button>
                </div>
                {{-- Strength bar --}}
                <div class="ig-pw-strength" id="ig-pw-strength" style="display:none">
                    <div class="ig-pw-strength-bar" id="ig-bar-1"></div>
                    <div class="ig-pw-strength-bar" id="ig-bar-2"></div>
                    <div class="ig-pw-strength-bar" id="ig-bar-3"></div>
                    <div class="ig-pw-strength-bar" id="ig-bar-4"></div>
                </div>
                @error('password')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                {{-- Password confirmation --}}
                <div class="ig-auth-input-wrap">
                    <input type="password"
                           class="ig-auth-input @error('password_confirmation') is-invalid @enderror"
                           id="ig-pw-confirm" name="password_confirmation"
                           placeholder=" " autocomplete="new-password">
                    <label class="ig-auth-input-label" for="ig-pw-confirm">Confirmer le mot de passe</label>
                    <button type="button" class="ig-pw-toggle"
                            onclick="togglePw('ig-pw-confirm', this)">Afficher</button>
                </div>
                @error('password_confirmation')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                {{-- Bio --}}
                <div class="ig-auth-input-wrap ig-auth-input-wrap--textarea">
                    <textarea class="ig-auth-textarea @error('bio') is-invalid @enderror"
                              id="ig-bio" name="bio"
                              placeholder=" ">{{ old('bio') }}</textarea>
                    <label class="ig-auth-input-label" for="ig-bio">Bio (optionnel)</label>
                </div>
                @error('bio')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="ig-auth-submit" id="ig-submit-btn">
                    S'inscrire
                </button>
            </form>

            <p class="ig-auth-terms">
                En t'inscrivant, tu acceptes nos
                <a href="#">Conditions d'utilisation</a>,
                notre <a href="#">Politique de confidentialité</a>
                et notre <a href="#">Politique en matière de cookies</a>.
            </p>
        </div>

        {{-- Already have account --}}
        <div class="ig-auth-login-card">
            Vous avez déjà un compte ?
            <a href="{{ route('showLogin') }}">Connectez-vous</a>
        </div>

    </div>
</div>

<script>
// ── Toggle password visibility ──────────────────────────
function togglePw(inputId, btn) {
    const input = document.getElementById(inputId);
    if (input.type === 'password') {
        input.type = 'text';
        btn.textContent = 'Masquer';
    } else {
        input.type = 'password';
        btn.textContent = 'Afficher';
    }
}

// ── Password strength indicator ─────────────────────────
function updateStrength(val) {
    const bars    = document.getElementById('ig-pw-strength');
    const b1      = document.getElementById('ig-bar-1');
    const b2      = document.getElementById('ig-bar-2');
    const b3      = document.getElementById('ig-bar-3');
    const b4      = document.getElementById('ig-bar-4');
    const allBars = [b1, b2, b3, b4];

    if (!val) { bars.style.display = 'none'; return; }
    bars.style.display = 'flex';

    let score = 0;
    if (val.length >= 6)                        score++;
    if (val.length >= 10)                       score++;
    if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val))               score++;

    const colors = ['#ed4956', '#fd9500', '#84c37c', '#56a044'];
    allBars.forEach((b, i) => {
        b.style.background = i < score ? colors[score - 1] : '#dbdbdb';
    });
}

// ── Disable submit on send ──────────────────────────────
document.getElementById('ig-register-form').addEventListener('submit', function () {
    const btn = document.getElementById('ig-submit-btn');
    btn.disabled    = true;
    btn.textContent = 'Inscription…';
});
</script>

</x-master>