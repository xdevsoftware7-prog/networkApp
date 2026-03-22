<x-master title="Nouvelle publication">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
.ig-create-page {
    min-height: calc(100vh - 60px);
    display: flex;
    align-items: flex-start;
    justify-content: center;
    background: #fafafa;
    font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    padding: 40px 16px 60px;
}

/* ── Card ── */
.ig-create-card {
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    width: 100%;
    max-width: 600px;
    overflow: hidden;
}

/* Header */
.ig-create-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    border-bottom: 1px solid #dbdbdb;
}
.ig-create-header-title {
    font-size: 16px; font-weight: 600; color: #262626;
    flex: 1; text-align: center;
}
.ig-create-header-back {
    background: none; border: none; cursor: pointer;
    font-size: 24px; color: #262626; padding: 0;
    line-height: 1;
    text-decoration: none;
}
.ig-create-header-share {
    background: none; border: none; cursor: pointer;
    font-size: 14px; font-weight: 600; color: #0095f6;
    padding: 0; font-family: 'DM Sans', sans-serif;
}
.ig-create-header-share:hover   { color: #1877f2; }
.ig-create-header-share:disabled { opacity: .5; cursor: default; }

/* ── Drop zone ── */
.ig-drop-zone {
    position: relative;
    width: 100%;
    aspect-ratio: 1;
    background: #fafafa;
    border-bottom: 1px solid #dbdbdb;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 14px;
    cursor: pointer;
    transition: background .15s;
    overflow: hidden;
}
.ig-drop-zone:hover { background: #f0f0f0; }
.ig-drop-zone.has-image:hover { background: transparent; }

.ig-drop-icon {
    font-size: 56px;
    color: #dbdbdb;
    line-height: 1;
}
.ig-drop-title {
    font-size: 22px; font-weight: 300; color: #262626;
}
.ig-drop-subtitle {
    font-size: 14px; color: #8e8e8e;
}
.ig-drop-btn {
    background: #0095f6; color: #fff;
    border: none; border-radius: 8px;
    padding: 8px 18px;
    font-size: 14px; font-weight: 600;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
}
.ig-drop-btn:hover { background: #1877f2; }

/* Preview image */
.ig-drop-preview {
    position: absolute; inset: 0;
    display: none;
}
.ig-drop-preview img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
}
.ig-drop-preview-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,.3);
    display: flex; align-items: center; justify-content: center;
    opacity: 0; transition: opacity .2s;
    gap: 16px;
}
.ig-drop-zone:hover .ig-drop-preview-overlay { opacity: 1; }

