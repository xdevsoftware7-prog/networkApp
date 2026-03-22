<x-master title="Publication">

<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ══════════════════════════════════════
   DETAIL PAGE — Instagram split layout
══════════════════════════════════════ */
.ig-detail-page {
    min-height: calc(100vh - 60px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: #000;
    font-family: 'DM Sans', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 14px;
    color: #262626;
    padding: 0;
}

/* Backdrop click to go back */
.ig-detail-backdrop {
    position: fixed; inset: 0;
    background: rgba(0,0,0,.85);
    z-index: 0;
    cursor: pointer;
}

/* Main container */
.ig-detail-container {
    position: relative;
    z-index: 1;
    display: flex;
    width: 100%;
    max-width: 935px;
    max-height: 90vh;
    background: #fff;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 0 0 1px rgba(255,255,255,.05);
}

/* ── Left: image ── */
.ig-detail-image-col {
    flex: 0 0 60%;
    background: #000;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    border-right: 1px solid #dbdbdb;
    min-height: 500px;
}

.ig-detail-image-col img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
}

/* ── Right: info panel ── */
.ig-detail-info-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    overflow: hidden;
    background: #fff;
    max-height: 90vh;
}

/* Header */
.ig-detail-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 16px;
    border-bottom: 1px solid #efefef;
    flex-shrink: 0;
}

.ig-detail-header-left {
    display: flex;
    align-items: center;
    gap: 10px;
}

.ig-detail-avatar {
    width: 32px; height: 32px;
    border-radius: 50%;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 700; font-size: 13px;
    flex-shrink: 0;
}

.ig-detail-username { font-weight: 600; font-size: 14px; }
.ig-detail-date     { font-size: 11px; color: #8e8e8e; }

.ig-detail-more-btn {
    background: none; border: none; cursor: pointer;
    font-size: 18px; color: #262626; padding: 4px 6px;
    line-height: 1;
}

/* Caption (just below header, fixed) */
.ig-detail-caption-wrap {
    padding: 12px 16px 8px;
    border-bottom: 1px solid #efefef;
    flex-shrink: 0;
}

.ig-detail-caption {
    font-size: 14px; line-height: 1.55;
}
.ig-detail-caption .cap-user { font-weight: 600; margin-right: 5px; }

/* Comments scroll area */
.ig-detail-comments {
    flex: 1;
    overflow-y: auto;
    padding: 12px 16px;
    display: flex;
    flex-direction: column;
    gap: 14px;
}

.ig-detail-comments::-webkit-scrollbar { width: 0; }

/* Single comment */
.ig-comment-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
}

.ig-comment-av {
    width: 28px; height: 28px;
    border-radius: 50%;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-weight: 700; font-size: 11px;
    flex-shrink: 0;
}

