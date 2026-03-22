<x-master title="Modifier la publication">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
.ig-edit-pub-page {
    min-height: calc(100vh - 60px);
    display: flex;
    align-items: flex-start;
    justify-content: center;
    background: #fafafa;
    font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    padding: 40px 16px 60px;
}

/* ── Card ── */
.ig-edit-pub-card {
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    width: 100%;
    max-width: 700px;
    overflow: hidden;
}

/* ── Header ── */
.ig-edit-pub-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    border-bottom: 1px solid #dbdbdb;
}
.ig-edit-pub-header-title {
    font-size: 16px; font-weight: 600; color: #262626;
    flex: 1; text-align: center;
}
.ig-edit-pub-back {
    font-size: 24px; color: #262626;
    background: none; border: none; cursor: pointer;
    line-height: 1; text-decoration: none;
}
.ig-edit-pub-save {
    background: none; border: none; cursor: pointer;
    font-size: 14px; font-weight: 600; color: #0095f6;
    padding: 0; font-family: 'DM Sans', sans-serif;
}
.ig-edit-pub-save:hover    { color: #1877f2; }
.ig-edit-pub-save:disabled { opacity: .5; cursor: default; }

/* ── Body: split layout ── */
.ig-edit-pub-body {
    display: flex;
    min-height: 400px;
}

/* Left: image panel */
.ig-edit-pub-image-col {
    flex: 0 0 55%;
    background: #000;
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    border-right: 1px solid #dbdbdb;
    overflow: hidden;
    cursor: pointer;
}

.ig-edit-pub-image-col img#ig-preview-img {
    width: 100%; height: 100%;
    object-fit: contain; display: block;
    max-height: 420px;
}

/* Change overlay */
.ig-edit-image-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,.4);
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    gap: 10px;
    opacity: 0; transition: opacity .2s;
}
.ig-edit-pub-image-col:hover .ig-edit-image-overlay { opacity: 1; }

.ig-edit-overlay-btn {
    background: rgba(255,255,255,.9);
    border: none; border-radius: 6px;
    padding: 7px 16px;
    font-size: 13px; font-weight: 600;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
    color: #262626; display: flex; align-items: center; gap: 6px;
}
.ig-edit-overlay-btn:hover { background: #fff; }

/* Right: form panel */
.ig-edit-pub-form-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    padding: 20px;
    overflow: auto;
}