.ig-drop-overlay-btn {
    background: rgba(255,255,255,.9);
    border: none; border-radius: 6px;
    padding: 7px 14px;
    font-size: 13px; font-weight: 600;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
    color: #262626;
    transition: background .15s;
}
.ig-drop-overlay-btn:hover { background: #fff; }
.ig-drop-overlay-btn.danger { color: #ed4956; }

/* Drag-over state */
.ig-drop-zone.drag-over {
    background: #e8f4fd;
    border: 2px dashed #0095f6;
}

/* ── Form section ── */
.ig-create-form-body {
    padding: 20px 20px 24px;
}

/* User row */
.ig-create-user-row {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 14px;
}
.ig-create-user-av {
    width: 36px; height: 36px; border-radius: 50%;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: flex; align-items: center; justify-content: center;
    font-size: 14px; font-weight: 700; color: #fff;
    overflow: hidden; flex-shrink: 0;
}
.ig-create-user-av img { width: 100%; height: 100%; object-fit: cover; }
.ig-create-username { font-size: 14px; font-weight: 600; color: #262626; }

/* Inputs */
.ig-create-field { margin-bottom: 14px; }

.ig-create-input,
.ig-create-textarea {
    width: 100%;
    border: none;
    outline: none;
    background: transparent;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px; color: #262626;
    box-sizing: border-box;
    padding: 0;
    resize: none;
}
.ig-create-input::placeholder,
.ig-create-textarea::placeholder { color: #8e8e8e; }
.ig-create-input.is-invalid,
.ig-create-textarea.is-invalid { border-bottom: 1px solid #ed4956; }

.ig-create-textarea { min-height: 80px; line-height: 1.6; }

/* Divider */
.ig-create-divider { height: 1px; background: #efefef; margin: 14px 0; }

/* Char counter */
.ig-create-counter {
    font-size: 12px; color: #c7c7c7;
    text-align: right; margin-top: 4px;
}

/* Extra options (hashtags, location) */
.ig-create-option-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 0;
    border-bottom: 1px solid #efefef;
    cursor: pointer;
}
.ig-create-option-row:last-child { border-bottom: none; }
.ig-create-option-label {
    font-size: 14px; color: #262626;
}
.ig-create-option-row i.arr {
    color: #c7c7c7; font-size: 14px;
}

/* Error */
.ig-auth-error { font-size: 12px; color: #ed4956; margin-top: 4px; }

/* ── Footer (mobile submit) ── */
.ig-create-footer {
    display: none;
    padding: 12px 16px;
    border-top: 1px solid #efefef;
}
.ig-create-footer button {
    width: 100%;
    background: #0095f6; color: #fff;
    border: none; border-radius: 8px;
    padding: 10px 0;
    font-size: 14px; font-weight: 600;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
}

@media (max-width: 600px) {
    .ig-create-page   { padding: 0; }
    .ig-create-card   { border-radius: 0; border: none; min-height: 100vh; }
    .ig-drop-zone     { aspect-ratio: 4/3; }
    .ig-create-footer { display: block; }
}
</style>

<div class="ig-create-page">
    <div class="ig-create-card">

        <form method="POST"
              action="{{ route('publications.store') }}"
              enctype="multipart/form-data"
              id="ig-pub-form">
            @csrf

            {{-- ── Header ── --}}
            <div class="ig-create-header">
                <a href="{{ route('publications.index') }}" class="ig-create-header-back"
                   title="Annuler">✕</a>
                <span class="ig-create-header-title">Nouvelle publication</span>
                <button type="submit" class="ig-create-header-share" id="ig-share-btn">
                    Partager
                </button>
            </div>

            {{-- ── Drop zone / image picker ── --}}
            <div class="ig-drop-zone" id="ig-drop-zone"
                 onclick="triggerFileInput()"
                 ondragover="onDragOver(event)"
                 ondragleave="onDragLeave(event)"
                 ondrop="onDrop(event)">

                {{-- Placeholder --}}
                <div id="ig-drop-placeholder">
                    <div style="text-align:center;display:flex;flex-direction:column;align-items:center;gap:12px;">
                        <div class="ig-drop-icon">🖼️</div>
                        <div class="ig-drop-title">Fais glisser tes photos ici</div>
                        <div class="ig-drop-subtitle">JPG, PNG, WEBP · Max 5 Mo</div>
                        <button type="button" class="ig-drop-btn"
                                onclick="event.stopPropagation(); triggerFileInput()">
                            Sélectionner sur l'appareil
                        </button>
                    </div>
                </div>

                {{-- Preview --}}
                <div class="ig-drop-preview" id="ig-drop-preview">
                    <img id="ig-preview-img" src="" alt="Aperçu">
                    <div class="ig-drop-preview-overlay">
                        <button type="button" class="ig-drop-overlay-btn"
                                onclick="event.stopPropagation(); triggerFileInput()">
                            <i class="fa-solid fa-image"></i> Changer
                        </button>
                        <button type="button" class="ig-drop-overlay-btn danger"
                                onclick="event.stopPropagation(); clearImage()">
                            <i class="fa-solid fa-trash"></i> Supprimer
                        </button>
                    </div>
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
                <p class="ig-auth-error" style="padding:4px 16px 0;">{{ $message }}</p>
            @enderror

            {{-- ── Form body ── --}}
            <div class="ig-create-form-body">

                {{-- User row --}}
                <div class="ig-create-user-row">
                    <div class="ig-create-user-av">
                        @if(Auth::user()->profile?->image)
                            <img src="{{ asset('storage/' . Auth::user()->profile->image) }}" alt="">
                        @else
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        @endif
                    </div>
                    <span class="ig-create-username">{{ Auth::user()->name }}</span>
                </div>

                {{-- Titre --}}
                <div class="ig-create-field">
                    <input type="text"
                           class="ig-create-input @error('titre') is-invalid @enderror"
                           id="ig-titre"
                           name="titre"
                           value="{{ old('titre') }}"
                           placeholder="Ajouter un titre…"
                           maxlength="100"
                           oninput="updateCounter('ig-titre', 'ig-titre-count', 100)">
                    <div class="ig-create-counter">
                        <span id="ig-titre-count">{{ strlen(old('titre', '')) }}</span>/100
                    </div>
                    @error('titre')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="ig-create-divider"></div>

                {{-- Body --}}
                <div class="ig-create-field">
                    <textarea class="ig-create-textarea @error('body') is-invalid @enderror"
                              id="ig-body"
                              name="body"
                              placeholder="Ajouter une description…"
                              maxlength="2200"
                              oninput="updateCounter('ig-body', 'ig-body-count', 2200); autoResize(this)">{{ old('body') }}</textarea>
                    <div class="ig-create-counter">
                        <span id="ig-body-count">{{ strlen(old('body', '')) }}</span>/2200
                    </div>
                    @error('body')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror
                </div>

                <div class="ig-create-divider"></div>

                {{-- Extra options (decorative) --}}
                <div class="ig-create-option-row">
                    <span class="ig-create-option-label">
                        <i class="fa-solid fa-tag" style="color:#8e8e8e;margin-right:10px;"></i>
                        Identifier des personnes
                    </span>
                    <i class="fa-solid fa-chevron-right arr"></i>
                </div>
                <div class="ig-create-option-row">
                    <span class="ig-create-option-label">
                        <i class="fa-solid fa-location-dot" style="color:#8e8e8e;margin-right:10px;"></i>
                        Ajouter un lieu
                    </span>
                    <i class="fa-solid fa-chevron-right arr"></i>
                </div>

            </div>

            {{-- ── Mobile footer ── --}}
            <div class="ig-create-footer">
                <button type="submit">Partager</button>
            </div>

        </form>
    </div>
</div>

@section('script')
<script>
// ── Trigger file input ──────────────────────────────────
function triggerFileInput() {
    document.getElementById('ig-image-input').click();
}

// ── Preview image ───────────────────────────────────────
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        showPreview(e.target.result);
    };
    reader.readAsDataURL(file);
}

function showPreview(src) {
    const preview  = document.getElementById('ig-drop-preview');
    const placeholder = document.getElementById('ig-drop-placeholder');
    const img      = document.getElementById('ig-preview-img');
    const zone     = document.getElementById('ig-drop-zone');

    img.src                   = src;
    preview.style.display     = 'block';
    placeholder.style.display = 'none';
    zone.classList.add('has-image');
}

function clearImage() {
    const preview     = document.getElementById('ig-drop-preview');
    const placeholder = document.getElementById('ig-drop-placeholder');
    const zone        = document.getElementById('ig-drop-zone');

    preview.style.display     = 'none';
    placeholder.style.display = 'block';
    zone.classList.remove('has-image');
    document.getElementById('ig-image-input').value = '';
}

// ── Drag & drop ─────────────────────────────────────────
function onDragOver(e) {
    e.preventDefault();
    document.getElementById('ig-drop-zone').classList.add('drag-over');
}
function onDragLeave(e) {
    document.getElementById('ig-drop-zone').classList.remove('drag-over');
}
function onDrop(e) {
    e.preventDefault();
    document.getElementById('ig-drop-zone').classList.remove('drag-over');
    const file = e.dataTransfer.files[0];
    if (!file || !file.type.startsWith('image/')) return;

    // Inject into file input
    const dt = new DataTransfer();
    dt.items.add(file);
    document.getElementById('ig-image-input').files = dt.files;

    const reader = new FileReader();
    reader.onload = (ev) => showPreview(ev.target.result);
    reader.readAsDataURL(file);
}

// ── Character counter ───────────────────────────────────
function updateCounter(inputId, countId, max) {
    const val = document.getElementById(inputId).value.length;
    document.getElementById(countId).textContent = val;
}

// ── Auto-resize textarea ────────────────────────────────
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = el.scrollHeight + 'px';
}

// ── Disable share on submit ─────────────────────────────
document.getElementById('ig-pub-form').addEventListener('submit', function () {
    const btn = document.getElementById('ig-share-btn');
    btn.disabled    = true;
    btn.textContent = 'Publication…';
});
</script>
@endsection

</x-master>