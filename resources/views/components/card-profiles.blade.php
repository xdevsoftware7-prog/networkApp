@props(['profile'])

@once
<style>
/* ══════════════════════════════════════
   INSTAGRAM-STYLE PROFILE MINI CARD
   (pour la liste des profils)
══════════════════════════════════════ */
.ig-profile-mini {
    display: flex;
    flex-direction: column;
    align-items: center;
    background: #fff;
    border: 1px solid #dbdbdb;
    border-radius: 4px;
    padding: 24px 16px 16px;
    font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto,
                 Helvetica, Arial, sans-serif;
    font-size: 14px;
    color: #262626;
    transition: box-shadow .2s ease;
    position: relative;
}
.ig-profile-mini:hover {
    box-shadow: 0 4px 20px rgba(0,0,0,.08);
}

/* ── Avatar ── */
.ig-pm-avatar-link {
    display: inline-flex;
    margin-bottom: 12px;
    text-decoration: none;
    flex-shrink: 0;
}

.ig-pm-avatar-ring {
    width: 86px; height: 86px;
    border-radius: 50%;
    padding: 2px;
    background: linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
    display: inline-flex; align-items: center; justify-content: center;
    transition: transform .2s;
}
.ig-pm-avatar-link:hover .ig-pm-avatar-ring { transform: scale(1.04); }

