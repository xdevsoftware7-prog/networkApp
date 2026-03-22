@props(['profile'])

@once
<style>
/* ══════════════════════════════════════
   INSTAGRAM-STYLE PROFILE CARD
══════════════════════════════════════ */
.ig-profile-card {
    max-width: 935px;
    width: 100%;
    margin: 0 auto;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
                 Helvetica, Arial, sans-serif;
    font-size: 14px;
    color: #262626;
}

/* ── Header section ── */
.ig-profile-header {
    display: flex;
    align-items: flex-start;
    gap: 60px;
    padding: 30px 0 24px;
    border-bottom: 1px solid #dbdbdb;
}

/* Avatar */
.ig-profile-avatar-wrap {
    flex-shrink: 0;
    position: relative;
}

.ig-profile-avatar-ring {
    width: 150px; height: 150px;
    border-radius: 50%;
    padding: 3px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: inline-flex;
    align-items: center; justify-content: center;
    cursor: pointer;
}

.ig-profile-avatar-inner {
    width: 100%; height: 100%;
    border-radius: 50%;
    border: 3px solid #fff;
    overflow: hidden;
    background: #fafafa;
    display: flex; align-items: center; justify-content: center;
}

.ig-profile-avatar-inner img {
    width: 100%; height: 100%;
    object-fit: cover; display: block;
}

