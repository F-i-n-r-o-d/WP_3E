<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#059669">
    <title>HerbGo – Mapa rostlin</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
          integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
            integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <style>
        [x-cloak] { display: none !important; }
        .leaflet-container { font-family: inherit; }
        .herb-pin { background: none; border: 0; filter: drop-shadow(0 3px 4px rgba(0, 0, 0, .35)); }
        .safe-top { top: max(1rem, env(safe-area-inset-top)); }
        .safe-bottom { bottom: max(1.25rem, env(safe-area-inset-bottom)); }
        @keyframes sheet-up { from { transform: translateY(24px); opacity: 0; } to { transform: none; opacity: 1; } }
        .sheet-anim { animation: sheet-up .2s ease-out; }
        @keyframes pin-bounce { 0%, 100% { transform: translate(-50%, -100%); } 50% { transform: translate(-50%, calc(-100% - 8px)); } }
        .pin-bounce { animation: pin-bounce 1.4s ease-in-out infinite; }
    </style>
</head>
<body class="font-sans antialiased m-0 p-0 overflow-hidden bg-gray-100" x-data="{ menuOpen: false }" @keydown.escape.window="menuOpen = false">

    <!-- 1. MAPA PŘES CELOU OBRAZOVKU -->
    <div id="map" class="w-screen z-0" style="height: 100vh; height: 100dvh;"></div>

    <!-- 2. HORNÍ LIŠTA: HAMBURGER MENU + GPS TLAČÍTKO -->
    <div id="top-bar" class="fixed safe-top left-4 right-4 z-[1000] flex items-center justify-between pointer-events-none">
        <button @click="menuOpen = true" aria-label="Otevřít menu"
                class="pointer-events-auto bg-white/95 backdrop-blur shadow-lg rounded-2xl p-3 text-gray-800 hover:bg-emerald-50 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
            </svg>
        </button>

        <div class="pointer-events-none flex items-center gap-2 bg-white/95 backdrop-blur shadow-lg rounded-2xl px-4 py-2.5">
            <x-application-logo class="w-5 h-5 text-emerald-600" />
            <span class="font-bold text-emerald-800 tracking-tight">HerbGo</span>
        </div>

        <button id="locate-btn" title="Moje poloha" aria-label="Moje poloha"
                class="pointer-events-auto bg-white/95 backdrop-blur shadow-lg rounded-2xl p-3 text-emerald-700 hover:bg-emerald-50 transition">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="3" stroke-width="2"/>
                <path stroke-linecap="round" stroke-width="2" d="M12 2v3M12 19v3M2 12h3M19 12h3"/>
                <circle cx="12" cy="12" r="7.5" stroke-width="2"/>
            </svg>
        </button>
    </div>

    <!-- Hláška, když v okolí nic není -->
    <div id="empty-hint" class="hidden fixed left-1/2 -translate-x-1/2 z-[1000] bg-white/95 backdrop-blur shadow-lg rounded-full px-4 py-2 text-sm text-gray-600 pointer-events-none whitespace-nowrap"
         style="top: calc(max(1rem, env(safe-area-inset-top)) + 4.25rem);">
        🌱 Tady zatím nikdo nic nenašel – buďte první!
    </div>

    <!-- 3. VYSOUVACÍ HAMBURGER MENU -->
    <div x-show="menuOpen" x-cloak
         x-transition.opacity
         @click="menuOpen = false"
         class="fixed inset-0 bg-black/40 z-[1002]"></div>

    <aside x-show="menuOpen" x-cloak
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="fixed top-0 left-0 bottom-0 w-72 max-w-[85vw] bg-white shadow-2xl z-[1003] p-6 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between border-b pb-4">
                <div class="flex items-center gap-3">
                    <span class="flex items-center justify-center w-10 h-10 rounded-xl bg-emerald-600">
                        <x-application-logo class="w-6 h-6 text-white" />
                    </span>
                    <div>
                        <h1 class="text-xl font-bold text-emerald-700 leading-tight">HerbGo</h1>
                        <p class="text-xs text-gray-500">{{ auth()->user()->name }}</p>
                    </div>
                </div>
                <button @click="menuOpen = false" aria-label="Zavřít menu" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
            </div>

            <nav class="mt-6 space-y-2">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl bg-emerald-50 text-emerald-800 font-medium">
                    <span>🗺️</span> Mapa rostlin
                </a>
                <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-700 hover:bg-gray-100">
                    <span>👤</span> Profil
                </a>
                <span class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 cursor-not-allowed">
                    <span>📖</span> Moje nálezy <span class="ml-auto text-xs">(brzy)</span>
                </span>
                <span class="flex items-center gap-3 px-4 py-3 rounded-xl text-gray-400 cursor-not-allowed">
                    <span>🏆</span> Žebříček <span class="ml-auto text-xs">(brzy)</span>
                </span>
            </nav>
        </div>

        <form method="POST" action="{{ route('logout') }}" class="border-t pt-4">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-3 rounded-xl text-red-600 hover:bg-red-50 font-medium">
                Odhlásit se
            </button>
        </form>
    </aside>

    <!-- 4. PLOVOUCÍ TLAČÍTKO "+" PRO PŘIDÁNÍ ROSTLINY -->
    <button type="button" id="add-spot-btn" aria-label="Přidat rostlinu"
            class="fixed safe-bottom right-5 z-[1000] w-16 h-16 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full shadow-2xl flex items-center justify-center text-4xl font-light transition transform active:scale-95">
        <span class="-mt-1">+</span>
    </button>

    <!-- 5. KROK 1: VÝBĚR POLOHY (špendlík uprostřed mapy) -->
    <div id="place-overlay" class="hidden">
        <svg class="pin-bounce fixed left-1/2 top-1/2 z-[1001] pointer-events-none drop-shadow-lg" width="44" height="56" viewBox="0 0 44 56" aria-hidden="true">
            <path d="M22 0C10 0 0 9.6 0 21.5 0 37 22 56 22 56s22-19 22-34.5C44 9.6 34 0 22 0z" fill="#059669"/>
            <circle cx="22" cy="21" r="9" fill="#fff"/>
            <circle cx="22" cy="21" r="4.5" fill="#059669"/>
        </svg>

        <div class="fixed safe-top left-4 right-4 z-[1001] bg-emerald-700 text-white rounded-2xl shadow-xl px-4 py-3 text-sm text-center">
            Posuňte mapu tak, aby špendlík ukazoval přesně na rostlinu
        </div>

        <div class="fixed safe-bottom left-4 right-4 md:left-1/2 md:right-auto md:-translate-x-1/2 md:w-[28rem] z-[1001] flex gap-2">
            <button type="button" id="place-cancel" class="flex-1 bg-white rounded-xl shadow-lg px-4 py-3 font-semibold text-gray-700 hover:bg-gray-50">Zrušit</button>
            <button type="button" id="place-gps" class="bg-white rounded-xl shadow-lg px-4 py-3 font-semibold text-emerald-700 hover:bg-emerald-50" title="Moje poloha" aria-label="Moje poloha">📍</button>
            <button type="button" id="place-next" class="flex-[2] bg-emerald-600 rounded-xl shadow-lg px-4 py-3 font-semibold text-white hover:bg-emerald-700">Pokračovat</button>
        </div>
    </div>

    <!-- 6. KROK 2: FORMULÁŘ NOVÉHO NÁLEZU -->
    <div id="form-sheet" class="hidden fixed inset-0 z-[1001]">
        <div class="absolute inset-0 bg-black/40" id="form-backdrop"></div>
        <div class="sheet-anim absolute inset-x-0 bottom-0 md:inset-x-auto md:right-6 md:bottom-6 md:w-[28rem] bg-white rounded-t-3xl md:rounded-3xl shadow-2xl overflow-y-auto"
             style="max-height: 90vh; max-height: 90dvh; padding-bottom: env(safe-area-inset-bottom);">
            <div class="p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900">Nová rostlina</h2>
                    <button type="button" id="form-close" aria-label="Zavřít" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
                </div>

                <!-- Fotka -->
                <label for="photo-input" id="photo-drop"
                       class="relative flex flex-col items-center justify-center h-44 rounded-2xl border-2 border-dashed border-gray-300 bg-gray-50 text-gray-500 hover:border-emerald-400 hover:bg-emerald-50/50 cursor-pointer overflow-hidden transition">
                    <img id="photo-preview" alt="Náhled fotky" class="hidden absolute inset-0 w-full h-full object-cover">
                    <div id="photo-placeholder" class="text-center">
                        <div class="text-3xl">📷</div>
                        <div class="text-sm font-medium mt-1">Vyfotit nebo vybrat fotku</div>
                    </div>
                </label>
                <input type="file" id="photo-input" accept="image/*" class="sr-only">

                <!-- Druh -->
                <div class="mt-4 relative">
                    <label for="species-input" class="block text-sm font-medium text-gray-700">Druh rostliny</label>
                    <input type="text" id="species-input" autocomplete="off" placeholder="např. Bellis perennis nebo daisy"
                           class="mt-1 block w-full border-gray-300 focus:border-emerald-500 focus:ring-emerald-500 rounded-xl shadow-sm">
                    <p id="species-status" class="hidden text-xs text-gray-500 mt-1"></p>
                    <ul id="species-list" class="hidden absolute left-0 right-0 mt-1 bg-white border border-gray-200 rounded-xl shadow-xl max-h-56 overflow-y-auto z-10"></ul>
                    <div id="species-chip" class="hidden mt-2 items-center gap-2 bg-emerald-50 text-emerald-800 rounded-xl px-3 py-2 text-sm"></div>
                </div>

                <p id="form-coords" class="mt-4 text-xs text-gray-500"></p>
                <p id="form-error" class="hidden mt-3 text-sm text-red-600 bg-red-50 rounded-xl px-3 py-2"></p>

                <div class="mt-5 flex gap-2">
                    <button type="button" id="form-back" class="flex-1 bg-white border border-gray-300 rounded-xl px-4 py-3 font-semibold text-gray-700 hover:bg-gray-50">Zpět</button>
                    <button type="button" id="form-submit" class="flex-[2] bg-emerald-600 rounded-xl px-4 py-3 font-semibold text-white hover:bg-emerald-700 disabled:opacity-50 disabled:cursor-not-allowed">Uložit nález</button>
                </div>
            </div>
        </div>
    </div>

    <!-- 7. SPODNÍ KARTA S DETAILEM ROSTLINY PO KLIKNUTÍ NA ŠPENDLÍK -->
    <div id="spot-card" class="hidden sheet-anim fixed safe-bottom left-4 right-4 md:left-auto md:right-6 md:w-96 bg-white rounded-2xl shadow-2xl z-[1001] overflow-hidden border border-gray-100">
        <div class="relative h-44 bg-emerald-50 flex items-center justify-center text-5xl">
            <span aria-hidden="true">🌿</span>
            <img id="card-photo" src="" alt="Rostlina" class="absolute inset-0 w-full h-full object-cover">
            <button id="close-card" aria-label="Zavřít" class="absolute top-3 right-3 bg-black/60 text-white w-8 h-8 rounded-full flex items-center justify-center hover:bg-black">
                &times;
            </button>
        </div>
        <div class="p-4">
            <h2 id="card-common-name" class="text-lg font-bold text-gray-900"></h2>
            <p id="card-scientific-name" class="text-sm italic text-emerald-700"></p>
            <div class="mt-2 flex flex-wrap gap-2 text-xs text-gray-600">
                <span id="card-family" class="bg-gray-100 px-2.5 py-1 rounded-full"></span>
                <span id="card-genus" class="hidden bg-gray-100 px-2.5 py-1 rounded-full"></span>
                <span id="card-author" class="bg-emerald-50 text-emerald-800 px-2.5 py-1 rounded-full"></span>
            </div>
        </div>
    </div>

    <!-- 8. TOAST -->
    <div id="toast" class="hidden fixed left-1/2 -translate-x-1/2 z-[1100] max-w-[90vw] bg-gray-900 text-white text-sm rounded-full px-4 py-2.5 shadow-xl"
         style="top: max(1rem, env(safe-area-inset-top));"></div>

    <script>
        const URLS = {
            spots: @json(route('spots.bounds')),
            store: @json(route('spots.store')),
            species: @json(route('species.search')),
            login: @json(route('login')),
        };
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const $ = id => document.getElementById(id);

        // Stav obrazovky: 'browse' | 'place' | 'form'
        let mode = 'browse';
        let spotLatLng = null;        // vybraná poloha nového nálezu
        let selectedSpecies = null;   // vybraný druh z GBIF
        let photoFile = null;         // zmenšená fotka

        // ---------- MAPA ----------
        // Výchozí střed mapy (Pardubice)
        const map = L.map('map', { zoomControl: false }).setView([50.0343, 15.7812], 14);
        map.attributionControl.setPosition('bottomleft');

        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        // Vlastní zelený špendlík
        const pinIcon = L.divIcon({
            className: 'herb-pin',
            html: '<svg width="34" height="44" viewBox="0 0 44 56"><path d="M22 0C10 0 0 9.6 0 21.5 0 37 22 56 22 56s22-19 22-34.5C44 9.6 34 0 22 0z" fill="#059669"/><circle cx="22" cy="21" r="9" fill="#fff"/><circle cx="22" cy="21" r="4.5" fill="#059669"/></svg>',
            iconSize: [34, 44],
            iconAnchor: [17, 44],
        });

        const spotsLayer = L.layerGroup().addTo(map);
        const markers = new Map();   // id -> marker
        let loadController = null;

        function showToast(text, ms = 3000) {
            const t = $('toast');
            t.textContent = text;
            t.classList.remove('hidden');
            clearTimeout(showToast.timer);
            showToast.timer = setTimeout(() => t.classList.add('hidden'), ms);
        }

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

        // Načtení špendlíků z Laravelu pro aktuální výřez mapy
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
                spots.forEach(spot => {
                    seen.add(spot.id);
                    if (markers.has(spot.id)) return;
                    const marker = L.marker([spot.latitude, spot.longitude], {
                        icon: pinIcon,
                        title: spot.species.common_name || spot.species.scientific_name,
                    }).addTo(spotsLayer);
                    marker.on('click', () => showSpotCard(spot));
                    markers.set(spot.id, marker);
                });
                // Odstraníme špendlíky, které už nejsou ve výřezu
                for (const [id, marker] of markers) {
                    if (!seen.has(id)) { spotsLayer.removeLayer(marker); markers.delete(id); }
                }

                $('empty-hint').classList.toggle('hidden', spots.length > 0 || mode !== 'browse');
            } catch (e) {
                if (e.name !== 'AbortError') console.error('Načtení špendlíků selhalo:', e);
            }
        }

        let moveTimer = null;
        map.on('moveend', () => {
            clearTimeout(moveTimer);
            moveTimer = setTimeout(loadSpots, 250);
        });

        // ---------- KARTA S DETAILEM ----------
        function showSpotCard(spot) {
            const title = spot.species.common_name || spot.species.scientific_name;
            const photo = $('card-photo');
            photo.onerror = () => photo.classList.add('hidden');
            photo.classList.toggle('hidden', !spot.photo_url);
            photo.src = spot.photo_url || '';

            $('card-common-name').textContent = title;
            $('card-scientific-name').textContent = spot.species.scientific_name;
            $('card-family').textContent = spot.species.family ? `Čeleď: ${spot.species.family}` : 'Rostlina';
            const genus = $('card-genus');
            genus.textContent = spot.species.genus ? `Rod: ${spot.species.genus}` : '';
            genus.classList.toggle('hidden', !spot.species.genus);
            $('card-author').textContent = `Přidal: ${spot.author} (${spot.created_at})`;
            $('spot-card').classList.remove('hidden');
        }

        function hideSpotCard() { $('spot-card').classList.add('hidden'); }
        $('close-card').addEventListener('click', hideSpotCard);
        map.on('click', hideSpotCard);

        // ---------- GPS POLOHA ----------
        let userMarker = null;
        let userCircle = null;

        function locateUser({ silent = false, zoom = 16 } = {}) {
            if (!navigator.geolocation) {
                if (!silent) showToast('Tento prohlížeč nepodporuje určení polohy.');
                return;
            }
            navigator.geolocation.getCurrentPosition(pos => {
                const latlng = [pos.coords.latitude, pos.coords.longitude];
                const radius = Math.max(pos.coords.accuracy || 30, 15);
                map.setView(latlng, Math.max(map.getZoom(), zoom));

                if (!userMarker) {
                    userMarker = L.circleMarker(latlng, {
                        radius: 8, color: '#ffffff', weight: 2, fillColor: '#2563eb', fillOpacity: 1, interactive: false,
                    }).addTo(map);
                    userCircle = L.circle(latlng, {
                        radius, color: '#3b82f6', weight: 1, fillOpacity: 0.12, interactive: false,
                    }).addTo(map);
                } else {
                    userMarker.setLatLng(latlng);
                    userCircle.setLatLng(latlng).setRadius(radius);
                }
            }, err => {
                if (silent) return;
                showToast(err.code === 1
                    ? 'Přístup k poloze je zakázaný. Povolte ho v nastavení prohlížeče.'
                    : 'Polohu se nepodařilo zjistit.');
            }, { enableHighAccuracy: true, timeout: 10000, maximumAge: 15000 });
        }

        $('locate-btn').addEventListener('click', () => locateUser());

        // ---------- PŘIDÁNÍ NOVÉ ROSTLINY ----------
        function setMode(next) {
            mode = next;
            $('place-overlay').classList.toggle('hidden', next !== 'place');
            $('form-sheet').classList.toggle('hidden', next !== 'form');
            $('add-spot-btn').classList.toggle('hidden', next !== 'browse');
            $('top-bar').classList.toggle('hidden', next !== 'browse');
            if (next !== 'browse') { hideSpotCard(); $('empty-hint').classList.add('hidden'); }
            else loadSpots();
        }

        $('add-spot-btn').addEventListener('click', () => setMode('place'));
        $('place-cancel').addEventListener('click', () => setMode('browse'));
        $('place-gps').addEventListener('click', () => locateUser({ zoom: 18 }));

        $('place-next').addEventListener('click', () => {
            spotLatLng = map.getCenter();
            $('form-coords').textContent = `📍 Poloha: ${spotLatLng.lat.toFixed(5)}, ${spotLatLng.lng.toFixed(5)}`;
            hideFormError();
            setMode('form');
        });

        function closeForm() { resetForm(); setMode('browse'); }
        $('form-back').addEventListener('click', () => setMode('place'));
        $('form-close').addEventListener('click', closeForm);
        $('form-backdrop').addEventListener('click', closeForm);

        document.addEventListener('keydown', e => {
            if (e.key !== 'Escape') return;
            if (mode === 'form') closeForm();
            else if (mode === 'place') setMode('browse');
            else hideSpotCard();
        });

        function showFormError(text) { const el = $('form-error'); el.textContent = text; el.classList.remove('hidden'); }
        function hideFormError() { $('form-error').classList.add('hidden'); }

        function resetForm() {
            photoFile = null;
            selectedSpecies = null;
            $('photo-input').value = '';
            const preview = $('photo-preview');
            if (preview.dataset.url) { URL.revokeObjectURL(preview.dataset.url); delete preview.dataset.url; }
            preview.classList.add('hidden');
            preview.removeAttribute('src');
            $('photo-placeholder').classList.remove('hidden');
            $('species-input').value = '';
            $('species-input').classList.remove('hidden');
            $('species-chip').classList.add('hidden');
            $('species-chip').classList.remove('flex');
            $('species-list').classList.add('hidden');
            $('species-status').classList.add('hidden');
            hideFormError();
        }

        // --- Fotka: zmenšíme ji v prohlížeči (fotky z mobilu mají často 5–10 MB) ---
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

        $('photo-input').addEventListener('change', async e => {
            const file = e.target.files[0];
            if (!file) return;
            hideFormError();
            photoFile = await shrinkImage(file);
            const preview = $('photo-preview');
            if (preview.dataset.url) URL.revokeObjectURL(preview.dataset.url);
            preview.dataset.url = URL.createObjectURL(photoFile);
            preview.src = preview.dataset.url;
            preview.classList.remove('hidden');
            $('photo-placeholder').classList.add('hidden');
        });

        // --- Druh: našeptávač přes GBIF ---
        let speciesTimer = null;
        let speciesController = null;

        function renderSpeciesList(items) {
            const list = $('species-list');
            list.replaceChildren();
            if (!items.length) {
                const li = document.createElement('li');
                li.className = 'px-4 py-3 text-sm text-gray-500';
                li.textContent = 'Nic nenalezeno. Zkuste latinský název.';
                list.appendChild(li);
            }
            items.forEach(item => {
                const li = document.createElement('li');
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'w-full text-left px-4 py-2.5 hover:bg-emerald-50 border-b border-gray-100 last:border-0';

                const title = document.createElement('div');
                title.className = 'text-sm font-medium text-gray-900';
                title.textContent = item.common_name || item.scientific_name;
                const sub = document.createElement('div');
                sub.className = 'text-xs text-gray-500';
                const latin = document.createElement('i');
                latin.textContent = item.scientific_name;
                sub.appendChild(latin);
                if (item.family) sub.append(` · ${item.family}`);

                btn.append(title, sub);
                btn.addEventListener('click', () => selectSpecies(item));
                li.appendChild(btn);
                list.appendChild(li);
            });
            list.classList.remove('hidden');
        }

        function selectSpecies(item) {
            selectedSpecies = item;
            $('species-list').classList.add('hidden');
            $('species-status').classList.add('hidden');
            $('species-input').classList.add('hidden');

            const chip = $('species-chip');
            chip.replaceChildren();
            const text = document.createElement('div');
            text.className = 'flex-1 min-w-0';
            const name = document.createElement('div');
            name.className = 'font-semibold truncate';
            name.textContent = item.common_name || item.scientific_name;
            const latin = document.createElement('div');
            latin.className = 'text-xs italic truncate';
            latin.textContent = item.scientific_name;
            text.append(name, latin);

            const change = document.createElement('button');
            change.type = 'button';
            change.className = 'text-xs font-semibold underline';
            change.textContent = 'Změnit';
            change.addEventListener('click', () => {
                selectedSpecies = null;
                chip.classList.add('hidden'); chip.classList.remove('flex');
                $('species-input').classList.remove('hidden');
                $('species-input').focus();
            });
            chip.append(text, change);
            chip.classList.remove('hidden'); chip.classList.add('flex');
            hideFormError();
        }

        $('species-input').addEventListener('input', e => {
            const q = e.target.value.trim();
            selectedSpecies = null;
            clearTimeout(speciesTimer);
            const status = $('species-status');

            if (q.length < 2) {
                $('species-list').classList.add('hidden');
                status.classList.add('hidden');
                return;
            }

            speciesTimer = setTimeout(async () => {
                if (speciesController) speciesController.abort();
                speciesController = new AbortController();
                status.textContent = 'Hledám…';
                status.classList.remove('hidden');
                try {
                    const res = await api(`${URLS.species}?q=${encodeURIComponent(q)}`, { signal: speciesController.signal });
                    if (!res.ok) throw new Error('HTTP ' + res.status);
                    renderSpeciesList(await res.json());
                    status.classList.add('hidden');
                } catch (err) {
                    if (err.name === 'AbortError') return;
                    $('species-list').classList.add('hidden');
                    status.textContent = 'Vyhledávání druhů je momentálně nedostupné. Zkuste to za chvíli.';
                }
            }, 300);
        });

        // --- Odeslání ---
        $('form-submit').addEventListener('click', async () => {
            hideFormError();
            if (!photoFile) return showFormError('Přidejte fotku rostliny.');
            if (!selectedSpecies) return showFormError('Vyberte druh rostliny ze seznamu.');

            const fd = new FormData();
            fd.append('photo', photoFile);
            fd.append('gbif_key', selectedSpecies.gbif_key);
            fd.append('scientific_name', selectedSpecies.scientific_name);
            ['common_name', 'family', 'genus'].forEach(k => { if (selectedSpecies[k]) fd.append(k, selectedSpecies[k]); });
            fd.append('latitude', spotLatLng.lat);
            fd.append('longitude', spotLatLng.lng);

            const btn = $('form-submit');
            btn.disabled = true;
            btn.textContent = 'Ukládám…';

            try {
                const res = await api(URLS.store, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF }, body: fd });
                const data = await res.json().catch(() => ({}));

                if (res.status === 422) {
                    const first = Object.values(data.errors || {})[0];
                    return showFormError(first ? first[0] : 'Zkontrolujte vyplněné údaje.');
                }
                if (res.status === 413) return showFormError('Fotka je příliš velká.');
                if (!res.ok) return showFormError('Nález se nepodařilo uložit. Zkuste to prosím znovu.');

                resetForm();
                setMode('browse');
                showToast('Nález byl uložen 🌱');
                map.setView([data.latitude, data.longitude], Math.max(map.getZoom(), 17));
                showSpotCard(data);
            } catch (err) {
                if (err.message !== 'Přihlášení vypršelo') showFormError('Chyba připojení. Zkontrolujte internet a zkuste to znovu.');
            } finally {
                btn.disabled = false;
                btn.textContent = 'Uložit nález';
            }
        });

        // První načtení
        loadSpots();
        locateUser({ silent: true });
    </script>
</body>
</html>
