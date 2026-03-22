@props(['publication'])

@php
    $reactions = [
        'heart' => ['icon' => 'fa-heart', 'color' => '#ed4956', 'emoji' => '❤️'],
        'smile' => ['icon' => 'fa-face-smile', 'color' => '#f5a623', 'emoji' => '😊'],
        'support' => ['icon' => 'fa-thumbs-up', 'color' => '#0095f6', 'emoji' => '👍'],
        'unsupport' => ['icon' => 'fa-thumbs-down', 'color' => '#8e8e8e', 'emoji' => '👎'],
    ];
    $userReaction = $publication->likers->where('id', Auth::id())->first()?->pivot->reaction_type;
    $totalReactions = $publication->likers->count();
@endphp

{{-- ══════════ STYLES (once per page) ══════════ --}}
@once
    <style>
        .ig-card {
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 8px;
            max-width: 470px;
            width: 100%;
            margin: 0 auto 28px;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            font-size: 14px;
            color: #262626;
        }

        /* ── Header ── */
        .ig-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 14px;
        }

        .ig-card-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .ig-card-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: 13px;
            flex-shrink: 0;
        }

        .ig-card-username {
            font-weight: 600;
            font-size: 14px;
            color: #262626;
            line-height: 1.2;
        }

        .ig-card-date {
            font-size: 11px;
            color: #8e8e8e;
        }

        .ig-card-more {
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px 6px;
            color: #262626;
            font-size: 18px;
            line-height: 1;
        }

        /* ── Image ── */
        .ig-card-image-wrap {
            width: 100%;
            background: #000;
            line-height: 0;
        }

        .ig-card-image-wrap img {
            width: 100%;
            max-height: 585px;
            object-fit: contain;
            display: block;
        }

        /* ── Action bar ── */
        .ig-card-actions {
            display: flex;
            align-items: center;
            padding: 8px 12px 4px;
            gap: 2px;
        }

        .ig-action-icon {
            background: none;
            border: none;
            cursor: pointer;
            padding: 7px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #262626;
            transition: transform .1s ease;
            text-decoration: none;
        }

        .ig-action-icon:hover {
            transform: scale(1.12);
            color: #262626;
        }

        /* ── Reaction picker ── */
        .ig-reaction-wrap {
            position: relative;
            display: inline-flex;
            /* pont invisible : la souris reste dans le wrap en allant vers le picker */
            padding-top: 14px;
            margin-top: -14px;
        }

        .ig-reaction-picker {
            position: absolute;
            bottom: calc(100% + 2px);
            /* gap réduit, couvert par le padding-top du wrap */
            left: 0;
            background: #fff;
            border: 1px solid #dbdbdb;
            border-radius: 50px;
            padding: 6px 10px;
            gap: 4px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, .15);
            white-space: nowrap;
            z-index: 20;
            align-items: center;
            pointer-events: none;
            opacity: 0;
            transform: translateY(6px) scale(.95);
            transition: opacity .18s ease, transform .18s ease;
            display: flex;
        }

        .ig-reaction-picker.show {
            pointer-events: auto;
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        .ig-reaction-picker button {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 22px;
            padding: 4px;
            border-radius: 50%;
            transition: transform .15s ease;
            line-height: 1;
        }

        .ig-reaction-picker button:hover {
            transform: scale(1.35) translateY(-4px);
        }

        /* ── Main reaction button ── */
        .ig-main-reaction-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 7px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: #262626;
            transition: transform .1s ease;
        }

        .ig-main-reaction-btn:hover {
            transform: scale(1.12);
        }

        @keyframes ig-pop {
            0% {
                transform: scale(1);
            }

            40% {
                transform: scale(1.45);
            }

            100% {
                transform: scale(1);
            }
        }

        .ig-pop-anim {
            animation: ig-pop .28s cubic-bezier(.175, .885, .32, 1.275);
        }

        /* ── Counts / text ── */
        .ig-card-likes {
            padding: 0 16px 5px;
            font-weight: 600;
            font-size: 14px;
        }

        .ig-card-caption {
            padding: 0 16px 5px;
            line-height: 1.55;
            font-size: 14px;
        }

        .ig-card-caption .cap-user {
            font-weight: 600;
            margin-right: 5px;
        }

        .ig-card-comments-link {
            display: block;
            padding: 0 16px 6px;
            color: #8e8e8e;
            text-decoration: none;
            font-size: 14px;
        }

        .ig-card-comments-link:hover {
            color: #262626;
        }

        /* ── Comment form ── */
        .ig-card-comment-form {
            display: flex;
            align-items: center;
            border-top: 1px solid #efefef;
            padding: 8px 14px;
            gap: 8px;
        }

        .ig-card-comment-input {
            flex: 1;
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 14px;
            color: #262626;
            background: transparent;
        }

        .ig-card-comment-input::placeholder {
            color: #8e8e8e;
        }

        .ig-card-comment-submit {
            background: none;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            color: #0095f6;
            padding: 0;
        }

        .ig-card-comment-submit:hover {
            color: #00376b;
        }

        /* ── Meta (edit/delete) ── */
        .ig-card-meta {
            display: flex;
            justify-content: flex-end;
            gap: 4px;
            padding: 4px 14px 10px;
        }

        .ig-meta-link {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 12px;
            color: #8e8e8e;
            text-decoration: none;
            padding: 2px 6px;
        }

        .ig-meta-link:hover {
            color: #262626;
        }

        .ig-meta-link.danger:hover {
            color: #ed4956;
        }
    </style>
