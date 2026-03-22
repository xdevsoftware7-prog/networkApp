<x-master title="Welcome">

<link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
:root {
    --ig-blue:    #0095f6;
    --ig-pink:    #e1306c;
    --ig-orange:  #f77737;
    --ig-yellow:  #fcaf45;
    --ig-purple:  #833ab4;
    --ig-grad: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
    --text-dark:  #262626;
    --text-muted: #8e8e8e;
    --border:     #dbdbdb;
    --bg-light:   #fafafa;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
    font-family: 'DM Sans', sans-serif;
    background: var(--bg-light);
    color: var(--text-dark);
    overflow-x: hidden;
}

/* ══════════════════════════════════
   HERO — split layout
══════════════════════════════════ */
.wl-hero {
    min-height: calc(100vh - 60px);
    display: grid;
    grid-template-columns: 1fr 1fr;
    align-items: center;
    max-width: 935px;
    margin: 0 auto;
    padding: 60px 20px;
    gap: 60px;
}

/* Left — phone mockup */
.wl-phone-wrap {
    position: relative;
    display: flex;
    justify-content: center;
    animation: wl-float 4s ease-in-out infinite;
}

@keyframes wl-float {
    0%, 100% { transform: translateY(0); }
    50%       { transform: translateY(-14px); }
}

.wl-phone {
    width: 270px;
    background: #fff;
    border-radius: 36px;
    border: 8px solid #1a1a1a;
    box-shadow: 0 40px 80px rgba(0,0,0,.18), 0 0 0 1px #333;
    overflow: hidden;
    position: relative;
    z-index: 2;
}

/* phone notch */
.wl-phone::before {
    content: '';
    display: block;
    width: 90px; height: 20px;
    background: #1a1a1a;
    border-radius: 0 0 14px 14px;
    margin: 0 auto;
}

/* phone screen feed */
.wl-phone-screen {
    padding: 10px 0 14px;
    background: #fff;
}

.wl-phone-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 4px 14px 10px;
}

.wl-phone-logo {
    font-family: 'Dancing Script', cursive;
    font-size: 20px;
    font-weight: 700;
    color: var(--text-dark);
}

.wl-phone-icons { display: flex; gap: 14px; color: var(--text-dark); font-size: 18px; }

/* stories row */
.wl-stories {
    display: flex;
    gap: 10px;
    padding: 0 14px 12px;
    overflow: hidden;
}

.wl-story {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
}

.wl-story-ring {
    width: 52px; height: 52px;
    border-radius: 50%;
    padding: 2px;
    background: var(--ig-grad);
    display: flex; align-items: center; justify-content: center;
}

.wl-story-avatar {
    width: 46px; height: 46px;
    border-radius: 50%;
    border: 2px solid #fff;
    font-size: 18px;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; color: #fff;
}

.wl-story-name { font-size: 9px; color: var(--text-dark); }

/* mini post */
.wl-mini-post {
    border-top: 1px solid var(--border);
    padding-top: 10px;
}

.wl-mini-post-header {
    display: flex; align-items: center; gap: 8px;
    padding: 0 14px 8px;
}

.wl-mini-avatar {
    width: 28px; height: 28px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-weight: 700; font-size: 11px; color: #fff;
}

.wl-mini-username { font-size: 12px; font-weight: 600; }