.ig-pm-avatar-inner {
    width: 100%; height: 100%;
    border-radius: 50%; border: 2px solid #fff;
    overflow: hidden; background: #efefef;
    display: flex; align-items: center; justify-content: center;
}
.ig-pm-avatar-inner img {
    width: 100%; height: 100%; object-fit: cover; display: block;
}
.ig-pm-avatar-fallback {
    width: 100%; height: 100%; border-radius: 50%;
    background: linear-gradient(135deg,#833ab4,#e1306c,#f77737);
    display: flex; align-items: center; justify-content: center;
    font-size: 28px; font-weight: 700; color: #fff;
}

/* ── Username ── */
.ig-pm-username {
    font-size: 14px; font-weight: 600; color: #262626;
    text-align: center; margin-bottom: 4px;
    text-decoration: none;
    display: block;
}
.ig-pm-username:hover { color: #8e8e8e; }

/* ── Stats row ── */
.ig-pm-stats {
    display: flex; gap: 20px;
    margin: 8px 0 12px;
    justify-content: center;
}
.ig-pm-stat {
    display: flex; flex-direction: column;
    align-items: center; gap: 1px;
}
.ig-pm-stat-num   { font-size: 16px; font-weight: 600; color: #262626; }
.ig-pm-stat-label { font-size: 11px; color: #8e8e8e; }

/* ── Bio ── */
.ig-pm-bio {
    font-size: 13px; color: #8e8e8e;
    text-align: center; line-height: 1.5;
    margin-bottom: 14px;
    min-height: 38px;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

/* ── Actions ── */
.ig-pm-actions {
    display: flex; flex-direction: column;
    gap: 8px; width: 100%;
}

.ig-pm-btn-view {
    display: block; width: 100%;
    text-align: center;
    background: #0095f6; color: #fff;
    border: none; border-radius: 8px;
    padding: 7px 0;
    font-size: 14px; font-weight: 600;
    text-decoration: none;
    cursor: pointer; font-family: inherit;
    transition: background .15s;
    box-sizing: border-box;
}
.ig-pm-btn-view:hover { background: #1877f2; color: #fff; }

.ig-pm-btn-row { display: flex; gap: 6px; }

.ig-pm-btn-edit {
    flex: 1; text-align: center;
    background: #fff; color: #262626;
    border: 1px solid #dbdbdb; border-radius: 8px;
    padding: 6px 0;
    font-size: 13px; font-weight: 600;
    text-decoration: none;
    cursor: pointer; font-family: inherit;
    transition: background .15s;
    box-sizing: border-box;
}
.ig-pm-btn-edit:hover { background: #f5f5f5; color: #262626; }

.ig-pm-btn-delete {
    flex: 1; text-align: center;
    background: #fff; color: #ed4956;
    border: 1px solid #ed4956; border-radius: 8px;
    padding: 6px 0;
    font-size: 13px; font-weight: 600;
    cursor: pointer; font-family: inherit;
    transition: background .15s;
    box-sizing: border-box;
}
.ig-pm-btn-delete:hover { background: #fff0f0; }

/* Responsive grid (à définir dans la vue parente) */
.ig-profiles-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 16px;
    padding: 16px;
}

@media (max-width: 480px) {
    .ig-profiles-grid {
        grid-template-columns: repeat(2, 1fr);
        gap: 8px; padding: 8px;
    }
    .ig-pm-avatar-ring { width: 68px; height: 68px; }
    .ig-pm-avatar-fallback { font-size: 22px; }
}
</style>
@endonce

{{-- ══════════════════ MINI PROFILE CARD ══════════════════ --}}
<div class="ig-profile-mini">

    {{-- Avatar --}}
    <a href="{{ route('profiles.show', $profile->id) }}" class="ig-pm-avatar-link">
        <div class="ig-pm-avatar-ring">
            <div class="ig-pm-avatar-inner">
                @if($profile->image)
                    <img src="{{ asset('storage/' . $profile->image) }}" alt="{{ $profile->name }}">
                @else
                    <div class="ig-pm-avatar-fallback">
                        {{ strtoupper(substr($profile->name, 0, 1)) }}
                    </div>
                @endif
            </div>
        </div>
    </a>

    {{-- Username --}}
    <a href="{{ route('profiles.show', $profile->id) }}" class="ig-pm-username">
        {{ $profile->name }}
    </a>

    {{-- Stats --}}
    <div class="ig-pm-stats">
        <div class="ig-pm-stat">
            <span class="ig-pm-stat-num">
                {{ $profile->publications ? $profile->publications->count() : 0 }}
            </span>
            <span class="ig-pm-stat-label">posts</span>
        </div>
        <div class="ig-pm-stat">
            <span class="ig-pm-stat-num">
                {{ $profile->likedPublications ? $profile->likedPublications->count() : 0 }}
            </span>
            <span class="ig-pm-stat-label">J'aime</span>
        </div>
    </div>

    {{-- Bio --}}
    <p class="ig-pm-bio">
        {{ $profile->bio ? Str::limit($profile->bio, 60, '…') : 'Aucune bio.' }}
    </p>

    {{-- Actions --}}
    <div class="ig-pm-actions">

        {{-- View profile --}}
        <a href="{{ route('profiles.show', $profile->id) }}" class="ig-pm-btn-view">
            Voir le profil
        </a>

        {{-- Edit / Delete (permissions) --}}
        @canany(['update','delete'], $profile)
        <div class="ig-pm-btn-row">
            @can('update', $profile)
                <a href="{{ route('profiles.edit', $profile->id) }}" class="ig-pm-btn-edit">
                    <i class="fa-solid fa-pen-to-square" style="font-size:12px;"></i> Modifier
                </a>
            @endcan
            @can('delete', $profile)
                <button class="ig-pm-btn-delete"
                        data-bs-toggle="modal"
                        data-bs-target="#del-profile-{{ $profile->id }}">
                    <i class="fa-solid fa-trash" style="font-size:12px;"></i> Supprimer
                </button>
            @endcan
        </div>
        @endcanany

    </div>
</div>

{{-- ══════════════════ DELETE MODAL ══════════════════ --}}
@can('delete', $profile)
<div class="modal fade" id="del-profile-{{ $profile->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width:400px">
        <div class="modal-content" style="border-radius:12px;border:none;">

            {{-- Profile preview in modal --}}
            <div class="modal-body text-center pt-4 pb-2">
                <div style="display:inline-flex;margin-bottom:12px;">
                    <div style="width:56px;height:56px;border-radius:50%;padding:2px;
                                background:linear-gradient(45deg,#f09433,#e6683c,#dc2743,#cc2366,#bc1888);
                                display:inline-flex;align-items:center;justify-content:center;">
                        <div style="width:100%;height:100%;border-radius:50%;border:2px solid #fff;
                                    overflow:hidden;background:#efefef;
                                    display:flex;align-items:center;justify-content:center;">
                            @if($profile->image)
                                <img src="{{ asset('storage/' . $profile->image) }}"
                                     style="width:100%;height:100%;object-fit:cover;" alt="">
                            @else
                                <span style="font-size:20px;font-weight:700;color:#fff;
                                             background:linear-gradient(135deg,#833ab4,#e1306c,#f77737);
                                             width:100%;height:100%;border-radius:50%;
                                             display:flex;align-items:center;justify-content:center;">
                                    {{ strtoupper(substr($profile->name, 0, 1)) }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <h5 style="font-size:18px;font-weight:600;margin-bottom:6px;">
                    Supprimer le profil ?
                </h5>
                <p style="font-size:14px;color:#8e8e8e;margin:0;">
                    Le profil de <strong>{{ $profile->name }}</strong> et toutes ses publications
                    seront supprimés définitivement.
                </p>
            </div>

            <div class="modal-footer flex-column border-0 p-0 mt-2">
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
@endcan