@endonce

{{-- ══════════════════ CARD ══════════════════ --}}
<div class="ig-card" id="ig-card-{{ $publication->id }}">

    {{-- Header --}}
    <div class="ig-card-header">
        <div class="ig-card-header-left">
            <div class="ig-card-avatar">
                {{ strtoupper(substr($publication->profile->name, 0, 1)) }}
            </div>
            <div>
                <div class="ig-card-username">{{ $publication->profile->name }}</div>
                <div class="ig-card-date">{{ $publication->created_at->diffForHumans() }}</div>
            </div>
        </div>
        <button class="ig-card-more">···</button>
    </div>

    {{-- Image --}}
    <div class="ig-card-image-wrap">
        <img src="{{ $publication->image ? asset('storage/' . $publication->image) : asset('storage/default_img.png') }}"
            alt="{{ $publication->titre }}">
    </div>

    {{-- Action bar --}}
    <div class="ig-card-actions">

        {{-- Reaction wrap --}}
        <div class="ig-reaction-wrap" id="reaction-wrap-{{ $publication->id }}">

            {{-- Main button --}}
            <button class="ig-main-reaction-btn" id="main-btn-{{ $publication->id }}"
                data-pub-id="{{ $publication->id }}" data-current="{{ $userReaction ?? '' }}" title="Réagir">
                @if ($userReaction && isset($reactions[$userReaction]))
                    <i class="fa-solid {{ $reactions[$userReaction]['icon'] }}"
                        style="color:{{ $reactions[$userReaction]['color'] }}"></i>
                @else
                    <i class="fa-regular fa-heart"></i>
                @endif
            </button>

            {{-- Picker --}}
            <div class="ig-reaction-picker" id="picker-{{ $publication->id }}">
                @foreach ($reactions as $key => $data)
                    <button class="ig-picker-btn" data-pub-id="{{ $publication->id }}" data-type="{{ $key }}"
                        data-icon="{{ $data['icon'] }}" data-color="{{ $data['color'] }}"
                        title="{{ ucfirst($key) }}">
                        {{ $data['emoji'] }}
                    </button>
                @endforeach
            </div>
        </div>

        {{-- Comment --}}
        <button class="ig-action-icon" title="Commenter"
            onclick="document.getElementById('comment-input-{{ $publication->id }}').focus()">
            <i class="fa-regular fa-comment"></i>
        </button>

        {{-- Share --}}
        <button class="ig-action-icon" title="Partager">
            <i class="fa-regular fa-paper-plane"></i>
        </button>
    </div>

    {{-- Like count --}}
    <div class="ig-card-likes">
        <span id="like-count-{{ $publication->id }}">{{ $totalReactions }}</span> J'aime
    </div>

    {{-- Caption --}}
    @if ($publication->titre || $publication->body)
        <div class="ig-card-caption">
            <span class="cap-user">{{ $publication->profile->name }}</span>
            <strong>{{ $publication->titre }}</strong>
            @if ($publication->body)
                <span style="font-weight:400;"> {{ $publication->body }}</span>
            @endif
        </div>
    @endif

    {{-- Comments link --}}
    <a href="{{ route('publications.show', $publication->id) }}" class="ig-card-comments-link">
        Voir les {{ $publication->commentaires->count() }} commentaires
    </a>

    {{-- Comment form --}}
    <form action="{{ route('commentaires.store', $publication->id) }}" method="POST" class="ig-card-comment-form">
        @csrf
        <input id="comment-input-{{ $publication->id }}" type="text" name="contenu" class="ig-card-comment-input"
            placeholder="Ajouter un commentaire…" required autocomplete="off">
        <button class="ig-card-comment-submit" type="submit">Publier</button>
    </form>

    {{-- Edit / Delete --}}
    @canany(['update', 'delete'], $publication)
        <div class="ig-card-meta">
            @can('update', $publication)
                <a href="{{ route('publications.edit', $publication->id) }}" class="ig-meta-link">Modifier</a>
            @endcan
            @can('delete', $publication)
                <button class="ig-meta-link danger" data-bs-toggle="modal"
                    data-bs-target="#delete_{{ $publication->id }}">Supprimer</button>
            @endcan
        </div>
    @endcanany
