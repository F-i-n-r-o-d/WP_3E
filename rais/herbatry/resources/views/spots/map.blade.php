@php
    $addedCount = auth()->user()->plantSpots()->count();
    $foundCount = auth()->user()->discoveries()->count();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#FAF9F6">
    <title>HerbGo – Mapa rostlin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600|source-serif-4:400,400i,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
</head>
<body class="hg-map-page">

    <!-- MAPA PŘES CELOU OBRAZOVKU -->
    <div id="map"></div>

    <div id="empty-hint" class="hg-hint" hidden>Tady zatím nikdo nic nenašel. Buďte první.</div>

    <!-- OVLÁDÁNÍ V DOSAHU PALCE (dole) -->
    <div id="actions" class="hg-actions">
        <button type="button" id="menu-btn" class="hg-fab" aria-label="Otevřít menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            <span>Menu</span>
        </button>
        <div class="hg-actions-right">
            <button type="button" id="locate-btn" class="hg-fab hg-fab-icon" aria-label="Moje poloha" title="Moje poloha">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><circle cx="12" cy="12" r="3"/><circle cx="12" cy="12" r="7.5"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3"/></svg>
            </button>
            <button type="button" id="add-spot-btn" class="hg-fab hg-fab-primary" aria-label="Přidat rostlinu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                <span>Přidat rostlinu</span>
            </button>
        </div>
    </div>

    <div id="backdrop" class="hg-backdrop" hidden></div>

    <!-- MENU -->
    <section id="menu-sheet" class="hg-sheet left" role="dialog" aria-label="Menu" hidden>
        <div class="hg-sheet-head">
            <h2 class="hg-sheet-title">HerbGo</h2>
            <button type="button" class="hg-icon-btn" data-close aria-label="Zavřít">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="hg-sheet-body">
            <p class="hg-muted" style="margin:0 0 12px;font-size:14px;">Přihlášen jako {{ auth()->user()->name }}</p>

            <div class="hg-stats">
                <div><strong id="stat-added">{{ $addedCount }}</strong><span>přidáno</span></div>
                <div><strong id="stat-found">{{ $foundCount }}</strong><span>nalezeno</span></div>
            </div>

            <div class="hg-section-label">Prozkoumat</div>
            <ul class="hg-list">
                <li>
                    <button type="button" class="hg-row active" data-action="map">
                        <svg class="hg-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="M9 4 3 6.5v13L9 17l6 3 6-2.5v-13L15 7 9 4z"/><path d="M9 4v13M15 7v13"/></svg>
                        <span class="hg-row-main"><span class="hg-row-title">Mapa rostlin</span></span>
                    </button>
                </li>
                <li>
                    <button type="button" class="hg-row" data-action="atlas">
                        <svg class="hg-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="M4 5.5A1.5 1.5 0 0 1 5.5 4H12v16H5.5A1.5 1.5 0 0 0 4 21.5v-16z"/><path d="M20 5.5A1.5 1.5 0 0 0 18.5 4H12v16h6.5a1.5 1.5 0 0 1 1.5 1.5v-16z"/></svg>
                        <span class="hg-row-main">
                            <span class="hg-row-title">Atlas rostlin</span><br>
                            <span class="hg-row-sub">Vyhledejte druh a přečtěte si o něm</span>
                        </span>
                    </button>
                </li>
                <li>
                    <button type="button" class="hg-row" data-action="found">
                        <svg class="hg-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round" stroke-linecap="round"><path d="M5 19C5 10 10 5 19 5c0 9-5 14-13 14"/><path d="M5 19c2-4 5-7 9-9"/></svg>
                        <span class="hg-row-main">
                            <span class="hg-row-title">Nalezené rostliny</span><br>
                            <span class="hg-row-sub">Rostliny, které jste zalogovali</span>
                        </span>
                        <span class="hg-count" id="row-found-count">{{ $foundCount }}</span>
                    </button>
                </li>
            </ul>

            <div class="hg-section-label">Pomoc</div>
            <ul class="hg-list">
                <li>
                    <button type="button" class="hg-row" data-action="help">
                        <svg class="hg-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5M12 8h.01"/></svg>
                        <span class="hg-row-main"><span class="hg-row-title">Jak to funguje</span></span>
                    </button>
                </li>
            </ul>

            <div class="hg-section-label">Účet</div>
            <ul class="hg-list">
                <li>
                    <a href="{{ route('profile.edit') }}" class="hg-row">
                        <svg class="hg-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c1-4 4-6 8-6s7 2 8 6"/></svg>
                        <span class="hg-row-main"><span class="hg-row-title">Profil</span></span>
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="hg-row">
                            <svg class="hg-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H5v16h4M16 8l4 4-4 4M20 12H9"/></svg>
                            <span class="hg-row-main"><span class="hg-row-title">Odhlásit se</span></span>
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </section>

    <!-- JAK TO FUNGUJE -->
    <section id="help-sheet" class="hg-sheet" role="dialog" aria-label="Jak to funguje" hidden>
        <div class="hg-sheet-head">
            <h2 class="hg-sheet-title">Jak to funguje</h2>
            <button type="button" class="hg-icon-btn" data-close aria-label="Zavřít">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="hg-sheet-body hg-help">
            <h3 style="margin-top:0">Přidání rostliny</h3>
            <p>Rostlinu přidáte vždy tam, kde právě stojíte. Poloha se bere z GPS a nejde ručně změnit. Nález uvidí všichni a smazat ho můžete jen vy.</p>

            <h3>Zalogování nálezu</h3>
            <p>Cizí rostlinu zalogujete, když k ní dojdete na <span id="help-radius">50</span> m. Vyfotíte ji a nález se uloží do části Nalezené rostliny.</p>

            <h3>Atlas rostlin</h3>
            <p>Vyhledejte libovolný druh a přečtěte si o něm krátký popis. Z detailu rostliny na mapě se do atlasu dostanete jedním klepnutím.</p>

            <h3>Značky na mapě</h3>
            <div class="hg-legend"><span class="hg-pin-wrap"><span class="hg-pin"></span></span> Rostlina přidaná někým jiným</div>
            <div class="hg-legend"><span class="hg-pin-wrap"><span class="hg-pin mine"></span></span> Vaše rostlina</div>
            <div class="hg-legend"><span class="hg-pin-wrap"><span class="hg-pin logged"></span></span> Rostlina, kterou jste už zalogovali</div>
            <div class="hg-legend"><span class="hg-pin-wrap"><span class="hg-cluster" style="width:36px;height:36px">7</span></span> Více rostlin pohromadě. Klepnutím se přiblížíte.</div>
        </div>
    </section>

    <!-- ATLAS ROSTLIN -->
    <section id="atlas-sheet" class="hg-sheet" role="dialog" aria-label="Atlas rostlin" hidden>
        <div class="hg-sheet-head">
            <button type="button" id="atlas-back" class="hg-icon-btn" aria-label="Zpět na hledání" hidden>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg>
            </button>
            <h2 id="atlas-title" class="hg-sheet-title" style="flex:1">Atlas rostlin</h2>
            <button type="button" class="hg-icon-btn" data-close aria-label="Zavřít">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="hg-sheet-body">
            <div id="atlas-search-view">
                <label class="hg-label" for="atlas-input">Hledat rostlinu</label>
                <input id="atlas-input" class="hg-input" type="search" autocomplete="off" autocapitalize="off"
                       placeholder="Latinský nebo anglický název">
                <p id="atlas-status" class="hg-note" hidden></p>
                <ul id="atlas-results" class="hg-list" style="margin-top:8px"></ul>
                <div id="atlas-examples">
                    <div class="hg-section-label">Zkuste například</div>
                    <button type="button" class="hg-example">Bellis perennis</button>
                    <button type="button" class="hg-example">Taraxacum officinale</button>
                    <button type="button" class="hg-example">Quercus robur</button>
                    <button type="button" class="hg-example">Urtica dioica</button>
                    <button type="button" class="hg-example">daisy</button>
                </div>
            </div>

            <div id="atlas-detail-view" hidden>
                <div id="atlas-photo" class="hg-photo" hidden><img id="atlas-img" alt=""></div>
                <h3 id="atlas-name" class="hg-title" style="margin-top:16px"></h3>
                <p id="atlas-latin" class="hg-latin" style="margin:2px 0 0;font-size:17px"></p>
                <dl id="atlas-facts" class="hg-facts"></dl>
                <p id="atlas-loading" class="hg-note">Načítám popis…</p>
                <div id="atlas-text" class="hg-prose" style="margin-top:16px"></div>
                <p id="atlas-source" class="hg-note" hidden></p>
            </div>
        </div>
    </section>

    <!-- NALEZENÉ ROSTLINY -->
    <section id="found-sheet" class="hg-sheet" role="dialog" aria-label="Nalezené rostliny" hidden>
        <div class="hg-sheet-head">
            <h2 class="hg-sheet-title">Nalezené rostliny</h2>
            <button type="button" class="hg-icon-btn" data-close aria-label="Zavřít">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="hg-sheet-body">
            <p id="found-status" class="hg-note" style="margin-top:0"></p>
            <ul id="found-list" class="hg-list"></ul>
        </div>
    </section>

    <!-- PŘIDÁNÍ NOVÉ ROSTLINY (poloha z GPS, nelze ji ručně měnit) -->
    <section id="form-sheet" class="hg-sheet" role="dialog" aria-label="Nová rostlina" hidden>
        <div class="hg-sheet-head">
            <h2 class="hg-sheet-title">Nová rostlina</h2>
            <button type="button" class="hg-icon-btn" data-close aria-label="Zavřít">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="hg-sheet-body">
            <label for="photo-input" class="hg-dropzone">
                <img id="photo-preview" alt="Náhled fotky" hidden>
                <span id="photo-placeholder">Vyfotit nebo vybrat fotku</span>
            </label>
            <input type="file" id="photo-input" accept="image/*" class="sr-only">

            <div class="hg-field">
                <label for="species-input" class="hg-label">Druh rostliny</label>
                <input type="text" id="species-input" class="hg-input" autocomplete="off" autocapitalize="off"
                       placeholder="např. Bellis perennis nebo daisy">
                <p id="species-status" class="hg-note" hidden></p>
                <ul id="species-list" class="hg-suggest" hidden></ul>
                <div id="species-chip" class="hg-chip" hidden></div>
            </div>

            <p id="form-coords" class="hg-note"></p>
            <p id="form-error" class="hg-error" hidden></p>

            <div class="hg-btn-row">
                <button type="button" id="form-cancel" class="hg-btn">Zrušit</button>
                <button type="button" id="form-submit" class="hg-btn hg-btn-primary">Uložit nález</button>
            </div>
        </div>
    </section>

    <!-- ZALOGOVÁNÍ CIZÍ ROSTLINY -->
    <section id="log-sheet" class="hg-sheet" role="dialog" aria-label="Zalogovat nález" hidden>
        <div class="hg-sheet-head">
            <h2 class="hg-sheet-title">Zalogovat nález</h2>
            <button type="button" class="hg-icon-btn" data-close aria-label="Zavřít">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="hg-sheet-body">
            <p id="log-title" class="hg-latin" style="margin:0 0 14px;font-size:17px"></p>

            <label for="log-photo-input" class="hg-dropzone">
                <img id="log-photo-preview" alt="Náhled fotky" hidden>
                <span id="log-photo-placeholder">Vyfoťte rostlinu, kterou jste našli</span>
            </label>
            <input type="file" id="log-photo-input" accept="image/*" class="sr-only">

            <div class="hg-field">
                <label for="log-comment" class="hg-label">Poznámka (nepovinná)</label>
                <textarea id="log-comment" class="hg-input" rows="3" maxlength="500" placeholder="např. kvetla, rostla u lavičky"></textarea>
            </div>

            <p id="log-error" class="hg-error" hidden></p>

            <div class="hg-btn-row">
                <button type="button" id="log-cancel" class="hg-btn">Zrušit</button>
                <button type="button" id="log-submit" class="hg-btn hg-btn-primary">Zalogovat</button>
            </div>
        </div>
    </section>

    <!-- DETAIL ROSTLINY (spodní panel na mobilu, boční panel na desktopu; mapa zůstává ovladatelná) -->
    <section id="spot-sheet" class="hg-sheet" role="dialog" aria-label="Detail rostliny" hidden>
        <div class="hg-sheet-head">
            <h2 id="card-common-name" class="hg-sheet-title" style="min-width:0;flex:1;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"></h2>
            <button type="button" id="close-card" class="hg-icon-btn" aria-label="Zavřít">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>
        <div class="hg-sheet-body">
            <div id="card-photo-wrap" class="hg-photo" style="aspect-ratio: 2 / 1" hidden><img id="card-photo" alt="Fotka rostliny"></div>
            <p id="card-scientific-name" class="hg-latin" style="margin:12px 0 0;font-size:17px"></p>
            <dl id="card-facts" class="hg-facts"></dl>

            <div style="margin-top:16px;display:grid;gap:8px">
                <button type="button" id="card-log" class="hg-btn hg-btn-primary hg-btn-block">Zalogovat nález</button>
                <button type="button" id="card-about" class="hg-btn hg-btn-block">Přečíst o druhu</button>
                <button type="button" id="card-delete" class="hg-btn hg-btn-danger hg-btn-block" hidden>Smazat rostlinu</button>
            </div>
            <p id="card-note" class="hg-note" hidden></p>
        </div>
    </section>

    <div id="toast" class="hg-toast" role="status" hidden></div>

    <script>
        const URLS = {
            spots: @json(route('spots.bounds')),
            spotBase: @json(url('/api/spots')),
            species: @json(route('species.search')),
            plantInfo: @json(route('plants.info')),
            found: @json(route('discoveries.index')),
            login: @json(route('login')),
        };
        const CFG = @json(config('herbgo'));
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const $ = id => document.getElementById(id);
        const isDesktop = () => window.matchMedia('(min-width: 768px)').matches;

        $('help-radius').textContent = CFG.log_radius_m;

        // Stav obrazovky: 'browse' | 'menu' | 'help' | 'atlas' | 'found' | 'form' | 'log'
        let mode = 'browse';
        let currentSpot = null;       // rostlina zobrazená v detailu
        let addPos = null;            // GPS poloha pro novou rostlinu
        let logPos = null;            // GPS poloha pro zalogování
        let selectedSpecies = null;   // vybraný druh z GBIF

        // ---------- MAPA ----------
        // Výchozí střed mapy (Pardubice)
        const map = L.map('map', { zoomControl: false }).setView([50.0343, 15.7812], 14);
        map.attributionControl.setPosition('topright');

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        const spotsLayer = L.layerGroup().addTo(map);
        const spotData = new Map();   // id -> poslední data ze serveru
        let loadController = null;

        // ---------- PINY A SHLUKOVÁNÍ ----------
        const CLUSTER_PX = 64;          // velikost buňky mřížky, ve které se piny slučují
        const CLUSTER_OFF_ZOOM = 18;    // od tohoto přiblížení se piny už nesdružují

        function pinIcon(spot) {
            const cls = spot.is_owner ? 'mine' : (spot.logged_by_me ? 'logged' : '');
            return L.divIcon({
                className: 'hg-pin-wrap',
                html: `<span class="hg-pin ${cls}"></span>`,
                iconSize: [44, 44], iconAnchor: [22, 22],
            });
        }

        function clusterIcon(count) {
            const size = count < 10 ? 40 : (count < 100 ? 48 : 56);
            const cls = count >= 25 ? 'l' : (count >= 10 ? 'm' : '');
            return L.divIcon({
                className: 'hg-pin-wrap',
                html: `<span class="hg-cluster ${cls}" style="width:${size}px;height:${size}px">${count}</span>`,
                iconSize: [size, size], iconAnchor: [size / 2, size / 2],
            });
        }

        function addPin(spot) {
            L.marker([spot.latitude, spot.longitude], {
                icon: pinIcon(spot),
                title: spot.species.common_name || spot.species.scientific_name,
                keyboard: true,
            }).on('click', () => { if (mode === 'browse') showSpotSheet(spotData.get(spot.id), true); })
              .addTo(spotsLayer);
        }

        function addCluster(group) {
            const bounds = L.latLngBounds(group.map(s => [s.latitude, s.longitude]));
            L.marker(bounds.getCenter(), {
                icon: clusterIcon(group.length),
                title: `${group.length} rostlin`,
            }).on('click', () => {
                const zoom = Math.min(19, Math.max(map.getZoom() + 1, map.getBoundsZoom(bounds.pad(0.2))));
                map.setView(bounds.getCenter(), zoom);
            }).addTo(spotsLayer);
        }

        // Přepočítá, které piny se sloučí do shluků podle aktuálního přiblížení
        function renderSpots() {
            spotsLayer.clearLayers();
            const spots = [...spotData.values()];
            const zoom = map.getZoom();

            if (zoom >= CLUSTER_OFF_ZOOM) { spots.forEach(addPin); return; }

            const cells = new Map();
            spots.forEach(spot => {
                const p = map.project([spot.latitude, spot.longitude], zoom);
                const key = Math.floor(p.x / CLUSTER_PX) + ':' + Math.floor(p.y / CLUSTER_PX);
                if (!cells.has(key)) cells.set(key, []);
                cells.get(key).push(spot);
            });
            cells.forEach(group => group.length === 1 ? addPin(group[0]) : addCluster(group));
        }

        let renderQueued = false;
        function scheduleRender() {
            if (renderQueued) return;
            renderQueued = true;
            requestAnimationFrame(() => { renderQueued = false; renderSpots(); });
        }
        map.on('zoomend', scheduleRender);

        // ---------- POMOCNÉ FUNKCE ----------
        function showToast(text, ms = 3200) {
            const t = $('toast');
            t.textContent = text;
            t.hidden = false;
            clearTimeout(showToast.timer);
            showToast.timer = setTimeout(() => { t.hidden = true; }, ms);
        }
        function hideToast() { clearTimeout(showToast.timer); $('toast').hidden = true; }

        async function api(url, options = {}) {
            const res = await fetch(url, {
                credentials: 'same-origin',
                ...options,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', ...(options.headers || {}) },
            });
            if (res.status === 401 || res.status === 419) {
                window.location.href = URLS.login;   // vypršelo přihlášení
                throw new Error('Přihlášení vypršelo');
            }
            return res;
        }

        // Z odpovědi serveru vytáhne první chybovou hlášku
        async function errorText(res, fallback) {
            const data = await res.json().catch(() => ({}));
            const first = Object.values(data.errors || {})[0];
            if (first && first[0]) return first[0];
            if (res.status === 413) return 'Fotka je příliš velká.';
            return data.message || fallback;
        }

        function bump(ids, delta) {
            ids.forEach(id => {
                const el = $(id);
                el.textContent = Math.max(0, (parseInt(el.textContent, 10) || 0) + delta);
            });
        }

        function renderFacts(dl, rows) {
            dl.replaceChildren();
            rows.filter(r => r[1]).forEach(([label, value]) => {
                const row = document.createElement('div');
                const dt = document.createElement('dt');
                dt.textContent = label;
                const dd = document.createElement('dd');
                dd.textContent = value;
                row.append(dt, dd);
                dl.appendChild(row);
            });
        }

        // ---------- NAČÍTÁNÍ ŠPENDLÍKŮ ----------
        async function loadSpots() {
            if (loadController) loadController.abort();
            loadController = new AbortController();

            const b = map.getBounds();
            const params = new URLSearchParams({
                south: b.getSouth(), north: b.getNorth(), west: b.getWest(), east: b.getEast(),
            });

            try {
                const res = await api(`${URLS.spots}?${params}`, { signal: loadController.signal });
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const spots = await res.json();

                const seen = new Set();
                spots.forEach(spot => { seen.add(spot.id); spotData.set(spot.id, spot); });
                for (const id of [...spotData.keys()]) if (!seen.has(id)) spotData.delete(id);
                scheduleRender();

                // Aktualizace otevřeného detailu (např. počet logů)
                if (currentSpot && spotData.has(currentSpot.id) && !$('spot-sheet').hidden) {
                    showSpotSheet(spotData.get(currentSpot.id), false);
                }
                $('empty-hint').hidden = !(spots.length === 0 && mode === 'browse');
            } catch (e) {
                if (e.name !== 'AbortError') console.error('Načtení špendlíků selhalo:', e);
            }
        }

        let moveTimer = null;
        map.on('moveend', () => {
            clearTimeout(moveTimer);
            moveTimer = setTimeout(loadSpots, 250);
        });

        // ---------- DETAIL ROSTLINY ----------
        let deleteTimer = null;
        function resetDeleteButton() {
            clearTimeout(deleteTimer);
            const del = $('card-delete');
            del.textContent = 'Smazat rostlinu';
            del.dataset.armed = '';
        }

        // Posune mapu tak, aby vybraná rostlina nezůstala schovaná pod panelem
        function revealOnMap(spot) {
            requestAnimationFrame(() => {
                const sheet = $('spot-sheet');
                const point = map.project([spot.latitude, spot.longitude], Math.max(map.getZoom(), 16));
                const shift = isDesktop() ? [sheet.offsetWidth / 2, 0] : [0, sheet.offsetHeight / 2];
                map.setView(map.unproject(point.add(shift), Math.max(map.getZoom(), 16)), Math.max(map.getZoom(), 16));
            });
        }

        function showSpotSheet(spot, reveal) {
            currentSpot = spot;
            const photo = $('card-photo');
            photo.onerror = () => { $('card-photo-wrap').hidden = true; };
            $('card-photo-wrap').hidden = !spot.photo_url;
            photo.src = spot.photo_url || '';

            $('card-common-name').textContent = spot.species.common_name || spot.species.scientific_name;
            $('card-scientific-name').textContent = spot.species.common_name ? spot.species.scientific_name : '';
            $('card-scientific-name').hidden = !spot.species.common_name;
            renderFacts($('card-facts'), [
                ['Čeleď', spot.species.family],
                ['Rod', spot.species.genus],
                ['Přidal', spot.author],
                ['Přidáno', spot.created_at],
                ['Zalogováno', `${spot.logs_count}×`],
            ]);

            const logBtn = $('card-log');
            const note = $('card-note');
            logBtn.hidden = spot.is_owner;
            $('card-delete').hidden = !spot.is_owner;
            resetDeleteButton();

            if (spot.is_owner) {
                note.textContent = 'Tuto rostlinu jste přidali vy, takže ji můžete smazat.';
            } else if (spot.logged_by_me) {
                logBtn.disabled = true;
                logBtn.textContent = 'Už máte zalogováno';
                note.textContent = 'Najdete ji v menu v části Nalezené rostliny.';
            } else {
                logBtn.disabled = false;
                logBtn.textContent = 'Zalogovat nález';
                note.textContent = CFG.require_nearby
                    ? `Zalogovat lze, jen když stojíte do ${CFG.log_radius_m} m od rostliny.`
                    : '';
            }
            note.hidden = !note.textContent;

            $('spot-sheet').hidden = false;
            document.body.classList.add('has-drawer');
            if (reveal) revealOnMap(spot);
        }

        function hideSpotSheet() {
            $('spot-sheet').hidden = true;
            document.body.classList.remove('has-drawer');
            resetDeleteButton();
        }
        $('close-card').addEventListener('click', hideSpotSheet);
        map.on('click', () => { if (mode === 'browse') hideSpotSheet(); });

        // Smazání vlastní rostliny (dvě klepnutí: potvrzení)
        $('card-delete').addEventListener('click', async e => {
            const btn = e.currentTarget;
            if (!currentSpot || !currentSpot.is_owner) return;

            if (!btn.dataset.armed) {
                btn.dataset.armed = '1';
                btn.textContent = 'Opravdu smazat? Klepněte znovu';
                deleteTimer = setTimeout(resetDeleteButton, 4000);
                return;
            }

            clearTimeout(deleteTimer);
            btn.disabled = true;
            try {
                const res = await api(`${URLS.spotBase}/${currentSpot.id}`, {
                    method: 'DELETE', headers: { 'X-CSRF-TOKEN': CSRF },
                });
                if (!res.ok) return showToast(await errorText(res, 'Rostlinu se nepodařilo smazat.'), 4000);
                spotData.delete(currentSpot.id);
                scheduleRender();
                hideSpotSheet();
                bump(['stat-added'], -1);
                showToast('Rostlina byla smazána.');
            } catch (err) {
                if (err.message !== 'Přihlášení vypršelo') showToast('Chyba připojení.');
            } finally {
                btn.disabled = false;
                resetDeleteButton();
            }
        });

        // ---------- GPS POLOHA ----------
        let userMarker = null;
        let userCircle = null;

        function showUserPosition(pos, zoom) {
            const latlng = [pos.lat, pos.lng];
            const radius = Math.max(pos.accuracy || 30, 15);
            if (zoom) map.setView(latlng, Math.max(map.getZoom(), zoom));

            if (!userMarker) {
                userMarker = L.circleMarker(latlng, {
                    radius: 7, color: '#ffffff', weight: 2.5, fillColor: '#1A1A1A', fillOpacity: 1, interactive: false,
                }).addTo(map);
                userCircle = L.circle(latlng, {
                    radius, color: '#1A1A1A', weight: 1, opacity: .35, fillColor: '#1A1A1A', fillOpacity: 0.07, interactive: false,
                }).addTo(map);
            } else {
                userMarker.setLatLng(latlng);
                userCircle.setLatLng(latlng).setRadius(radius);
            }
        }

        // Čerstvá poloha z GPS zařízení
        function getPosition() {
            return new Promise((resolve, reject) => {
                if (!navigator.geolocation) return reject(new Error('Tento prohlížeč nepodporuje určení polohy.'));
                navigator.geolocation.getCurrentPosition(
                    p => resolve({ lat: p.coords.latitude, lng: p.coords.longitude, accuracy: p.coords.accuracy, t: Date.now() }),
                    err => reject(new Error(err.code === 1
                        ? 'Přístup k poloze je zakázaný. Povolte ho v nastavení prohlížeče.'
                        : 'Polohu se nepodařilo zjistit. Zkuste to venku na volném prostranství.')),
                    { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
                );
            });
        }

        // Poloha pro přidání / zalogování. V režimu "require_nearby" musí být dost přesná.
        // Ve vývojovém režimu (HERBGO_REQUIRE_NEARBY=false) vrací null, když GPS není k dispozici.
        async function freshPosition() {
            let pos;
            try {
                pos = await getPosition();
            } catch (e) {
                if (CFG.require_nearby) throw e;
                return null;
            }
            showUserPosition(pos);
            if (CFG.require_nearby && pos.accuracy > CFG.max_accuracy_m) {
                throw new Error(`Signál GPS je příliš slabý (±${Math.round(pos.accuracy)} m, potřeba do ${CFG.max_accuracy_m} m). Vyjděte na volné prostranství a zkuste to znovu.`);
            }
            return pos;
        }

        const isFresh = pos => pos && (Date.now() - pos.t) < 60000;

        $('locate-btn').addEventListener('click', async () => {
            try {
                showUserPosition(await getPosition(), 16);
            } catch (e) { showToast(e.message, 4500); }
        });
        // Tichý pokus o vycentrování při otevření mapy
        getPosition().then(pos => showUserPosition(pos, 16)).catch(() => {});

        // ---------- PŘEPÍNÁNÍ PANELŮ ----------
        const SHEETS = ['menu', 'help', 'atlas', 'found', 'form', 'log'];

        function setMode(next) {
            mode = next;
            SHEETS.forEach(name => { $(name + '-sheet').hidden = (name !== next); });
            $('backdrop').hidden = (next === 'browse');
            $('actions').hidden = (next !== 'browse');
            $('empty-hint').hidden = true;
            if (next !== 'browse') hideSpotSheet(); else loadSpots();
        }

        function closeSheets() {
            resetAddForm();
            resetLogForm();
            setMode('browse');
        }

        $('backdrop').addEventListener('click', closeSheets);
        document.querySelectorAll('[data-close]').forEach(el => el.addEventListener('click', closeSheets));
        document.addEventListener('keydown', e => {
            if (e.key !== 'Escape') return;
            if (mode !== 'browse') closeSheets(); else hideSpotSheet();
        });

        $('menu-btn').addEventListener('click', () => setMode('menu'));
        document.querySelectorAll('[data-action]').forEach(el => el.addEventListener('click', () => {
            const action = el.dataset.action;
            if (action === 'map') closeSheets();
            else if (action === 'atlas') openAtlas();
            else if (action === 'found') openFound();
            else if (action === 'help') setMode('help');
        }));

        // ---------- FOTKY ----------
        // Fotky z mobilu mají často 5–10 MB, proto je zmenšíme v prohlížeči
        async function shrinkImage(file, maxSide = 1600, quality = 0.85) {
            try {
                const bmp = await createImageBitmap(file, { imageOrientation: 'from-image' });
                const scale = Math.min(1, maxSide / Math.max(bmp.width, bmp.height));
                const canvas = document.createElement('canvas');
                canvas.width = Math.round(bmp.width * scale);
                canvas.height = Math.round(bmp.height * scale);
                canvas.getContext('2d').drawImage(bmp, 0, 0, canvas.width, canvas.height);
                const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/jpeg', quality));
                return blob ? new File([blob], 'photo.jpg', { type: 'image/jpeg' }) : file;
            } catch (e) {
                return file;   // např. nepodporovaný formát – necháme původní soubor
            }
        }

        function makePhotoPicker(inputId, previewId, placeholderId, onPick) {
            const picker = {
                file: null,
                reset() {
                    this.file = null;
                    $(inputId).value = '';
                    const preview = $(previewId);
                    if (preview.dataset.url) { URL.revokeObjectURL(preview.dataset.url); delete preview.dataset.url; }
                    preview.hidden = true;
                    preview.removeAttribute('src');
                    $(placeholderId).hidden = false;
                },
            };
            $(inputId).addEventListener('change', async e => {
                const file = e.target.files[0];
                if (!file) return;
                onPick();
                picker.file = await shrinkImage(file);
                const preview = $(previewId);
                if (preview.dataset.url) URL.revokeObjectURL(preview.dataset.url);
                preview.dataset.url = URL.createObjectURL(picker.file);
                preview.src = preview.dataset.url;
                preview.hidden = false;
                $(placeholderId).hidden = true;
            });
            return picker;
        }

        // ---------- ATLAS ROSTLIN ----------
        let atlasTimer = null;
        let atlasController = null;
        let atlasDetailToken = 0;

        function atlasView(view) {
            $('atlas-search-view').hidden = view !== 'search';
            $('atlas-detail-view').hidden = view !== 'detail';
            $('atlas-back').hidden = view !== 'detail';
            $('atlas-title').textContent = view === 'detail' ? 'Detail druhu' : 'Atlas rostlin';
        }

        function openAtlas() {
            setMode('atlas');
            atlasView('search');
            if (isDesktop()) setTimeout(() => $('atlas-input').focus(), 50);   // na mobilu nevyvoláváme klávesnici sami
        }

        function renderAtlasResults(items) {
            const list = $('atlas-results');
            list.replaceChildren();
            $('atlas-examples').hidden = true;

            if (!items.length) {
                $('atlas-status').textContent = 'Nic nenalezeno. Zkuste latinský nebo anglický název.';
                $('atlas-status').hidden = false;
                return;
            }
            $('atlas-status').hidden = true;

            items.forEach(item => {
                const li = document.createElement('li');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'hg-row';

                const main = document.createElement('span');
                main.className = 'hg-row-main';
                const title = document.createElement('span');
                title.className = 'hg-row-title';
                title.textContent = item.common_name || item.scientific_name;
                main.appendChild(title);
                main.appendChild(document.createElement('br'));
                const sub = document.createElement('span');
                sub.className = 'hg-row-sub';
                const latin = document.createElement('i');
                latin.className = 'hg-latin';
                latin.textContent = item.scientific_name;
                sub.appendChild(latin);
                if (item.family) sub.append(` · ${item.family}`);
                main.appendChild(sub);

                btn.appendChild(main);
                btn.addEventListener('click', () => openPlantDetail(item));
                li.appendChild(btn);
                list.appendChild(li);
            });
        }

        $('atlas-input').addEventListener('input', e => {
            const q = e.target.value.trim();
            clearTimeout(atlasTimer);

            if (q.length < 2) {
                $('atlas-results').replaceChildren();
                $('atlas-status').hidden = true;
                $('atlas-examples').hidden = false;
                return;
            }

            atlasTimer = setTimeout(async () => {
                if (atlasController) atlasController.abort();
                atlasController = new AbortController();
                $('atlas-status').textContent = 'Hledám…';
                $('atlas-status').hidden = false;
                try {
                    const res = await api(`${URLS.species}?q=${encodeURIComponent(q)}`, { signal: atlasController.signal });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    renderAtlasResults(await res.json());
                } catch (err) {
                    if (err.name === 'AbortError') return;
                    $('atlas-status').textContent = 'Vyhledávání je momentálně nedostupné. Zkuste to za chvíli.';
                }
            }, 300);
        });

        document.querySelectorAll('.hg-example').forEach(btn => btn.addEventListener('click', () => {
            $('atlas-input').value = btn.textContent;
            $('atlas-input').dispatchEvent(new Event('input'));
        }));
        $('atlas-back').addEventListener('click', () => atlasView('search'));

        async function openPlantDetail(sp) {
            const token = ++atlasDetailToken;
            if (mode !== 'atlas') setMode('atlas');
            atlasView('detail');

            const hasCommon = !!sp.common_name;
            $('atlas-name').textContent = sp.common_name || sp.scientific_name;
            $('atlas-latin').textContent = hasCommon ? sp.scientific_name : '';
            $('atlas-latin').hidden = !hasCommon;
            renderFacts($('atlas-facts'), [['Čeleď', sp.family], ['Rod', sp.genus]]);
            $('atlas-photo').hidden = true;
            $('atlas-text').replaceChildren();
            $('atlas-source').hidden = true;
            $('atlas-loading').hidden = false;
            $('atlas-loading').textContent = 'Načítám popis…';

            let info = null;
            try {
                const res = await api(`${URLS.plantInfo}?name=${encodeURIComponent(sp.scientific_name)}`);
                if (res.ok) info = await res.json();
            } catch (e) { /* zobrazí se hláška níže */ }
            if (token !== atlasDetailToken) return;   // mezitím se otevřel jiný druh

            $('atlas-loading').hidden = true;
            const text = $('atlas-text');
            const source = $('atlas-source');

            if (!info || info.error) {
                $('atlas-loading').hidden = false;
                $('atlas-loading').textContent = 'Popis se nepodařilo načíst. Zkontrolujte připojení a zkuste to znovu.';
                return;
            }

            renderFacts($('atlas-facts'), [
                ['Čeleď', sp.family],
                ['Rod', sp.genus],
                ['Nálezů v HerbGo', String(info.spots_count)],
            ]);

            if (info.found) {
                info.extract.split(/\n+/).forEach(par => {
                    const p = document.createElement('p');
                    p.textContent = par;
                    text.appendChild(p);
                });
                if (info.image && info.image.startsWith('https://')) {
                    $('atlas-img').src = info.image;
                    $('atlas-img').alt = info.title || sp.scientific_name;
                    $('atlas-photo').hidden = false;
                    $('atlas-img').onerror = () => { $('atlas-photo').hidden = true; };
                }
                source.replaceChildren(document.createTextNode('Zdroj: '));
                if (info.url && info.url.startsWith('https://')) {
                    const a = document.createElement('a');
                    a.href = info.url;
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                    a.textContent = info.source;
                    a.style.textDecoration = 'underline';
                    source.appendChild(a);
                } else {
                    source.append(info.source);
                }
                source.append(', licence CC BY-SA 4.0.');
                source.hidden = false;
            } else {
                const p = document.createElement('p');
                p.textContent = 'Pro tento druh zatím nemáme popis.';
                text.appendChild(p);
                if (sp.gbif_key) {
                    source.replaceChildren(document.createTextNode('Taxonomické údaje najdete na '));
                    const a = document.createElement('a');
                    a.href = `https://www.gbif.org/species/${encodeURIComponent(sp.gbif_key)}`;
                    a.target = '_blank';
                    a.rel = 'noopener noreferrer';
                    a.textContent = 'GBIF';
                    a.style.textDecoration = 'underline';
                    source.appendChild(a);
                    source.append('.');
                    source.hidden = false;
                }
            }
        }

        $('card-about').addEventListener('click', () => {
            if (currentSpot) openPlantDetail(currentSpot.species);
        });

        // ---------- PŘIDÁNÍ NOVÉ ROSTLINY ----------
        const addPhoto = makePhotoPicker('photo-input', 'photo-preview', 'photo-placeholder', () => hideFormError());

        function showFormError(text) { const el = $('form-error'); el.textContent = text; el.hidden = false; }
        function hideFormError() { $('form-error').hidden = true; }

        function resetAddForm() {
            addPhoto.reset();
            selectedSpecies = null;
            addPos = null;
            $('species-input').value = '';
            $('species-input').hidden = false;
            $('species-chip').hidden = true;
            $('species-list').hidden = true;
            $('species-status').hidden = true;
            hideFormError();
        }

        function describePos(pos) {
            if (!pos) return 'Vývojový režim: použije se střed mapy (bez GPS).';
            const acc = pos.accuracy ? ` (±${Math.round(pos.accuracy)} m)` : '';
            return `Poloha z GPS: ${pos.lat.toFixed(5)}, ${pos.lng.toFixed(5)}${acc}`;
        }

        // Nová rostlina se přidává vždy tam, kde uživatel právě stojí
        $('add-spot-btn').addEventListener('click', async () => {
            const btn = $('add-spot-btn');
            btn.disabled = true;
            showToast('Zjišťuji vaši polohu…', 20000);
            try {
                addPos = await freshPosition();
                hideToast();
                if (addPos) map.setView([addPos.lat, addPos.lng], Math.max(map.getZoom(), 17));
                $('form-coords').textContent = describePos(addPos);
                hideFormError();
                setMode('form');
            } catch (e) {
                showToast(e.message, 6500);
            } finally {
                btn.disabled = false;
            }
        });

        $('form-cancel').addEventListener('click', closeSheets);

        // --- Druh: našeptávač přes GBIF ---
        let speciesTimer = null;
        let speciesController = null;

        function renderSpeciesList(items) {
            const list = $('species-list');
            list.replaceChildren();
            if (!items.length) {
                const li = document.createElement('li');
                li.className = 'hg-note';
                li.style.padding = '12px';
                li.style.margin = '0';
                li.textContent = 'Nic nenalezeno. Zkuste latinský název.';
                list.appendChild(li);
            }
            items.forEach(item => {
                const li = document.createElement('li');
                li.style.borderBottom = '1px solid var(--hg-line)';
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'hg-row';
                btn.style.padding = '10px 12px';

                const main = document.createElement('span');
                main.className = 'hg-row-main';
                const title = document.createElement('span');
                title.className = 'hg-row-title';
                title.textContent = item.common_name || item.scientific_name;
                const sub = document.createElement('span');
                sub.className = 'hg-row-sub';
                const latin = document.createElement('i');
                latin.className = 'hg-latin';
                latin.textContent = item.scientific_name;
                sub.appendChild(latin);
                if (item.family) sub.append(` · ${item.family}`);
                main.append(title, document.createElement('br'), sub);

                btn.appendChild(main);
                btn.addEventListener('click', () => selectSpecies(item));
                li.appendChild(btn);
                list.appendChild(li);
            });
            list.hidden = false;
        }

        function selectSpecies(item) {
            selectedSpecies = item;
            $('species-list').hidden = true;
            $('species-status').hidden = true;
            $('species-input').hidden = true;

            const chip = $('species-chip');
            chip.replaceChildren();
            const text = document.createElement('div');
            text.style.cssText = 'flex:1;min-width:0';
            const name = document.createElement('div');
            name.style.fontWeight = '600';
            name.textContent = item.common_name || item.scientific_name;
            const latin = document.createElement('div');
            latin.className = 'hg-latin';
            latin.style.fontSize = '14px';
            latin.textContent = item.scientific_name;
            text.append(name, latin);

            const change = document.createElement('button');
            change.type = 'button';
            change.className = 'hg-btn';
            change.style.minHeight = '44px';
            change.textContent = 'Změnit';
            change.addEventListener('click', () => {
                selectedSpecies = null;
                chip.hidden = true;
                $('species-input').hidden = false;
                $('species-input').focus();
            });
            chip.append(text, change);
            chip.hidden = false;
            hideFormError();
        }

        $('species-input').addEventListener('input', e => {
            const q = e.target.value.trim();
            selectedSpecies = null;
            clearTimeout(speciesTimer);
            const status = $('species-status');

            if (q.length < 2) {
                $('species-list').hidden = true;
                status.hidden = true;
                return;
            }

            speciesTimer = setTimeout(async () => {
                if (speciesController) speciesController.abort();
                speciesController = new AbortController();
                status.textContent = 'Hledám…';
                status.hidden = false;
                try {
                    const res = await api(`${URLS.species}?q=${encodeURIComponent(q)}`, { signal: speciesController.signal });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    renderSpeciesList(await res.json());
                    status.hidden = true;
                } catch (err) {
                    if (err.name === 'AbortError') return;
                    $('species-list').hidden = true;
                    status.textContent = 'Vyhledávání druhů je momentálně nedostupné. Zkuste to za chvíli.';
                }
            }, 300);
        });

        // --- Uložení nové rostliny ---
        $('form-submit').addEventListener('click', async () => {
            hideFormError();
            if (!addPhoto.file) return showFormError('Přidejte fotku rostliny.');
            if (!selectedSpecies) return showFormError('Vyberte druh rostliny ze seznamu.');

            const btn = $('form-submit');
            btn.disabled = true;
            btn.textContent = 'Ukládám…';

            try {
                // Poloha starší než minuta? Zjistíme ji znovu – nález patří tam, kde stojíte teď.
                if (CFG.require_nearby && !isFresh(addPos)) {
                    btn.textContent = 'Ověřuji polohu…';
                    addPos = await freshPosition();
                    $('form-coords').textContent = describePos(addPos);
                }
                const c = map.getCenter();
                const lat = addPos ? addPos.lat : c.lat;
                const lng = addPos ? addPos.lng : c.lng;

                const fd = new FormData();
                fd.append('photo', addPhoto.file);
                fd.append('gbif_key', selectedSpecies.gbif_key);
                fd.append('scientific_name', selectedSpecies.scientific_name);
                ['common_name', 'family', 'genus'].forEach(k => { if (selectedSpecies[k]) fd.append(k, selectedSpecies[k]); });
                fd.append('latitude', lat);
                fd.append('longitude', lng);
                if (addPos && addPos.accuracy != null) fd.append('accuracy', addPos.accuracy);

                btn.textContent = 'Ukládám…';
                const res = await api(URLS.spotBase, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF }, body: fd });
                if (!res.ok) return showFormError(await errorText(res, 'Nález se nepodařilo uložit. Zkuste to prosím znovu.'));

                const spot = await res.json();
                closeSheets();
                spotData.set(spot.id, spot);
                scheduleRender();
                bump(['stat-added'], 1);
                showToast('Nález je uložený a vidí ho všichni.');
                map.setView([spot.latitude, spot.longitude], Math.max(map.getZoom(), 17));
                showSpotSheet(spot, true);
            } catch (err) {
                if (err.message !== 'Přihlášení vypršelo') showFormError(err.message || 'Chyba připojení. Zkuste to znovu.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Uložit nález';
            }
        });

        // ---------- ZALOGOVÁNÍ CIZÍ ROSTLINY ----------
        const logPhoto = makePhotoPicker('log-photo-input', 'log-photo-preview', 'log-photo-placeholder', () => hideLogError());

        function showLogError(text) { const el = $('log-error'); el.textContent = text; el.hidden = false; }
        function hideLogError() { $('log-error').hidden = true; }

        function resetLogForm() {
            logPhoto.reset();
            logPos = null;
            $('log-comment').value = '';
            hideLogError();
        }

        // Vzdálenost uživatele od rostliny v metrech (jen pro rychlou zpětnou vazbu, rozhoduje server)
        const distanceTo = (pos, spot) => map.distance([pos.lat, pos.lng], [spot.latitude, spot.longitude]);

        $('card-log').addEventListener('click', async e => {
            const spot = currentSpot;
            if (!spot || spot.is_owner || spot.logged_by_me) return;

            const btn = e.currentTarget;
            btn.disabled = true;
            showToast('Ověřuji, že stojíte u rostliny…', 20000);
            try {
                logPos = await freshPosition();
                hideToast();
                if (CFG.require_nearby && logPos) {
                    const d = distanceTo(logPos, spot);
                    if (d > CFG.log_radius_m) {
                        logPos = null;
                        return showToast(`Jste od rostliny asi ${Math.round(d)} m daleko. Zalogovat ji můžete do ${CFG.log_radius_m} m.`, 6500);
                    }
                }
                $('log-title').textContent = spot.species.common_name
                    ? `${spot.species.common_name} (${spot.species.scientific_name})`
                    : spot.species.scientific_name;
                hideLogError();
                setMode('log');
                currentSpot = spot;
            } catch (err) {
                showToast(err.message, 6500);
            } finally {
                btn.disabled = false;
            }
        });

        $('log-cancel').addEventListener('click', closeSheets);

        $('log-submit').addEventListener('click', async () => {
            hideLogError();
            const spot = currentSpot;
            if (!spot) return;
            if (!logPhoto.file) return showLogError('Přidejte vlastní fotku rostliny.');

            const btn = $('log-submit');
            btn.disabled = true;
            btn.textContent = 'Ukládám…';

            try {
                if (CFG.require_nearby && !isFresh(logPos)) {
                    btn.textContent = 'Ověřuji polohu…';
                    logPos = await freshPosition();
                }

                const fd = new FormData();
                fd.append('photo', logPhoto.file);
                const comment = $('log-comment').value.trim();
                if (comment) fd.append('comment', comment);
                if (logPos) {
                    fd.append('latitude', logPos.lat);
                    fd.append('longitude', logPos.lng);
                    fd.append('accuracy', logPos.accuracy);
                }

                btn.textContent = 'Ukládám…';
                const res = await api(`${URLS.spotBase}/${spot.id}/discoveries`, {
                    method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF }, body: fd,
                });
                if (!res.ok) return showLogError(await errorText(res, 'Nález se nepodařilo zalogovat.'));

                const updated = await res.json();
                closeSheets();
                spotData.set(updated.id, updated);
                scheduleRender();
                bump(['stat-found', 'row-found-count'], 1);
                showToast('Nález je zalogovaný. Najdete ho v menu.', 4000);
                showSpotSheet(updated, false);
            } catch (err) {
                if (err.message !== 'Přihlášení vypršelo') showLogError(err.message || 'Chyba připojení. Zkuste to znovu.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Zalogovat';
            }
        });

        // ---------- NALEZENÉ ROSTLINY ----------
        function renderFound(items) {
            const list = $('found-list');
            list.replaceChildren();
            items.forEach(item => {
                const spot = item.spot;
                const li = document.createElement('li');
                const row = document.createElement('button');
                row.type = 'button';
                row.className = 'hg-row';
                row.style.alignItems = 'flex-start';

                const thumb = document.createElement('span');
                thumb.className = 'hg-thumb';
                const img = document.createElement('img');
                img.src = item.photo_url;
                img.alt = '';
                img.onerror = () => img.remove();
                thumb.appendChild(img);

                const info = document.createElement('span');
                info.className = 'hg-row-main';
                const name = document.createElement('span');
                name.className = 'hg-row-title';
                name.textContent = spot.species.common_name || spot.species.scientific_name;
                const latin = document.createElement('span');
                latin.className = 'hg-latin';
                latin.style.fontSize = '14px';
                latin.textContent = spot.species.common_name ? spot.species.scientific_name : '';
                const date = document.createElement('span');
                date.className = 'hg-row-sub';
                date.textContent = `Zalogováno ${item.logged_at}`;
                info.append(name, document.createElement('br'));
                if (latin.textContent) info.append(latin, document.createElement('br'));
                info.appendChild(date);
                if (item.comment) {
                    const c = document.createElement('span');
                    c.className = 'hg-row-sub';
                    c.style.display = 'block';
                    c.style.marginTop = '2px';
                    c.textContent = `„${item.comment}“`;
                    info.appendChild(c);
                }

                row.append(thumb, info);
                row.addEventListener('click', () => {
                    closeSheets();
                    spotData.set(spot.id, spot);
                    scheduleRender();
                    map.setView([spot.latitude, spot.longitude], Math.max(map.getZoom(), 17));
                    showSpotSheet(spot, true);
                });
                li.appendChild(row);
                list.appendChild(li);
            });
        }

        async function openFound() {
            setMode('found');
            $('found-list').replaceChildren();
            $('found-status').textContent = 'Načítám…';
            try {
                const res = await api(URLS.found);
                if (!res.ok) throw new Error('HTTP ' + res.status);
                const items = await res.json();
                $('found-status').textContent = items.length
                    ? ''
                    : 'Zatím jste nezalogovali žádnou rostlinu. Najděte značku na mapě, dojděte k ní a zalogujte ji.';
                renderFound(items);
            } catch (e) {
                if (e.message !== 'Přihlášení vypršelo') $('found-status').textContent = 'Seznam se nepodařilo načíst.';
            }
        }

        // První načtení
        loadSpots();
    </script>
</body>
</html>