.wl-mini-image {
    width: 100%; height: 160px;
    object-fit: cover;
    display: block;
    background: linear-gradient(135deg, #e8d5f5, #d5e8f5);
}

.wl-mini-actions {
    display: flex; gap: 14px; padding: 8px 14px 4px;
    font-size: 20px; color: var(--text-dark);
}

.wl-mini-likes { padding: 0 14px 4px; font-size: 11px; font-weight: 600; }
.wl-mini-caption { padding: 0 14px 10px; font-size: 10px; color: var(--text-muted); }

/* gradient blobs behind phone */
.wl-blob {
    position: absolute;
    border-radius: 50%;
    filter: blur(50px);
    opacity: .25;
    z-index: 1;
}
.wl-blob-1 {
    width: 220px; height: 220px;
    background: var(--ig-pink);
    top: -30px; left: -20px;
    animation: wl-pulse 5s ease-in-out infinite;
}
.wl-blob-2 {
    width: 180px; height: 180px;
    background: var(--ig-blue);
    bottom: 0; right: -20px;
    animation: wl-pulse 5s ease-in-out infinite 1.5s;
}
.wl-blob-3 {
    width: 140px; height: 140px;
    background: var(--ig-yellow);
    bottom: 60px; left: 0;
    animation: wl-pulse 5s ease-in-out infinite 3s;
}

@keyframes wl-pulse {
    0%, 100% { transform: scale(1); }
    50%       { transform: scale(1.15); }
}

/* ── Right — text panel ── */
.wl-text {
    display: flex;
    flex-direction: column;
    gap: 28px;
}

.wl-brand {
    font-family: 'Dancing Script', cursive;
    font-size: 42px;
    font-weight: 700;
    background: var(--ig-grad);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    line-height: 1.1;
}

.wl-headline {
    font-size: 28px;
    font-weight: 600;
    line-height: 1.3;
    color: var(--text-dark);
}

.wl-sub {
    font-size: 16px;
    color: var(--text-muted);
    line-height: 1.6;
    max-width: 380px;
}

/* CTA buttons */
.wl-cta { display: flex; flex-direction: column; gap: 12px; max-width: 268px; }

.wl-btn-primary {
    display: block; text-align: center;
    padding: 11px 0;
    background: var(--ig-blue);
    color: #fff;
    font-weight: 600; font-size: 14px;
    border-radius: 8px;
    text-decoration: none;
    transition: background .2s, transform .15s;
}
.wl-btn-primary:hover { background: #1877f2; transform: translateY(-1px); color: #fff; }

.wl-btn-outline {
    display: block; text-align: center;
    padding: 10px 0;
    border: 1.5px solid var(--border);
    color: var(--ig-blue);
    font-weight: 600; font-size: 14px;
    border-radius: 8px;
    text-decoration: none;
    background: #fff;
    transition: border-color .2s, transform .15s;
}
.wl-btn-outline:hover { border-color: var(--ig-blue); transform: translateY(-1px); color: var(--ig-blue); }

.wl-divider {
    display: flex; align-items: center; gap: 12px;
    font-size: 13px; color: var(--text-muted); font-weight: 600;
    max-width: 268px;
}
.wl-divider::before, .wl-divider::after {
    content: ''; flex: 1; height: 1px; background: var(--border);
}

/* ── Stats strip ── */
.wl-stats {
    display: flex; gap: 32px;
}
.wl-stat { text-align: center; }
.wl-stat-num {
    font-size: 22px; font-weight: 700;
    background: var(--ig-grad);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.wl-stat-label { font-size: 12px; color: var(--text-muted); margin-top: 2px; }

/* ══════════════════════════════════
   FEATURES SECTION
══════════════════════════════════ */
.wl-features {
    background: #fff;
    border-top: 1px solid var(--border);
    padding: 80px 20px;
}

.wl-features-inner {
    max-width: 935px;
    margin: 0 auto;
}

.wl-section-label {
    text-align: center;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: var(--text-muted);
    margin-bottom: 12px;
}

.wl-section-title {
    text-align: center;
    font-size: 32px;
    font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 48px;
}

.wl-features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 28px;
}

.wl-feature-card {
    padding: 32px 24px;
    border: 1px solid var(--border);
    border-radius: 12px;
    text-align: center;
    background: var(--bg-light);
    transition: transform .2s, box-shadow .2s;
    cursor: default;
}

.wl-feature-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 40px rgba(0,0,0,.08);
}

.wl-feature-icon {
    width: 56px; height: 56px;
    border-radius: 50%;
    margin: 0 auto 16px;
    display: flex; align-items: center; justify-content: center;
    font-size: 24px;
}

.wl-feature-title {
    font-size: 16px; font-weight: 600;
    color: var(--text-dark);
    margin-bottom: 8px;
}

.wl-feature-desc {
    font-size: 14px; color: var(--text-muted);
    line-height: 1.6;
}

/* ══════════════════════════════════
   FEED PREVIEW SECTION (carousel)
══════════════════════════════════ */
.wl-preview {
    padding: 80px 20px;
    background: var(--bg-light);
    border-top: 1px solid var(--border);
}

.wl-preview-inner {
    max-width: 935px;
    margin: 0 auto;
}

.wl-preview-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 3px;
    border-radius: 8px;
    overflow: hidden;
}

