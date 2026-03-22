<x-master title="Créer un profil">

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
.ig-auth-page {
    min-height: calc(100vh - 60px);
    display: flex;
    align-items: flex-start;
    justify-content: center;
    background: #fafafa;
    font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    padding: 40px 16px 60px;
}

.ig-auth-forms-col {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
    max-width: 400px;
}

/* ── Card ── */
.ig-auth-card {
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    padding: 32px 40px 28px;
    text-align: center;
}

/* Logo */
.ig-auth-logo {
    font-family: 'Dancing Script', cursive;
    font-size: 38px; font-weight: 700;
    color: #262626;
    margin-bottom: 6px;
}

.ig-auth-tagline {
    font-size: 15px; font-weight: 600;
    color: #8e8e8e; margin-bottom: 22px;
    line-height: 1.4;
}

/* ── Avatar picker ── */
.ig-avatar-picker {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    margin-bottom: 22px;
    cursor: pointer;
}

.ig-avatar-ring {
    width: 90px; height: 90px;
    border-radius: 50%;
    padding: 2px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: inline-flex; align-items: center; justify-content: center;
    position: relative;
    transition: transform .2s;
}
.ig-avatar-ring:hover { transform: scale(1.04); }

.ig-avatar-inner {
    width: 100%; height: 100%;
    border-radius: 50%; border: 2px solid #fff;
    background: #efefef;
    overflow: hidden;
    display: flex; align-items: center; justify-content: center;
}

.ig-avatar-inner img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
}

.ig-avatar-placeholder {
    width: 100%; height: 100%;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 32px; color: #8e8e8e;
}

.ig-avatar-badge {
    position: absolute;
    bottom: 0; right: 0;
    width: 26px; height: 26px;
    background: #0095f6;
    border-radius: 50%;
    border: 2px solid #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 12px; color: #fff;
}