.ig-comment-body { flex: 1; }
.ig-comment-meta { display: flex; align-items: baseline; gap: 6px; margin-bottom: 2px; }
.ig-comment-user { font-weight: 600; font-size: 13px; }
.ig-comment-time { font-size: 11px; color: #8e8e8e; }
.ig-comment-text { font-size: 14px; line-height: 1.45; color: #262626; }

/* Empty state */
.ig-comments-empty {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 8px;
    color: #8e8e8e;
    font-size: 14px;
    padding: 40px 0;
}
.ig-comments-empty i { font-size: 36px; color: #dbdbdb; }

/* ── Action bar ── */
.ig-detail-actions-wrap {
    border-top: 1px solid #efefef;
    flex-shrink: 0;
}

.ig-detail-actions {
    display: flex; align-items: center;
    padding: 8px 12px 4px; gap: 2px;
}

.ig-det-action-btn {
    background: none; border: none; cursor: pointer;
    padding: 7px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; color: #262626;
    transition: transform .1s;
}
.ig-det-action-btn:hover { transform: scale(1.12); }

/* Reaction picker */
.ig-det-reaction-wrap {
    position: relative; display: inline-flex;
    padding-top: 14px; margin-top: -14px;
}

.ig-det-picker {
    position: absolute;
    bottom: calc(100% + 2px); left: 0;
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 50px;
    padding: 6px 10px; gap: 4px;
    box-shadow: 0 4px 20px rgba(0,0,0,.15);
    white-space: nowrap; z-index: 20;
    display: flex; align-items: center;
    pointer-events: none; opacity: 0;
    transform: translateY(6px) scale(.95);
    transition: opacity .18s, transform .18s;
}
.ig-det-picker.show {
    pointer-events: auto; opacity: 1;
    transform: translateY(0) scale(1);
}
.ig-det-picker button {
    background: none; border: none; cursor: pointer;
    font-size: 22px; padding: 4px; border-radius: 50%;
    transition: transform .15s; line-height: 1;
}
.ig-det-picker button:hover { transform: scale(1.35) translateY(-4px); }

.ig-det-main-btn {
    background: none; border: none; cursor: pointer;
    padding: 7px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px; color: #262626;
    transition: transform .1s;
}
.ig-det-main-btn:hover { transform: scale(1.12); }

@keyframes det-pop {
    0%   { transform: scale(1); }
    40%  { transform: scale(1.45); }
    100% { transform: scale(1); }
}
.det-pop { animation: det-pop .28s cubic-bezier(.175,.885,.32,1.275); }

/* Likes count */
.ig-detail-likes {
    padding: 0 16px 5px;
    font-weight: 600; font-size: 14px;
}

/* Meta (edit/delete) */
.ig-detail-meta {
    display: flex; gap: 4px;
    padding: 0 12px 6px;
}
.ig-detail-meta-btn {
    background: none; border: none; cursor: pointer;
    font-size: 12px; color: #8e8e8e;
    text-decoration: none; padding: 2px 6px;
}
.ig-detail-meta-btn:hover { color: #262626; }
.ig-detail-meta-btn.danger:hover { color: #ed4956; }

/* Comment input */
.ig-detail-comment-form {
    display: flex; align-items: center;
    border-top: 1px solid #efefef;
    padding: 8px 14px; gap: 8px;
}
.ig-det-comment-emoji {
    background: none; border: none; cursor: pointer;
    font-size: 20px; color: #262626; padding: 0;
    flex-shrink: 0;
}
.ig-detail-comment-input {
    flex: 1; border: none; outline: none;
    font-family: inherit; font-size: 14px;
    color: #262626; background: transparent;
}
.ig-detail-comment-input::placeholder { color: #8e8e8e; }
.ig-detail-comment-submit {
    background: none; border: none; cursor: pointer;
    font-weight: 600; font-size: 14px; color: #0095f6; padding: 0;
    opacity: 0; transition: opacity .15s;
    flex-shrink: 0;
}
.ig-detail-comment-input:not(:placeholder-shown) ~ .ig-detail-comment-submit,
.ig-detail-comment-submit:not([style*="opacity: 0"]) { opacity: 1; }

/* ── Back button (mobile) ── */
.ig-detail-back {
    display: none;
    position: fixed; top: 70px; left: 16px;
    background: rgba(0,0,0,.6); color: #fff;
    border: none; border-radius: 50%;
    width: 36px; height: 36px;
    font-size: 18px; cursor: pointer;
    align-items: center; justify-content: center;
    z-index: 100;
}

/* ══════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════ */
@media (max-width: 768px) {
    .ig-detail-backdrop { display: none; }
    .ig-detail-page     { background: #fff; align-items: flex-start; }
    .ig-detail-container {
        flex-direction: column;
        max-height: none;
        border-radius: 0;
        box-shadow: none;
    }
    .ig-detail-image-col {
        flex: none;
        min-height: 300px;
        border-right: none;
        border-bottom: 1px solid #efefef;
    }
    .ig-detail-info-col { max-height: none; }
    .ig-detail-back { display: flex; }
}
</style>

{{-- Back button (mobile) --}}
<button class="ig-detail-back" onclick="history.back()" title="Retour">
    <i class="fa-solid fa-arrow-left"></i>
</button>

<div class="ig-detail-page">
    <div class="ig-detail-backdrop" onclick="history.back()"></div>

    <div class="ig-detail-container">

        {{-- ── LEFT: Image ── --}}
        <div class="ig-detail-image-col">
            <img src="{{ $publication->image ? asset('storage/' . $publication->image) : asset('storage/default_img.png') }}"
                 alt="{{ $publication->titre }}">
        </div>

        {{-- ── RIGHT: Info panel ── --}}
        <div class="ig-detail-info-col">

            {{-- Header --}}
            <div class="ig-detail-header">
                <div class="ig-detail-header-left">
                    <div class="ig-detail-avatar">
                        {{ strtoupper(substr($publication->profile->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="ig-detail-username">{{ $publication->profile->name }}</div>
                        <div class="ig-detail-date">{{ $publication->created_at->diffForHumans() }}</div>
                    </div>
                </div>
                <button class="ig-detail-more-btn">···</button>
            </div>

            {{-- Caption --}}
            @if($publication->titre || $publication->body)
            <div class="ig-detail-caption-wrap">
                <div class="ig-detail-caption">
                    <span class="cap-user">{{ $publication->profile->name }}</span>
                    <strong>{{ $publication->titre }}</strong>
                    @if($publication->body)
                        <span style="font-weight:400;"> {{ $publication->body }}</span>
                    @endif
                </div>
            </div>
            @endif

            {{-- Comments list --}}
            <div class="ig-detail-comments" id="ig-comments-list">
                @forelse($publication->commentaires as $commentaire)
                <div class="ig-comment-row">
                    <div class="ig-comment-av">
                        {{ strtoupper(substr($commentaire->profile->name, 0, 1)) }}
                    </div>
                    <div class="ig-comment-body">
                        <div class="ig-comment-meta">
                            <span class="ig-comment-user">{{ $commentaire->profile->name }}</span>
                            <span class="ig-comment-time">{{ $commentaire->created_at->diffForHumans() }}</span>
                        </div>
                        <div class="ig-comment-text">{{ $commentaire->contenu }}</div>
                    </div>
                </div>
                @empty
                <div class="ig-comments-empty">
                    <i class="fa-regular fa-comment"></i>
                    <strong style="font-size:22px;color:#262626;">Aucun commentaire</strong>
                    <span>Sois le premier à commenter.</span>
                </div>
                @endforelse
            </div>

            {{-- Actions wrap --}}
            <div class="ig-detail-actions-wrap">

                {{-- Action icons --}}
                <div class="ig-detail-actions">

                    {{-- Reaction picker --}}
                    @php
                        $reactions = [
                            'heart'     => ['icon' => 'fa-heart',      'color' => '#ed4956', 'emoji' => '❤️'],
                            'smile'     => ['icon' => 'fa-face-smile',  'color' => '#f5a623', 'emoji' => '😊'],
                            'support'   => ['icon' => 'fa-thumbs-up',   'color' => '#0095f6', 'emoji' => '👍'],
                            'unsupport' => ['icon' => 'fa-thumbs-down', 'color' => '#8e8e8e', 'emoji' => '👎'],
                        ];
                        $userReaction   = $publication->likers->where('id', Auth::id())->first()?->pivot->reaction_type;
                        $totalReactions = $publication->likers->count();
                    @endphp

                    <div class="ig-det-reaction-wrap" id="det-reaction-wrap">

                        <button class="ig-det-main-btn"
                                id="det-main-btn"
                                data-pub-id="{{ $publication->id }}"
                                data-current="{{ $userReaction ?? '' }}"
                                title="Réagir">
                            @if($userReaction && isset($reactions[$userReaction]))
                                <i class="fa-solid {{ $reactions[$userReaction]['icon'] }}"
                                   style="color:{{ $reactions[$userReaction]['color'] }}"></i>
                            @else
                                <i class="fa-regular fa-heart"></i>
                            @endif
                        </button>

                        <div class="ig-det-picker" id="det-picker">
                            @foreach($reactions as $key => $data)
                            <button class="det-picker-btn"
                                    data-type="{{ $key }}"
                                    data-icon="{{ $data['icon'] }}"
                                    data-color="{{ $data['color'] }}"
                                    title="{{ ucfirst($key) }}">
                                {{ $data['emoji'] }}
                            </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Comment --}}
                    <button class="ig-det-action-btn" title="Commenter"
                            onclick="document.getElementById('det-comment-input').focus()">
                        <i class="fa-regular fa-comment"></i>
                    </button>

                    {{-- Share --}}
                    <button class="ig-det-action-btn" title="Partager">
                        <i class="fa-regular fa-paper-plane"></i>
                    </button>
                </div>

                {{-- Like count --}}
                <div class="ig-detail-likes">
                    <span id="det-like-count">{{ $totalReactions }}</span> J'aime
                </div>

                {{-- Edit / Delete --}}
                @canany(['update','delete'], $publication)
                <div class="ig-detail-meta">
                    @can('update', $publication)
                        <a href="{{ route('publications.edit', $publication->id) }}"
                           class="ig-detail-meta-btn">Modifier</a>
                    @endcan
                    @can('delete', $publication)
                        <button class="ig-detail-meta-btn danger"
                                data-bs-toggle="modal"
                                data-bs-target="#det-delete-modal">Supprimer</button>
                    @endcan
                </div>
                @endcanany

                {{-- Comment form --}}
                <form action="{{ route('commentaires.store', $publication->id) }}" method="POST"
                      class="ig-detail-comment-form" id="det-comment-form">
                    @csrf
                    <button type="button" class="ig-det-comment-emoji" title="Emoji">☺</button>
                    <input id="det-comment-input"
                           type="text" name="contenu"
                           class="ig-detail-comment-input"
                           placeholder="Ajouter un commentaire…"
                           required autocomplete="off"
                           oninput="toggleSubmitBtn(this)">
                    <button class="ig-detail-comment-submit"
                            type="submit" id="det-comment-submit"
                            style="opacity:0">Publier</button>
                </form>

            </div>{{-- /actions-wrap --}}
        </div>{{-- /info-col --}}
    </div>{{-- /container --}}
</div>{{-- /page --}}

{{-- ══════════════════ DELETE MODAL ══════════════════ --}}
@can('delete', $publication)
<div class="modal fade" id="det-delete-modal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px">
        <div class="modal-content" style="border-radius:12px;border:none;">
            <div class="modal-header border-0 justify-content-center pt-4">
                <h5 class="modal-title" style="font-size:18px;font-weight:600;">
                    Supprimer la publication ?
                </h5>
            </div>
            <div class="modal-body text-center text-muted" style="font-size:14px;padding-bottom:0;">
                Cette action est irréversible.
            </div>
            <div class="modal-footer flex-column border-0 p-0 mt-3">
                <form action="{{ route('publications.destroy', $publication->id) }}" method="POST" class="w-100">
                    @csrf @method('DELETE')
                    <button class="btn w-100 py-3 text-danger border-top"
                            style="border-radius:0;font-size:14px;font-weight:600;background:none;"
                            type="submit">Supprimer</button>
                </form>
                <button type="button" class="btn w-100 py-3 border-top"
                        style="border-radius:0 0 12px 12px;font-size:14px;"
                        data-bs-dismiss="modal">Annuler</button>
            </div>
        </div>
    </div>
</div>
@endcan

@section('script')
<script>
(function () {
    const REACTION_MAP = @json(collect($reactions)->map(fn($r) => ['icon' => $r['icon'], 'color' => $r['color']]));
    const pubId    = {{ $publication->id }};
    const mainBtn  = document.getElementById('det-main-btn');
    const picker   = document.getElementById('det-picker');
    const wrap     = document.getElementById('det-reaction-wrap');
    const countEl  = document.getElementById('det-like-count');

    function getCSRF() {
        return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    }

    function popAnim(el) {
        el.classList.remove('det-pop');
        void el.offsetWidth;
        el.classList.add('det-pop');
        el.addEventListener('animationend', () => el.classList.remove('det-pop'), { once: true });
    }

    function setActive(iconClass, color) {
        mainBtn.innerHTML = `<i class="fa-solid ${iconClass}" style="color:${color}"></i>`;
        popAnim(mainBtn.querySelector('i'));
    }

    function setEmpty() {
        mainBtn.innerHTML = `<i class="fa-regular fa-heart"></i>`;
    }

    async function sendReaction(type) {
        const res = await fetch(`${pubId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': getCSRF(),
                'Accept': 'application/json',
            },
            body: JSON.stringify({ type }),
        });
        if (!res.ok) throw new Error('server error');
        return res.json(); // { status, type, count }
    }

    function applyResponse(data) {
        countEl.textContent = data.count;
        if (data.status === 'detached') {
            setEmpty();
            mainBtn.dataset.current = '';
        } else if (REACTION_MAP[data.type]) {
            setActive(REACTION_MAP[data.type].icon, REACTION_MAP[data.type].color);
            mainBtn.dataset.current = data.type;
        }
    }

    function revert(prevCurrent, prevCount) {
        countEl.textContent = prevCount;
        mainBtn.dataset.current = prevCurrent;
        if (prevCurrent && REACTION_MAP[prevCurrent]) {
            setActive(REACTION_MAP[prevCurrent].icon, REACTION_MAP[prevCurrent].color);
        } else {
            setEmpty();
        }
    }

    // ── Hover / long-press picker ────────────────────────
    let hoverTimer = null;
    mainBtn.addEventListener('mouseenter', () => {
        hoverTimer = setTimeout(() => picker.classList.add('show'), 350);
    });
    wrap.addEventListener('mouseleave', () => {
        clearTimeout(hoverTimer);
        picker.classList.remove('show');
    });

    let touchTimer = null;
    mainBtn.addEventListener('touchstart', e => {
        touchTimer = setTimeout(() => { picker.classList.add('show'); e.preventDefault(); }, 500);
    }, { passive: false });
    ['touchend','touchcancel'].forEach(ev =>
        mainBtn.addEventListener(ev, () => clearTimeout(touchTimer))
    );

    // ── Main button click ────────────────────────────────
    mainBtn.addEventListener('click', async function () {
        picker.classList.remove('show');
        const prevCurrent = mainBtn.dataset.current;
        const prevCount   = parseInt(countEl.textContent, 10);
        const typeToSend  = prevCurrent || 'heart';

        if (prevCurrent) {
            setEmpty();
            countEl.textContent = Math.max(0, prevCount - 1);
            mainBtn.dataset.current = '';
        } else {
            setActive('fa-heart', '#ed4956');
            countEl.textContent = prevCount + 1;
            mainBtn.dataset.current = 'heart';
        }

        try { applyResponse(await sendReaction(typeToSend)); }
        catch { revert(prevCurrent, prevCount); }
    });

    // ── Picker buttons ───────────────────────────────────
    // On utilise 'mousedown' (avant que le document 'click' se déclenche)
    // pour éviter que le listener outside-click ferme le picker
    // avant que notre handler soit exécuté.
    picker.querySelectorAll('.det-picker-btn').forEach(btn => {
        btn.addEventListener('mousedown', async function (e) {
            e.preventDefault();   // empêche le focus shift
            e.stopPropagation();  // ne remonte pas au document
            picker.classList.remove('show');

            const newType     = btn.dataset.type;
            const prevCurrent = mainBtn.dataset.current;
            const prevCount   = parseInt(countEl.textContent, 10);
            const isSame      = prevCurrent === newType;

            // Optimistic UI
            if (isSame) {
                setEmpty();
                countEl.textContent = Math.max(0, prevCount - 1);
                mainBtn.dataset.current = '';
            } else {
                setActive(btn.dataset.icon, btn.dataset.color);
                if (!prevCurrent) countEl.textContent = prevCount + 1;
                mainBtn.dataset.current = newType;
            }

            try { applyResponse(await sendReaction(newType)); }
            catch { revert(prevCurrent, prevCount); }
        });

        // Aussi sur touchend pour mobile (touchstart ouvre le picker,
        // touchend sur un bouton = sélection)
        btn.addEventListener('touchend', async function (e) {
            e.preventDefault();
            e.stopPropagation();
            picker.classList.remove('show');

            const newType     = btn.dataset.type;
            const prevCurrent = mainBtn.dataset.current;
            const prevCount   = parseInt(countEl.textContent, 10);
            const isSame      = prevCurrent === newType;

            if (isSame) {
                setEmpty();
                countEl.textContent = Math.max(0, prevCount - 1);
                mainBtn.dataset.current = '';
            } else {
                setActive(btn.dataset.icon, btn.dataset.color);
                if (!prevCurrent) countEl.textContent = prevCount + 1;
                mainBtn.dataset.current = newType;
            }

            try { applyResponse(await sendReaction(newType)); }
            catch { revert(prevCurrent, prevCount); }
        });
    });

    // ── Close picker on outside click (exclut le wrap lui-même) ──
    document.addEventListener('click', function (e) {
        if (!wrap.contains(e.target)) {
            picker.classList.remove('show');
        }
    });

    // ── Submit button visibility ─────────────────────────
    window.toggleSubmitBtn = function(input) {
        const btn = document.getElementById('det-comment-submit');
        btn.style.opacity = input.value.trim() ? '1' : '0';
    };

    // ── Optimistic comment append ────────────────────────
    document.getElementById('det-comment-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const input    = document.getElementById('det-comment-input');
        const text     = input.value.trim();
        const list     = document.getElementById('ig-comments-list');
        const empty    = list.querySelector('.ig-comments-empty');

        if (!text) return;

        if (empty) empty.remove();

        const row = document.createElement('div');
        row.className = 'ig-comment-row';
        row.innerHTML = `
            <div class="ig-comment-av">M</div>
            <div class="ig-comment-body">
                <div class="ig-comment-meta">
                    <span class="ig-comment-user">Moi</span>
                    <span class="ig-comment-time">à l'instant</span>
                </div>
                <div class="ig-comment-text">${text}</div>
            </div>`;
        list.appendChild(row);
        list.scrollTop = list.scrollHeight;

        input.value = '';
        document.getElementById('det-comment-submit').style.opacity = '0';

        // Actually submit to server
        const formData = new FormData(this);
        formData.set('contenu', text);
        fetch(this.action, { method: 'POST', body: formData })
            .catch(() => row.remove());
    });
})();
</script>
@endsection

</x-master>