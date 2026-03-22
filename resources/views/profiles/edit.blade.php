<x-master title="Modifier le profil">

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
.ig-edit-page {
    min-height: calc(100vh - 60px);
    display: flex;
    align-items: flex-start;
    justify-content: center;
    background: #fafafa;
    font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    padding: 40px 16px 60px;
}

/* ── Layout: sidebar + content ── */
.ig-edit-container {
    display: flex;
    width: 100%;
    max-width: 820px;
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    overflow: hidden;
}

/* ── Left sidebar ── */
.ig-edit-sidebar {
    width: 220px;
    flex-shrink: 0;
    border-right: 1px solid #dbdbdb;
    padding: 32px 0;
}

.ig-edit-sidebar-user {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 0 24px 28px;
    border-bottom: 1px solid #efefef;
    margin-bottom: 8px;
}

.ig-edit-sidebar-av {
    width: 38px; height: 38px;
    border-radius: 50%;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: flex; align-items: center; justify-content: center;
    overflow: hidden; flex-shrink: 0;
}
.ig-edit-sidebar-av img  { width: 100%; height: 100%; object-fit: cover; }
.ig-edit-sidebar-av span { font-size: 15px; font-weight: 700; color: #fff; }

.ig-edit-sidebar-name {
    font-size: 14px; font-weight: 600; color: #262626;
    white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
}

.ig-edit-nav-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 24px;
    font-size: 14px; color: #262626;
    cursor: pointer;
    border-left: 2px solid transparent;
    transition: background .12s;
    text-decoration: none;
}
.ig-edit-nav-item:hover  { background: #fafafa; color: #262626; }
.ig-edit-nav-item.active {
    font-weight: 600;
    border-left-color: #262626;
}
.ig-edit-nav-item i { font-size: 16px; color: #8e8e8e; width: 18px; text-align: center; }
.ig-edit-nav-item.active i { color: #262626; }

/* ── Right content ── */
.ig-edit-content {
    flex: 1;
    padding: 32px 40px 36px;
    overflow: auto;
}

.ig-edit-page-title {
    font-size: 20px; font-weight: 600;
    color: #262626; margin-bottom: 28px;
}

/* ── Avatar row ── */
.ig-edit-avatar-row {
    display: flex;
    align-items: center;
    gap: 24px;
    margin-bottom: 28px;
}

.ig-edit-avatar-wrap { position: relative; flex-shrink: 0; cursor: pointer; }

.ig-edit-avatar-ring {
    width: 80px; height: 80px;
    border-radius: 50%;
    padding: 2px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: inline-flex; align-items: center; justify-content: center;
}
.ig-edit-avatar-inner {
    width: 100%; height: 100%;
    border-radius: 50%; border: 2px solid #fff;
    overflow: hidden; background: #efefef;
    display: flex; align-items: center; justify-content: center;
}
.ig-edit-avatar-inner img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
}
.ig-edit-avatar-fallback {
    font-size: 28px; font-weight: 700; color: #fff;
    background: linear-gradient(135deg,#833ab4,#e1306c,#f77737);
    width: 100%; height: 100%;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}

.ig-edit-avatar-badge {
    position: absolute; bottom: 0; right: 0;
    width: 22px; height: 22px;
    background: #0095f6; border-radius: 50%;
    border: 2px solid #fff;
    display: flex; align-items: center; justify-content: center;
    font-size: 10px; color: #fff;
}

.ig-edit-avatar-info { flex: 1; }
.ig-edit-avatar-name { font-size: 16px; font-weight: 600; margin-bottom: 4px; }
.ig-edit-avatar-change {
    font-size: 14px; font-weight: 600; color: #0095f6;
    cursor: pointer; background: none; border: none;
    padding: 0; font-family: 'DM Sans', sans-serif;
}
.ig-edit-avatar-change:hover { color: #1877f2; }

/* ── Form fields ── */
.ig-edit-field { margin-bottom: 16px; }

.ig-edit-label {
    display: block;
    font-size: 14px; font-weight: 600;
    color: #262626; margin-bottom: 6px;
}

.ig-edit-input,
.ig-edit-textarea {
    width: 100%;
    background: #fafafa;
    border: 1px solid #dbdbdb;
    border-radius: 3px;
    padding: 8px 36px 8px 12px;
    font-size: 14px; color: #262626;
    outline: none;
    transition: border-color .15s;
    font-family: 'DM Sans', sans-serif;
    box-sizing: border-box;
}
.ig-edit-input:focus,
.ig-edit-textarea:focus   { border-color: #a8a8a8; background: #fff; }
.ig-edit-input.is-invalid,
.ig-edit-textarea.is-invalid { border-color: #ed4956; }

.ig-edit-textarea {
    resize: none; height: 80px; padding-right: 12px;
}

.ig-edit-input-wrap { position: relative; }

.ig-pw-toggle {
    position: absolute; right: 10px; top: 50%;
    transform: translateY(-50%);
    background: none; border: none; cursor: pointer;
    font-size: 13px; font-weight: 600; color: #262626;
    font-family: 'DM Sans', sans-serif; padding: 0;
}

/* Strength bar */
.ig-pw-strength { display: flex; gap: 4px; margin: 4px 0 2px; }
.ig-pw-strength-bar {
    flex: 1; height: 3px; border-radius: 2px;
    background: #dbdbdb; transition: background .3s;
}

/* Match */
.ig-pw-match { font-size: 11px; margin: 2px 0; display: none; }
.ig-pw-match.ok   { color: #56a044; display: block; }
.ig-pw-match.fail { color: #ed4956; display: block; }

/* Section divider */
.ig-edit-section {
    font-size: 11px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase;
    color: #8e8e8e; margin: 24px 0 14px;
    display: flex; align-items: center; gap: 10px;
}
.ig-edit-section::after { content: ''; flex: 1; height: 1px; background: #efefef; }

/* Helper text */
.ig-edit-helper { font-size: 12px; color: #8e8e8e; margin-top: 4px; }

/* Error */
.ig-auth-error { font-size: 12px; color: #ed4956; margin-top: 4px; }

/* Submit button */
.ig-edit-submit {
    background: #0095f6; color: #fff;
    border: none; border-radius: 8px;
    padding: 8px 20px;
    font-size: 14px; font-weight: 600;
    cursor: pointer; margin-top: 8px;
    font-family: 'DM Sans', sans-serif;
    transition: background .15s, opacity .15s;
}
.ig-edit-submit:hover    { background: #1877f2; }
.ig-edit-submit:disabled { opacity: .5; cursor: default; }

/* ── Responsive ── */
@media (max-width: 680px) {
    .ig-edit-container  { flex-direction: column; }
    .ig-edit-sidebar    { width: 100%; border-right: none; border-bottom: 1px solid #dbdbdb; padding: 16px 0 8px; }
    .ig-edit-content    { padding: 24px 16px 28px; }
    .ig-edit-nav-item   { padding: 10px 16px; }
    .ig-edit-sidebar-user { padding: 0 16px 16px; }
}
</style>

<div class="ig-edit-page">
    <div class="ig-edit-container">

        {{-- ── Sidebar ── --}}
        <div class="ig-edit-sidebar">

            {{-- User mini --}}
            <div class="ig-edit-sidebar-user">
                <div class="ig-edit-sidebar-av">
                    @if($profile->image)
                        <img src="{{ asset('storage/' . $profile->image) }}" alt="">
                    @else
                        <span>{{ strtoupper(substr($profile->name, 0, 1)) }}</span>
                    @endif
                </div>
                <div class="ig-edit-sidebar-name">{{ $profile->name }}</div>
            </div>

            {{-- Nav items --}}
            <span class="ig-edit-nav-item active">
                <i class="fa-solid fa-user"></i> Modifier le profil
            </span>
            <a href="{{ route('profiles.show', $profile->id) }}" class="ig-edit-nav-item">
                <i class="fa-regular fa-eye"></i> Voir le profil
            </a>
            <a href="{{ route('publications.index') }}" class="ig-edit-nav-item">
                <i class="fa-regular fa-images"></i> Publications
            </a>
        </div>

        {{-- ── Content ── --}}
        <div class="ig-edit-content">

            <div class="ig-edit-page-title">Modifier le profil</div>

            <form method="POST"
                  action="{{ route('profiles.update', $profile->id) }}"
                  enctype="multipart/form-data"
                  id="ig-edit-form">
                @csrf
                @method('PUT')

                {{-- Avatar row --}}
                <div class="ig-edit-avatar-row">
                    <div class="ig-edit-avatar-wrap"
                         onclick="document.getElementById('ig-image-input').click()">
                        <div class="ig-edit-avatar-ring">
                            <div class="ig-edit-avatar-inner">
                                @if($profile->image)
                                    <img id="ig-avatar-preview"
                                         src="{{ asset('storage/' . $profile->image) }}"
                                         alt="{{ $profile->name }}">
                                @else
                                    <div class="ig-edit-avatar-fallback" id="ig-avatar-fallback">
                                        {{ strtoupper(substr($profile->name, 0, 1)) }}
                                    </div>
                                    <img id="ig-avatar-preview" src="" alt="" style="display:none;">
                                @endif
                            </div>
                        </div>
                        <div class="ig-edit-avatar-badge">
                            <i class="fa-solid fa-pen" id="ig-badge-icon"></i>
                        </div>
                    </div>
                    <div class="ig-edit-avatar-info">
                        <div class="ig-edit-avatar-name">{{ $profile->name }}</div>
                        <button type="button" class="ig-edit-avatar-change"
                                onclick="document.getElementById('ig-image-input').click()">
                            Changer la photo de profil
                        </button>
                    </div>
                </div>

                {{-- Hidden file input --}}
                <input type="file"
                       id="ig-image-input"
                       name="image"
                       accept="image/*"
                       style="display:none;"
                       onchange="previewImage(event)">
                @error('image')
                    <p class="ig-auth-error">{{ $message }}</p>
                @enderror

                {{-- ── Section Infos ── --}}
                <div class="ig-edit-section">Informations personnelles</div>

                {{-- Name --}}
                <div class="ig-edit-field">
                    <label class="ig-edit-label" for="ig-name">Nom</label>
                    <div class="ig-edit-input-wrap">
                        <input type="text"
                               class="ig-edit-input @error('name') is-invalid @enderror"
                               id="ig-name" name="name"
                               value="{{ old('name', $profile->name) }}"
                               autocomplete="name">
                    </div>
                    @error('name')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="ig-edit-field">
                    <label class="ig-edit-label" for="ig-email">Adresse e-mail</label>
                    <div class="ig-edit-input-wrap">
                        <input type="email"
                               class="ig-edit-input @error('email') is-invalid @enderror"
                               id="ig-email" name="email"
                               value="{{ old('email', $profile->email) }}"
                               autocomplete="email">
                    </div>
                    @error('email')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Bio --}}
                <div class="ig-edit-field">
                    <label class="ig-edit-label" for="ig-bio">Bio</label>
                    <textarea class="ig-edit-textarea @error('bio') is-invalid @enderror"
                              id="ig-bio" name="bio"
                              placeholder="Parle de toi…">{{ old('bio', $profile->bio) }}</textarea>
                    <p class="ig-edit-helper">{{ strlen(old('bio', $profile->bio ?? '')) }} / 150 caractères</p>
                    @error('bio')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- ── Section Sécurité ── --}}
                <div class="ig-edit-section">Changer le mot de passe <span style="font-size:11px;color:#c7c7c7;font-weight:400;text-transform:none;letter-spacing:0">(laisser vide pour ne pas modifier)</span></div>

                {{-- Password --}}
                <div class="ig-edit-field">
                    <label class="ig-edit-label" for="ig-password">Nouveau mot de passe</label>
                    <div class="ig-edit-input-wrap">
                        <input type="password"
                               class="ig-edit-input @error('password') is-invalid @enderror"
                               id="ig-password" name="password"
                               autocomplete="new-password"
                               oninput="updateStrength(this.value)"
                               placeholder="Laisser vide pour ne pas changer">
                        <button type="button" class="ig-pw-toggle"
                                onclick="togglePw('ig-password', this)">Afficher</button>
                    </div>
                    <div class="ig-pw-strength" id="ig-pw-strength" style="display:none;">
                        <div class="ig-pw-strength-bar" id="ig-bar-1"></div>
                        <div class="ig-pw-strength-bar" id="ig-bar-2"></div>
                        <div class="ig-pw-strength-bar" id="ig-bar-3"></div>
                        <div class="ig-pw-strength-bar" id="ig-bar-4"></div>
                    </div>
                    @error('password')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Confirm password --}}
                <div class="ig-edit-field">
                    <label class="ig-edit-label" for="ig-pw-confirm">Confirmer le mot de passe</label>
                    <div class="ig-edit-input-wrap">
                        <input type="password"
                               class="ig-edit-input @error('password_confirmation') is-invalid @enderror"
                               id="ig-pw-confirm" name="password_confirmation"
                               autocomplete="new-password"
                               oninput="checkMatch()"
                               placeholder="Confirmer le nouveau mot de passe">
                        <button type="button" class="ig-pw-toggle"
                                onclick="togglePw('ig-pw-confirm', this)">Afficher</button>
                    </div>
                    <div class="ig-pw-match" id="ig-pw-match"></div>
                    @error('password_confirmation')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="ig-edit-submit" id="ig-submit-btn">
                    Enregistrer les modifications
                </button>

            </form>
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
        const preview  = document.getElementById('ig-avatar-preview');
        const fallback = document.getElementById('ig-avatar-fallback');
        preview.src           = e.target.result;
        preview.style.display = 'block';
        if (fallback) fallback.style.display = 'none';
    };
    reader.readAsDataURL(file);
}

// ── Bio counter ─────────────────────────────────────────
const bioEl = document.getElementById('ig-bio');
const bioHelper = bioEl?.nextElementSibling;
if (bioEl && bioHelper) {
    bioEl.addEventListener('input', function () {
        bioHelper.textContent = `${this.value.length} / 150 caractères`;
    });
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
    b.forEach((bar, i) => { bar.style.background = i < score ? colors[score - 1] : '#dbdbdb'; });
    checkMatch();
}

// ── Password match ──────────────────────────────────────
function checkMatch() {
    const pw      = document.getElementById('ig-password').value;
    const confirm = document.getElementById('ig-pw-confirm').value;
    const el      = document.getElementById('ig-pw-match');
    if (!pw || !confirm) { el.className = 'ig-pw-match'; return; }
    if (pw === confirm) {
        el.className = 'ig-pw-match ok';
        el.innerHTML = '<i class="fa-solid fa-circle-check"></i> Les mots de passe correspondent';
    } else {
        el.className = 'ig-pw-match fail';
        el.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Les mots de passe ne correspondent pas';
    }
}

// ── Submit guard ────────────────────────────────────────
document.getElementById('ig-edit-form').addEventListener('submit', function (e) {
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
    btn.textContent = 'Enregistrement…';
});
</script>
@endsection

</x-master>