.ig-avatar-label {
    font-size: 14px; font-weight: 600; color: #0095f6; cursor: pointer;
}
.ig-avatar-label:hover { color: #1877f2; }

/* ── Input floating label ── */
.ig-auth-input-wrap { position: relative; margin-bottom: 6px; text-align: left; }

.ig-auth-input,
.ig-auth-textarea {
    width: 100%;
    background: #fafafa;
    border: 1px solid #dbdbdb;
    border-radius: 3px;
    padding: 9px 36px 7px 10px;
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
    resize: none; height: 76px;
    padding-top: 18px; padding-right: 10px;
}

.ig-auth-input-label {
    position: absolute;
    left: 10px; top: 50%;
    transform: translateY(-50%);
    font-size: 12px; color: #8e8e8e;
    pointer-events: none;
    transition: all .1s ease;
}
.ig-auth-input-wrap--textarea .ig-auth-input-label {
    top: 12px; transform: none;
}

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

/* password strength */
.ig-pw-strength { display: flex; gap: 4px; margin: 4px 0 2px; }
.ig-pw-strength-bar {
    flex: 1; height: 3px; border-radius: 2px;
    background: #dbdbdb; transition: background .3s;
}

/* pw match */
.ig-pw-match {
    font-size: 11px; margin: 2px 0 4px;
    text-align: left; display: none;
}
.ig-pw-match.ok   { color: #56a044; display: block; }
.ig-pw-match.fail { color: #ed4956; display: block; }

/* Section label */
.ig-form-section {
    font-size: 11px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase;
    color: #8e8e8e;
    text-align: left; margin: 16px 0 8px;
    display: flex; align-items: center; gap: 8px;
}
.ig-form-section::after {
    content: ''; flex: 1; height: 1px; background: #efefef;
}

/* Error */
.ig-auth-error { font-size: 12px; color: #ed4956; margin: 2px 0 6px; text-align: left; }

/* Submit */
.ig-auth-submit {
    width: 100%;
    background: #0095f6; color: #fff;
    border: none; border-radius: 8px;
    padding: 8px 0;
    font-size: 14px; font-weight: 600;
    cursor: pointer; margin-top: 14px;
    font-family: 'DM Sans', sans-serif;
    transition: background .15s, opacity .15s;
}
.ig-auth-submit:hover    { background: #1877f2; }
.ig-auth-submit:disabled { opacity: .5; cursor: default; }

/* Terms */
.ig-auth-terms {
    font-size: 12px; color: #8e8e8e;
    text-align: center; margin-top: 14px; line-height: 1.5;
}
.ig-auth-terms a { color: #262626; font-weight: 600; text-decoration: none; }

/* Bottom card */
.ig-auth-login-card {
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    padding: 20px; text-align: center;
    font-size: 14px; color: #262626;
}
.ig-auth-login-card a { color: #0095f6; font-weight: 600; text-decoration: none; }

@media (max-width: 768px) {
    .ig-auth-card { padding: 24px 16px 20px; }
    .ig-auth-page { padding: 24px 16px 40px; }
}
</style>

<div class="ig-auth-page">
    <div class="ig-auth-forms-col">

        <div class="ig-auth-card">

            <div class="ig-auth-logo">Network Ayoub</div>
            <p class="ig-auth-tagline">Crée ton profil et rejoins la communauté.</p>

            <form method="POST" action="{{ route('profiles.store') }}"
                  enctype="multipart/form-data" id="ig-profile-form">
                @csrf

                {{-- ── Avatar picker ── --}}
                <div class="ig-avatar-picker" onclick="document.getElementById('ig-image-input').click()">
                    <div class="ig-avatar-ring">
                        <div class="ig-avatar-inner">
                            <div class="ig-avatar-placeholder" id="ig-avatar-placeholder">
                                <i class="fa-regular fa-user"></i>
                            </div>
                            <img id="ig-avatar-preview"
                                 src=""
                                 alt="Aperçu"
                                 style="display:none;">
                        </div>
                        <div class="ig-avatar-badge">
                            <i class="fa-solid fa-plus"></i>
                        </div>
                    </div>
                    <span class="ig-avatar-label">Ajouter une photo de profil</span>
                </div>

                {{-- File input hidden --}}
                <input type="file"
                       id="ig-image-input"
                       name="image"
                       accept="image/*"
                       style="display:none;"
                       onchange="previewImage(event)">
                @error('image')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                {{-- ── Section infos ── --}}
                <div class="ig-form-section">Informations</div>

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

                {{-- ── Section sécurité ── --}}
                <div class="ig-form-section">Sécurité</div>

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
                <div class="ig-pw-strength" id="ig-pw-strength" style="display:none">
                    <div class="ig-pw-strength-bar" id="ig-bar-1"></div>
                    <div class="ig-pw-strength-bar" id="ig-bar-2"></div>
                    <div class="ig-pw-strength-bar" id="ig-bar-3"></div>
                    <div class="ig-pw-strength-bar" id="ig-bar-4"></div>
                </div>
                @error('password')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                {{-- Confirm password --}}
                <div class="ig-auth-input-wrap">
                    <input type="password"
                           class="ig-auth-input @error('password_confirmation') is-invalid @enderror"
                           id="ig-pw-confirm" name="password_confirmation"
                           placeholder=" " autocomplete="new-password"
                           oninput="checkMatch()">
                    <label class="ig-auth-input-label" for="ig-pw-confirm">Confirmer le mot de passe</label>
                    <button type="button" class="ig-pw-toggle"
                            onclick="togglePw('ig-pw-confirm', this)">Afficher</button>
                </div>
                <div class="ig-pw-match" id="ig-pw-match"></div>
                @error('password_confirmation')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                <button type="submit" class="ig-auth-submit" id="ig-submit-btn">
                    Créer le profil
                </button>
            </form>

            <p class="ig-auth-terms">
                En créant un profil, tu acceptes nos
                <a href="#">Conditions d'utilisation</a>
                et notre <a href="#">Politique de confidentialité</a>.
            </p>
        </div>

        <div class="ig-auth-login-card">
            Vous avez déjà un compte ?
            <a href="{{ route('showLogin') }}">Se connecter</a>
        </div>

    </div>
</div>

@section('script')
<script>
// ── Avatar preview ──────────────────────────────────────
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;

    const reader = new FileReader();
    reader.onload = function (e) {
        const preview     = document.getElementById('ig-avatar-preview');
        const placeholder = document.getElementById('ig-avatar-placeholder');
        const ring        = document.querySelector('.ig-avatar-badge');

        preview.src           = e.target.result;
        preview.style.display = 'block';
        placeholder.style.display = 'none';

        // Change badge to edit icon once photo is set
        ring.innerHTML = '<i class="fa-solid fa-pen" style="font-size:10px;"></i>';
    };
    reader.readAsDataURL(file);
}

// ── Toggle password visibility ──────────────────────────
function togglePw(id, btn) {
    const input = document.getElementById(id);
    input.type      = input.type === 'password' ? 'text' : 'password';
    btn.textContent = input.type === 'password'  ? 'Afficher' : 'Masquer';
}

// ── Password strength ───────────────────────────────────
function updateStrength(val) {
    const bars = document.getElementById('ig-pw-strength');
    const b    = [1,2,3,4].map(i => document.getElementById(`ig-bar-${i}`));

    if (!val) { bars.style.display = 'none'; checkMatch(); return; }
    bars.style.display = 'flex';

    let score = 0;
    if (val.length >= 6)                         score++;
    if (val.length >= 10)                        score++;
    if (/[A-Z]/.test(val) && /[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val))               score++;

    const colors = ['#ed4956','#fd9500','#84c37c','#56a044'];
    b.forEach((bar, i) => {
        bar.style.background = i < score ? colors[score - 1] : '#dbdbdb';
    });
    checkMatch();
}

// ── Password match ──────────────────────────────────────
function checkMatch() {
    const pw      = document.getElementById('ig-password').value;
    const confirm = document.getElementById('ig-pw-confirm').value;
    const el      = document.getElementById('ig-pw-match');

    if (!confirm) { el.className = 'ig-pw-match'; return; }

    if (pw === confirm) {
        el.className = 'ig-pw-match ok';
        el.innerHTML = '<i class="fa-solid fa-circle-check"></i> Les mots de passe correspondent';
    } else {
        el.className = 'ig-pw-match fail';
        el.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Les mots de passe ne correspondent pas';
    }
}

// ── Disable on submit ───────────────────────────────────
document.getElementById('ig-profile-form').addEventListener('submit', function (e) {
    const pw      = document.getElementById('ig-password').value;
    const confirm = document.getElementById('ig-pw-confirm').value;

    if (pw && pw !== confirm) {
        e.preventDefault();
        document.getElementById('ig-pw-match').className = 'ig-pw-match fail';
        document.getElementById('ig-pw-match').innerHTML =
            '<i class="fa-solid fa-circle-xmark"></i> Les mots de passe ne correspondent pas';
        return;
    }

    const btn       = document.getElementById('ig-submit-btn');
    btn.disabled    = true;
    btn.textContent = 'Création…';
});
</script>
@endsection

</x-master>