.ig-profile-avatar-fallback {
    font-size: 52px; font-weight: 700; color: #fff;
    background: linear-gradient(135deg,#833ab4,#e1306c,#f77737);
    width: 100%; height: 100%;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
}

/* Info col */
.ig-profile-info {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 16px;
    padding-top: 8px;
}

/* Username row */
.ig-profile-username-row {
    display: flex;
    align-items: center;
    gap: 16px;
    flex-wrap: wrap;
}

.ig-profile-username {
    font-size: 20px;
    font-weight: 300;
    color: #262626;
    line-height: 1;
}

/* Action buttons */
.ig-profile-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.ig-profile-btn {
    padding: 6px 16px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    border: 1px solid #dbdbdb;
    background: #fff;
    color: #262626;
    text-decoration: none;
    display: inline-flex; align-items: center; gap: 6px;
    transition: background .15s;
    font-family: inherit;
}
.ig-profile-btn:hover   { background: #f5f5f5; color: #262626; }
.ig-profile-btn.danger  { color: #ed4956; border-color: #ed4956; }
.ig-profile-btn.danger:hover { background: #fff0f0; }

/* Stats row */
.ig-profile-stats {
    display: flex;
    gap: 40px;
}

.ig-profile-stat {
    display: flex;
    align-items: baseline;
    gap: 4px;
    font-size: 16px;
}
.ig-profile-stat-num   { font-weight: 600; }
.ig-profile-stat-label { color: #262626; font-weight: 400; }

/* Name + bio */
.ig-profile-bio-block { line-height: 1; }
.ig-profile-fullname  { font-weight: 600; font-size: 14px; margin-bottom: 6px; }
.ig-profile-email     { font-size: 13px; color: #8e8e8e; margin-bottom: 6px; }
.ig-profile-bio       { font-size: 14px; color: #262626; line-height: 1.55; white-space: pre-line; }

/* ── Publications grid ── */
.ig-profile-grid-header {
    display: flex;
    justify-content: center;
    gap: 40px;
    border-top: 1px solid #dbdbdb;
    margin-top: 4px;
}

.ig-profile-grid-tab {
    display: flex; align-items: center; gap: 6px;
    padding: 14px 0;
    font-size: 12px; font-weight: 600;
    letter-spacing: 1px; text-transform: uppercase;
    color: #8e8e8e;
    border-top: 1px solid transparent;
    margin-top: -1px;
    cursor: pointer;
    text-decoration: none;
}
.ig-profile-grid-tab.active {
    color: #262626;
    border-top-color: #262626;
}
.ig-profile-grid-tab i { font-size: 13px; }

/* Publications grid */
.ig-profile-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 3px;
    margin-top: 4px;
}

.ig-profile-grid-item {
    aspect-ratio: 1;
    overflow: hidden;
    position: relative;
    background: #efefef;
    cursor: pointer;
}

.ig-profile-grid-item img {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
    transition: transform .3s ease;
}
.ig-profile-grid-item:hover img { transform: scale(1.04); }

.ig-profile-grid-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,.3);
    display: flex; align-items: center; justify-content: center;
    gap: 24px;
    opacity: 0;
    transition: opacity .2s;
    color: #fff; font-weight: 600; font-size: 16px;
}
.ig-profile-grid-item:hover .ig-profile-grid-overlay { opacity: 1; }
.ig-profile-grid-overlay span { display: flex; align-items: center; gap: 6px; }

/* Empty grid */
.ig-profile-empty {
    grid-column: 1 / -1;
    display: flex; flex-direction: column;
    align-items: center; justify-content: center;
    padding: 60px 0; gap: 12px;
    color: #8e8e8e;
}
.ig-profile-empty i { font-size: 48px; color: #dbdbdb; }
.ig-profile-empty strong { font-size: 22px; color: #262626; }

/* ── Responsive ── */
@media (max-width: 735px) {
    .ig-profile-header {
        flex-direction: column;
        align-items: center;
        gap: 20px;
        padding: 20px 16px 20px;
        text-align: center;
    }
    .ig-profile-username-row { justify-content: center; }
    .ig-profile-actions      { justify-content: center; }
    .ig-profile-stats        { justify-content: center; gap: 24px; }
    .ig-profile-avatar-ring  { width: 86px; height: 86px; }
    .ig-profile-avatar-fallback { font-size: 32px; }
    .ig-profile-grid         { gap: 1px; }
}
</style>
@endonce

{{-- ══════════════════ PROFILE CARD ══════════════════ --}}
<div class="ig-profile-card">

    {{-- ── Header ── --}}
    <div class="ig-profile-header">

        {{-- Avatar --}}
        <div class="ig-profile-avatar-wrap">
            <div class="ig-profile-avatar-ring">
                <div class="ig-profile-avatar-inner">
                    @if($profile->image)
                        <img src="{{ asset('storage/' . $profile->image) }}"
                             alt="{{ $profile->name }}">
                    @else
                        <div class="ig-profile-avatar-fallback">
                            {{ strtoupper(substr($profile->name, 0, 1)) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Info --}}
        <div class="ig-profile-info">

            {{-- Username + actions --}}
            <div class="ig-profile-username-row">
                <span class="ig-profile-username">{{ $profile->name }}</span>
                <div class="ig-profile-actions">
                    <a href="{{ route('profiles.edit', $profile->id) }}"
                       class="ig-profile-btn">
                        <i class="fa-solid fa-pen-to-square"></i>
                        Modifier le profil
                    </a>
                    <button class="ig-profile-btn danger"
                            data-bs-toggle="modal"
                            data-bs-target="#delete_profile_{{ $profile->id }}">
                        <i class="fa-solid fa-trash"></i>
                        Supprimer
                    </button>
                </div>
            </div>

            {{-- Stats --}}
            <div class="ig-profile-stats">
                <div class="ig-profile-stat">
                    <span class="ig-profile-stat-num">
                        {{ $profile->publications ? $profile->publications->count() : 0 }}
                    </span>
                    <span class="ig-profile-stat-label">publication{{ ($profile->publications && $profile->publications->count() > 1) ? 's' : '' }}</span>
                </div>
                <div class="ig-profile-stat">
                    <span class="ig-profile-stat-num">
                        {{ $profile->likedPublications ? $profile->likedPublications->count() : 0 }}
                    </span>
                    <span class="ig-profile-stat-label">J'aime</span>
                </div>
            </div>

            {{-- Name, email, bio --}}
            <div class="ig-profile-bio-block">
                <div class="ig-profile-fullname">{{ $profile->name }}</div>
                <div class="ig-profile-email">{{ $profile->email }}</div>
                @if($profile->bio)
                    <div class="ig-profile-bio">{{ $profile->bio }}</div>
                @endif
            </div>

        </div>
    </div>

    {{-- ── Grid tabs ── --}}
    <div class="ig-profile-grid-header">
        <span class="ig-profile-grid-tab active">
            <i class="fa-solid fa-table-cells"></i>
            Publications
        </span>
    </div>

    {{-- ── Publications grid ── --}}
    <div class="ig-profile-grid">
        @if($profile->publications && $profile->publications->count() > 0)
            @foreach($profile->publications as $pub)
            <a href="{{ route('publications.show', $pub->id) }}"
               class="ig-profile-grid-item">
                <img src="{{ $pub->image ? asset('storage/' . $pub->image) : asset('storage/default_img.png') }}"
                     alt="{{ $pub->titre }}">
                <div class="ig-profile-grid-overlay">
                    <span>
                        <i class="fa-solid fa-heart"></i>
                        {{ $pub->likers ? $pub->likers->count() : 0 }}
                    </span>
                    <span>
                        <i class="fa-solid fa-comment"></i>
                        {{ $pub->commentaires ? $pub->commentaires->count() : 0 }}
                    </span>
                </div>
            </a>
            @endforeach
        @else
            <div class="ig-profile-empty">
                <i class="fa-regular fa-camera"></i>
                <strong>Aucune publication</strong>
                <span>Partage tes premières photos.</span>
            </div>
        @endif
    </div>

</div>

{{-- ══════════════════ DELETE MODAL ══════════════════ --}}
<div class="modal fade" id="delete_profile_{{ $profile->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px">
        <div class="modal-content" style="border-radius:12px;border:none;">
            <div class="modal-header border-0 justify-content-center pt-4">
                <h5 class="modal-title" style="font-size:18px;font-weight:600;">
                    Supprimer le profil ?
                </h5>
            </div>
            <div class="modal-body text-center text-muted" style="font-size:14px;padding-bottom:0;">
                Cette action est irréversible. Toutes tes publications seront supprimées.
            </div>
            <div class="modal-footer flex-column border-0 p-0 mt-3">
                <form action="{{ route('profiles.destroy', $profile->id) }}"
                      method="POST" class="w-100">
                    @csrf @method('DELETE')
                    <button class="btn w-100 py-3 text-danger border-top"
                            style="border-radius:0;font-size:14px;font-weight:600;background:none;"
                            type="submit">
                        Supprimer
                    </button>
                </form>
                <button type="button"
                        class="btn w-100 py-3 border-top"
                        style="border-radius:0 0 12px 12px;font-size:14px;"
                        data-bs-dismiss="modal">
                    Annuler
                </button>
            </div>
        </div>
    </div>
</div>