</div>

{{-- ══════════════════ DELETE MODAL ══════════════════ --}}
@can('delete', $publication)
    <div class="modal fade" id="delete_{{ $publication->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width:400px">
            <div class="modal-content" style="border-radius:12px;border:none;">
                <div class="modal-header border-0 justify-content-center pt-4">
                    <h5 class="modal-title" style="font-size:18px;font-weight:600;">Supprimer la publication ?</h5>
                </div>
                <div class="modal-body text-center text-muted" style="font-size:14px;padding-bottom:0;">
                    Cette action est irréversible.
                </div>
                <div class="modal-footer flex-column border-0 p-0 mt-3">
                    <form action="{{ route('publications.destroy', $publication->id) }}" method="POST" class="w-100">
                        @csrf @method('DELETE')
                        <button class="btn w-100 py-3 text-danger border-top"
                            style="border-radius:0;font-size:14px;font-weight:600;background:none;" type="submit">
                            Supprimer
                        </button>
                    </form>
                    <button type="button" class="btn w-100 py-3 border-top"
                        style="border-radius:0 0 12px 12px;font-size:14px;" data-bs-dismiss="modal">Annuler</button>
                </div>
            </div>
        </div>
    </div>
@endcan

{{-- ══════════════════ JS (once per page) ══════════════════ --}}