.wl-preview-item {
    aspect-ratio: 1;
    overflow: hidden;
    position: relative;
    background: linear-gradient(135deg, #ddd, #eee);
    cursor: pointer;
}

.wl-preview-item img {
    width: 100%; height: 100%;
    object-fit: cover;
    transition: transform .35s ease;
    display: block;
}

.wl-preview-item:hover img { transform: scale(1.06); }

.wl-preview-overlay {
    position: absolute; inset: 0;
    background: rgba(0,0,0,.35);
    display: flex; align-items: center; justify-content: center;
    gap: 20px;
    opacity: 0;
    transition: opacity .25s;
    color: #fff;
    font-size: 16px; font-weight: 600;
}

.wl-preview-item:hover .wl-preview-overlay { opacity: 1; }

/* fake image placeholders with gradients */
.wl-fake-img {
    width: 100%; height: 100%;
    display: block;
}

/* ══════════════════════════════════
   CTA BOTTOM BANNER
══════════════════════════════════ */
.wl-banner {
    background: var(--text-dark);
    padding: 80px 20px;
    text-align: center;
}

.wl-banner-title {
    font-size: 36px; font-weight: 600; color: #fff;
    margin-bottom: 12px;
    font-family: 'Dancing Script', cursive;
}

.wl-banner-sub {
    font-size: 16px; color: rgba(255,255,255,.6);
    margin-bottom: 32px;
}

.wl-banner-btn {
    display: inline-block;
    padding: 14px 40px;
    background: var(--ig-grad);
    color: #fff;
    font-weight: 700; font-size: 15px;
    border-radius: 100px;
    text-decoration: none;
    transition: transform .2s, box-shadow .2s;
}

.wl-banner-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(188,24,136,.4);
    color: #fff;
}

/* ══════════════════════════════════
   RESPONSIVE
══════════════════════════════════ */
@media (max-width: 768px) {
    .wl-hero {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 40px;
        padding: 40px 20px;
    }
    .wl-phone-wrap { order: -1; }
    .wl-phone { width: 220px; }
    .wl-mini-image { height: 120px; }
    .wl-text { align-items: center; }
    .wl-cta { margin: 0 auto; }
    .wl-stats { justify-content: center; }
    .wl-features-grid { grid-template-columns: 1fr; }
    .wl-preview-grid { grid-template-columns: repeat(3, 1fr); }
    .wl-headline { font-size: 22px; }
}

/* entrance animations */
@keyframes wl-fadein-up {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}

.wl-animate {
    animation: wl-fadein-up .7s ease both;
}
.wl-delay-1 { animation-delay: .1s; }
.wl-delay-2 { animation-delay: .22s; }
.wl-delay-3 { animation-delay: .36s; }
.wl-delay-4 { animation-delay: .5s; }
</style>