/* User row */
.ig-edit-user-row {
    display: flex; align-items: center; gap: 10px;
    margin-bottom: 16px;
}
.ig-edit-user-av {
    width: 32px; height: 32px; border-radius: 50%;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: flex; align-items: center; justify-content: center;
    font-size: 13px; font-weight: 700; color: #fff;
    overflow: hidden; flex-shrink: 0;
}
.ig-edit-user-av img { width: 100%; height: 100%; object-fit: cover; }
.ig-edit-username { font-size: 14px; font-weight: 600; color: #262626; }

/* Fields */
.ig-edit-field { margin-bottom: 14px; }

.ig-edit-input,
.ig-edit-textarea {
    width: 100%;
    border: none; outline: none;
    background: transparent;
    font-family: 'DM Sans', sans-serif;
    font-size: 14px; color: #262626;
    box-sizing: border-box; padding: 0;
    resize: none;
}
.ig-edit-input::placeholder,
.ig-edit-textarea::placeholder { color: #8e8e8e; }
.ig-edit-input.is-invalid,
.ig-edit-textarea.is-invalid { border-bottom: 1px solid #ed4956; }
.ig-edit-textarea { min-height: 90px; line-height: 1.6; }

/* Counter */
.ig-edit-counter { font-size: 12px; color: #c7c7c7; text-align: right; margin-top: 4px; }

/* Divider */
.ig-edit-divider { height: 1px; background: #efefef; margin: 12px 0; }

/* Changed badge */
.ig-edit-changed-badge {
    display: none;
    background: #fff3cd;
    border: 1px solid #ffc107;
    border-radius: 4px;
    padding: 6px 10px;
    font-size: 12px; color: #856404;
    margin-bottom: 12px;
    align-items: center; gap: 6px;
}
.ig-edit-changed-badge.show { display: flex; }

/* Current image info */
.ig-edit-image-info {
    font-size: 12px; color: #8e8e8e;
    margin-top: 8px; text-align: center;
}

/* Error */
.ig-auth-error { font-size: 12px; color: #ed4956; margin-top: 4px; }

/* Option rows */
.ig-edit-option-row {
    display: flex; align-items: center;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #efefef;
    cursor: pointer;
}
.ig-edit-option-row:last-child { border-bottom: none; }
.ig-edit-option-label { font-size: 13px; color: #262626; }
.ig-edit-option-row i.arr { color: #c7c7c7; font-size: 13px; }

/* Mobile footer */
.ig-edit-pub-footer {
    display: none;
    padding: 12px 16px;
    border-top: 1px solid #efefef;
}
.ig-edit-pub-footer button {
    width: 100%;
    background: #0095f6; color: #fff;
    border: none; border-radius: 8px;
    padding: 10px 0;
    font-size: 14px; font-weight: 600;
    cursor: pointer; font-family: 'DM Sans', sans-serif;
}

@media (max-width: 640px) {
    .ig-edit-pub-page  { padding: 0; }
    .ig-edit-pub-card  { border-radius: 0; border: none; min-height: 100vh; }
    .ig-edit-pub-body  { flex-direction: column; }
    .ig-edit-pub-image-col {
        flex: none; border-right: none;
        border-bottom: 1px solid #dbdbdb;
        min-height: 280px;
    }
    .ig-edit-pub-image-col img#ig-preview-img { max-height: 280px; }
    .ig-edit-pub-footer { display: block; }
}
</style>

<div class="ig-edit-pub-page">
    <div class="ig-edit-pub-card">

        <form method="POST"
              action="{{ route('publications.update', $publication->id) }}"
              enctype="multipart/form-data"
              id="ig-edit-pub-form">
            @csrf
            @method('PUT')

            {{-- ── Header ── --}}
            <div class="ig-edit-pub-header">
                <a href="{{ route('publications.show', $publication->id) }}"
                   class="ig-edit-pub-back" title="Annuler">✕</a>
                <span class="ig-edit-pub-header-title">Modifier la publication</span>
                <button type="submit" class="ig-edit-pub-save" id="ig-save-btn">
                    Terminé
                </button>
            </div>

            {{-- ── Body ── --}}
            <div class="ig-edit-pub-body">

                {{-- Left: image ── --}}
                <div class="ig-edit-pub-image-col"
                     onclick="document.getElementById('ig-image-input').click()">

                    <img id="ig-preview-img"
                         src="{{ $publication->image ? asset('storage/' . $publication->image) : asset('storage/default_img.png') }}"
                         alt="{{ $publication->titre }}">

                    <div class="ig-edit-image-overlay">
                        <button type="button" class="ig-edit-overlay-btn">
                            <i class="fa-solid fa-image"></i> Changer l'image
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

                {{-- Right: form ── --}}
                <div class="ig-edit-pub-form-col">

                    {{-- User row --}}
                    <div class="ig-edit-user-row">
                        <div class="ig-edit-user-av">
                            @if($publication->profile?->image)
                                <img src="{{ asset('storage/' . $publication->profile->image) }}" alt="">
                            @else
                                {{ strtoupper(substr($publication->profile->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="ig-edit-username">{{ $publication->profile->name }}</span>
                    </div>

                    {{-- Changed badge --}}
                    <div class="ig-edit-changed-badge" id="ig-changed-badge">
                        <i class="fa-solid fa-circle-info"></i>
                        Des modifications ont été apportées
                    </div>

                    {{-- Titre --}}
                    <div class="ig-edit-field">
                        <input type="text"
                               class="ig-edit-input @error('titre') is-invalid @enderror"
                               id="ig-titre" name="titre"
                               value="{{ old('titre', $publication->titre) }}"
                               placeholder="Ajouter un titre…"
                               maxlength="100"
                               oninput="updateCounter('ig-titre','ig-titre-count',100); markChanged()">
                        <div class="ig-edit-counter">
                            <span id="ig-titre-count">{{ strlen(old('titre', $publication->titre ?? '')) }}</span>/100
                        </div>
                        @error('titre')
                            <p class="ig-auth-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="ig-edit-divider"></div>

                    {{-- Body --}}
                    <div class="ig-edit-field">
                        <textarea class="ig-edit-textarea @error('body') is-invalid @enderror"
                                  id="ig-body" name="body"
                                  placeholder="Ajouter une description…"
                                  maxlength="2200"
                                  oninput="updateCounter('ig-body','ig-body-count',2200); autoResize(this); markChanged()">{{ old('body', $publication->body) }}</textarea>
                        <div class="ig-edit-counter">
                            <span id="ig-body-count">{{ strlen(old('body', $publication->body ?? '')) }}</span>/2200
                        </div>
                        @error('body')
                            <p class="ig-auth-error">{{ $message }}</p>
                        @enderror
                    </div>

                    @error('image')
                        <p class="ig-auth-error">{{ $message }}</p>
                    @enderror

                    <div class="ig-edit-divider"></div>

                    {{-- Extra options (decorative) --}}
                    <div class="ig-edit-option-row">
                        <span class="ig-edit-option-label">
                            <i class="fa-solid fa-tag" style="color:#8e8e8e;margin-right:8px;"></i>
                            Identifier des personnes
                        </span>
                        <i class="fa-solid fa-chevron-right arr"></i>
                    </div>
                    <div class="ig-edit-option-row">
                        <span class="ig-edit-option-label">
                            <i class="fa-solid fa-location-dot" style="color:#8e8e8e;margin-right:8px;"></i>
                            Modifier le lieu
                        </span>
                        <i class="fa-solid fa-chevron-right arr"></i>
                    </div>

                    {{-- Publication date info --}}
                    <p style="font-size:12px;color:#c7c7c7;margin-top:auto;padding-top:16px;">
                        Publié {{ $publication->created_at->diffForHumans() }}
                    </p>

                </div>{{-- /form-col --}}
            </div>{{-- /body --}}

            {{-- Mobile footer --}}
            <div class="ig-edit-pub-footer">
                <button type="submit">Enregistrer</button>
            </div>

        </form>
    </div>
</div>

@section('script')
<script>
// ── Preview image ───────────────────────────────────────
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (e) {
        document.getElementById('ig-preview-img').src = e.target.result;
        markChanged();
    };
    reader.readAsDataURL(file);
}

// ── Character counter ───────────────────────────────────
function updateCounter(inputId, countId, max) {
    document.getElementById(countId).textContent =
        document.getElementById(inputId).value.length;
}

// ── Auto-resize textarea ────────────────────────────────
function autoResize(el) {
    el.style.height = 'auto';
    el.style.height = el.scrollHeight + 'px';
}

// Auto-resize on load
window.addEventListener('DOMContentLoaded', () => {
    const ta = document.getElementById('ig-body');
    if (ta) autoResize(ta);
});

// ── Changed badge ───────────────────────────────────────
function markChanged() {
    document.getElementById('ig-changed-badge').classList.add('show');
}

// ── Disable on submit ───────────────────────────────────
document.getElementById('ig-edit-pub-form').addEventListener('submit', function () {
    const btn       = document.getElementById('ig-save-btn');
    btn.disabled    = true;
    btn.textContent = 'Enregistrement…';
});
</script>
@endsection

</x-master>