<script>
    (function() {
        // Map de toutes les réactions disponibles (injecté depuis PHP)
        const REACTION_MAP = @json(collect($reactions)->map(fn($r) => ['icon' => $r['icon'], 'color' => $r['color']]));

        function getCSRF() {
            return document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        }

        function popAnim(iconEl) {
            iconEl.classList.remove('ig-pop-anim');
            void iconEl.offsetWidth;
            iconEl.classList.add('ig-pop-anim');
            iconEl.addEventListener('animationend', () => iconEl.classList.remove('ig-pop-anim'), {
                once: true
            });
        }

        function setActiveIcon(mainBtn, iconClass, color) {
            mainBtn.innerHTML = `<i class="fa-solid ${iconClass}" style="color:${color}"></i>`;
            popAnim(mainBtn.querySelector('i'));
        }

        function setEmptyHeart(mainBtn) {
            mainBtn.innerHTML = `<i class="fa-regular fa-heart"></i>`;
        }

        /**
         * Envoie la réaction au contrôleur Laravel.
         * Le contrôleur attend : { type: 'heart'|'smile'|... }
         * Il retourne  : { status: 'attached'|'detached', type: string, count: int }
         */
        async function sendReaction(pubId, reactionType) {
            const res = await fetch(`/${pubId}/like`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': getCSRF(),
                    'Accept': 'application/json',
                },
                body: JSON.stringify({
                    type: reactionType
                }),
            });
            if (!res.ok) throw new Error('server error');
            return res.json(); // { status, type, count }
        }

        /** Met à jour l'UI après la réponse du serveur */
        function applyServerResponse(mainBtn, countEl, data) {
            countEl.textContent = data.count;
            if (data.status === 'detached') {
                setEmptyHeart(mainBtn);
                mainBtn.dataset.current = '';
            } else if (REACTION_MAP[data.type]) {
                setActiveIcon(mainBtn, REACTION_MAP[data.type].icon, REACTION_MAP[data.type].color);
                mainBtn.dataset.current = data.type;
            }
        }

        /** Restaure l'UI à l'état précédent en cas d'erreur réseau */
        function revertUI(mainBtn, countEl, prevCurrent, prevCount) {
            countEl.textContent = prevCount;
            mainBtn.dataset.current = prevCurrent;
            if (prevCurrent && REACTION_MAP[prevCurrent]) {
                setActiveIcon(mainBtn, REACTION_MAP[prevCurrent].icon, REACTION_MAP[prevCurrent].color);
            } else {
                setEmptyHeart(mainBtn);
            }
        }

        function initCard(pubId) {
            const mainBtn = document.getElementById(`main-btn-${pubId}`);
            const picker = document.getElementById(`picker-${pubId}`);
            const wrap = document.getElementById(`reaction-wrap-${pubId}`);
            const countEl = document.getElementById(`like-count-${pubId}`);

            if (!mainBtn || !picker || !wrap || !countEl) return;

            // ── Show picker on hover (desktop) ──────────────
            let hoverTimer = null;
            mainBtn.addEventListener('mouseenter', () => {
                hoverTimer = setTimeout(() => picker.classList.add('show'), 350);
            });
            wrap.addEventListener('mouseleave', () => {
                clearTimeout(hoverTimer);
                picker.classList.remove('show');
            });

            // ── Show picker on long-press (mobile) ──────────
            let touchTimer = null;
            mainBtn.addEventListener('touchstart', e => {
                touchTimer = setTimeout(() => {
                    picker.classList.add('show');
                    e.preventDefault();
                }, 500);
            }, {
                passive: false
            });
            ['touchend', 'touchcancel'].forEach(ev =>
                mainBtn.addEventListener(ev, () => clearTimeout(touchTimer))
            );

            // ── Main button: quick tap ──────────────────────
            // • Si une réaction est active  → envoie ce même type → controller detach
            // • Si aucune réaction active   → envoie 'heart'      → controller attach
            mainBtn.addEventListener('click', async function() {
                picker.classList.remove('show');

                const prevCurrent = mainBtn.dataset.current; // '' | 'heart' | 'smile' | ...
                const prevCount = parseInt(countEl.textContent, 10);
                const typeToSend = prevCurrent || 'heart'; // toggle si actif, sinon heart

                // Optimistic UI
                if (prevCurrent) {
                    // réaction active → va être supprimée (detach)
                    setEmptyHeart(mainBtn);
                    countEl.textContent = Math.max(0, prevCount - 1);
                    mainBtn.dataset.current = '';
                } else {
                    // aucune réaction → va ajouter heart
                    setActiveIcon(mainBtn, 'fa-heart', '#ed4956');
                    countEl.textContent = prevCount + 1;
                    mainBtn.dataset.current = 'heart';
                }

                try {
                    const data = await sendReaction(pubId, typeToSend);
                    applyServerResponse(mainBtn, countEl, data);
                } catch {
                    revertUI(mainBtn, countEl, prevCurrent, prevCount);
                }
            });

            // ── Picker buttons ───────────────────────────────
            picker.querySelectorAll('.ig-picker-btn').forEach(btn => {
                btn.addEventListener('click', async function(e) {
                    e.stopPropagation();
                    picker.classList.remove('show');

                    const newType = btn.dataset.type;
                    const icon = btn.dataset.icon;
                    const color = btn.dataset.color;
                    const prevCurrent = mainBtn.dataset.current;
                    const prevCount = parseInt(countEl.textContent, 10);
                    // isSame → le controller va detach
                    const isSame = prevCurrent === newType;

                    // Optimistic UI
                    if (isSame) {
                        setEmptyHeart(mainBtn);
                        countEl.textContent = Math.max(0, prevCount - 1);
                        mainBtn.dataset.current = '';
                    } else {
                        setActiveIcon(mainBtn, icon, color);
                        if (!prevCurrent) countEl.textContent = prevCount + 1;
                        mainBtn.dataset.current = newType;
                    }

                    try {
                        const data = await sendReaction(pubId, newType);
                        applyServerResponse(mainBtn, countEl, data);
                    } catch {
                        revertUI(mainBtn, countEl, prevCurrent, prevCount);
                    }
                });
            });
        }

        // ── Init all cards already in the DOM ───────────────
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.ig-reaction-wrap').forEach(wrap => {
                const pubId = wrap.id.replace('reaction-wrap-', '');
                initCard(pubId);
            });

            // Close picker on outside click
            document.addEventListener('click', () => {
                document.querySelectorAll('.ig-reaction-picker.show')
                    .forEach(p => p.classList.remove('show'));
            });
        });
    })();
</script>