{{-- ═══════════════════════════════════════
     HERO
═══════════════════════════════════════ --}}
<section class="wl-hero">

    {{-- Phone mockup --}}
    <div class="wl-phone-wrap wl-animate">
        <div class="wl-blob wl-blob-1"></div>
        <div class="wl-blob wl-blob-2"></div>
        <div class="wl-blob wl-blob-3"></div>

        <div class="wl-phone">
            <div class="wl-phone-screen">
                {{-- phone header --}}
                <div class="wl-phone-header">
                    <span class="wl-phone-logo">Network</span>
                    <div class="wl-phone-icons">
                        <i class="fa-regular fa-heart"></i>
                        <i class="fa-regular fa-paper-plane"></i>
                    </div>
                </div>

                {{-- stories --}}
                <div class="wl-stories">
                    @foreach ([
                        ['A','#e6683c'],['M','#0095f6'],['S','#bc1888'],
                        ['K','#fcaf45'],['L','#dc2743']
                    ] as $s)
                    <div class="wl-story">
                        <div class="wl-story-ring">
                            <div class="wl-story-avatar" style="background:{{ $s[1] }}">{{ $s[0] }}</div>
                        </div>
                        <span class="wl-story-name">user_{{ strtolower($s[0]) }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- mini post --}}
                <div class="wl-mini-post">
                    <div class="wl-mini-post-header">
                        <div class="wl-mini-avatar" style="background:var(--ig-grad)">A</div>
                        <span class="wl-mini-username">ayoub_dev</span>
                    </div>
                    <svg class="wl-fake-img" viewBox="0 0 254 160" xmlns="http://www.w3.org/2000/svg">
                        <defs>
                            <linearGradient id="g1" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#833ab4"/>
                                <stop offset="50%" stop-color="#e1306c"/>
                                <stop offset="100%" stop-color="#f77737"/>
                            </linearGradient>
                        </defs>
                        <rect width="254" height="160" fill="url(#g1)"/>
                        <text x="127" y="88" text-anchor="middle" font-size="36" fill="rgba(255,255,255,.3)" font-family="sans-serif">📸</text>
                    </svg>
                    <div class="wl-mini-actions">
                        <i class="fa-regular fa-heart"></i>
                        <i class="fa-regular fa-comment"></i>
                        <i class="fa-regular fa-paper-plane"></i>
                    </div>
                    <div class="wl-mini-likes">248 J'aime</div>
                    <div class="wl-mini-caption">Une belle journée ☀️ #réseau #social</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Text panel --}}
    <div class="wl-text">
        <div class="wl-brand wl-animate wl-delay-1">Network Ayoub</div>

        <h1 class="wl-headline wl-animate wl-delay-2">
            Connecte-toi,<br>partage, inspire.
        </h1>

        <p class="wl-sub wl-animate wl-delay-2">
            Rejoins des milliers d'utilisateurs qui partagent leurs moments, découvrent de nouvelles idées et bâtissent des communautés authentiques.
        </p>

        @guest
        <div class="wl-cta wl-animate wl-delay-3">
            <a href="{{ route('showRegister') }}" class="wl-btn-primary">Créer un compte</a>
            <div class="wl-divider">OU</div>
            <a href="{{ route('showLogin') }}" class="wl-btn-outline">Se connecter</a>
        </div>
        @endguest

        @auth
        <div class="wl-cta wl-animate wl-delay-3">
            <a href="{{ route('publications.index') }}" class="wl-btn-primary">Voir le fil d'actualité</a>
            <a href="{{ route('profiles.index') }}" class="wl-btn-outline">Explorer les profils</a>
        </div>
        @endauth

        <div class="wl-stats wl-animate wl-delay-4">
            <div class="wl-stat">
                <div class="wl-stat-num">10K+</div>
                <div class="wl-stat-label">Membres</div>
            </div>
            <div class="wl-stat">
                <div class="wl-stat-num">50K+</div>
                <div class="wl-stat-label">Publications</div>
            </div>
            <div class="wl-stat">
                <div class="wl-stat-num">200K+</div>
                <div class="wl-stat-label">Réactions</div>
            </div>
        </div>
    </div>

</section>

{{-- ═══════════════════════════════════════
     FEATURES
═══════════════════════════════════════ --}}
<section class="wl-features">
    <div class="wl-features-inner">
        <p class="wl-section-label">Pourquoi nous rejoindre</p>
        <h2 class="wl-section-title">Tout ce dont tu as besoin</h2>

        <div class="wl-features-grid">
            <div class="wl-feature-card">
                <div class="wl-feature-icon" style="background:#fce4ec;">
                    <i class="fa-solid fa-heart" style="color:#e1306c;"></i>
                </div>
                <div class="wl-feature-title">Réactions riches</div>
                <p class="wl-feature-desc">Exprime-toi avec ❤️ 😊 👍 👎 sur chaque publication. Plus qu'un simple like.</p>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon" style="background:#e3f2fd;">
                    <i class="fa-solid fa-users" style="color:#0095f6;"></i>
                </div>
                <div class="wl-feature-title">Profils publics</div>
                <p class="wl-feature-desc">Crée ton profil, découvre ceux des autres et construis ton réseau.</p>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon" style="background:#f3e5f5;">
                    <i class="fa-solid fa-images" style="color:#833ab4;"></i>
                </div>
                <div class="wl-feature-title">Partage de photos</div>
                <p class="wl-feature-desc">Publie tes photos et histoires visuelles. Chaque image raconte quelque chose.</p>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon" style="background:#fff8e1;">
                    <i class="fa-solid fa-comment" style="color:#fcaf45;"></i>
                </div>
                <div class="wl-feature-title">Commentaires</div>
                <p class="wl-feature-desc">Engage des conversations sur les publications qui t'inspirent.</p>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon" style="background:#e8f5e9;">
                    <i class="fa-solid fa-shield-halved" style="color:#43a047;"></i>
                </div>
                <div class="wl-feature-title">Confidentialité</div>
                <p class="wl-feature-desc">Tu contrôles ce que tu partages. Modifie ou supprime à tout moment.</p>
            </div>

            <div class="wl-feature-card">
                <div class="wl-feature-icon" style="background:#fbe9e7;">
                    <i class="fa-solid fa-bolt" style="color:#f77737;"></i>
                </div>
                <div class="wl-feature-title">Rapide & fluide</div>
                <p class="wl-feature-desc">Interface légère, réactive, pensée pour une expérience agréable sur tous les appareils.</p>
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     FEED PREVIEW MOSAIC
═══════════════════════════════════════ --}}
<section class="wl-preview">
    <div class="wl-preview-inner">
        <p class="wl-section-label">Aperçu</p>
        <h2 class="wl-section-title">Des moments à partager</h2>

        <div class="wl-preview-grid">
            @foreach ([
                ['#f09433','#e6683c','📸 Voyage'],
                ['#e6683c','#dc2743','🌆 Ville'],
                ['#0095f6','#833ab4','🎨 Art'],
                ['#43a047','#26a69a','🌿 Nature'],
                ['#fcaf45','#f77737','🍜 Food'],
                ['#bc1888','#833ab4','✨ Lifestyle'],
                ['#dc2743','#e1306c','❤️ Amis'],
                ['#0095f6','#00b4d8','🏄 Sport'],
                ['#833ab4','#bc1888','🎵 Musique'],
            ] as $i => $item)
            <div class="wl-preview-item">
                <svg class="wl-fake-img" viewBox="0 0 300 300" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <linearGradient id="pg{{ $i }}" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0%" stop-color="{{ $item[0] }}"/>
                            <stop offset="100%" stop-color="{{ $item[1] }}"/>
                        </linearGradient>
                    </defs>
                    <rect width="300" height="300" fill="url(#pg{{ $i }})"/>
                    <text x="150" y="165" text-anchor="middle" font-size="52" fill="rgba(255,255,255,.5)">{{ mb_substr($item[2],0,2) }}</text>
                </svg>
                <div class="wl-preview-overlay">
                    <span><i class="fa-solid fa-heart"></i> {{ rand(100,999) }}</span>
                    <span><i class="fa-solid fa-comment"></i> {{ rand(10,99) }}</span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ═══════════════════════════════════════
     BOTTOM CTA BANNER
═══════════════════════════════════════ --}}
<section class="wl-banner">
    <h2 class="wl-banner-title">Prêt à rejoindre Network Ayoub ?</h2>
    <p class="wl-banner-sub">Inscris-toi gratuitement et commence à partager dès aujourd'hui.</p>
    @guest
        <a href="{{ route('showRegister') }}" class="wl-banner-btn">Créer mon compte</a>
    @endguest
    @auth
        <a href="{{ route('publications.index') }}" class="wl-banner-btn">Voir les publications</a>
    @endauth
</section>

</x-master>