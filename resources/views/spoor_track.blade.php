<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rail Tracker | SpoorGo</title>
    <link rel="icon" href="{{ asset('images/SpoorGo.png') }}" type="image/png">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    
    <style>
        body, html { margin: 0; padding: 0; min-height: 100vh; font-family: 'Segoe UI', sans-serif; background: #f5f5f5; }
        
        @media (min-width: 768px) {
            body {
                /* Full screen background logic remains, but container constraint is removed */
                background-image: linear-gradient(rgba(255, 255, 255, 0.5), rgba(255, 255, 255, 0.5)), url('{{ asset('images/bgkereta.png') }}');
                background-size: cover;
                background-position: center;
                background-attachment: fixed;
                background-repeat: no-repeat;
            }
            .app-container {
                /* Resetting any previous portrait limitations */
                border-radius: 0;
                margin: 0;
                box-shadow: none;
                width: 100%;
                height: 100vh;
            }
        }

        .app-container {
            width: 100%;
            height: 100vh; /* Map needs fixed height */
            position: relative;
            box-shadow: none; /* No shadow needed for full screen */
            overflow: hidden;
            background: #242f3e;
        }

        #map { height: 100%; width: 100%; background: #242f3e; }

        /* HEADER */
        .title-overlay {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            z-index: 1000; text-align: center; pointer-events: none;
            width: 100%; padding: 0 10px;
        }
        .title-overlay h1 {
            color: #fff; font-size: 24px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 2px; text-shadow: 0 2px 10px rgba(0,0,0,0.8); margin: 0;
            white-space: nowrap;
        }
        .title-overlay .subtitle {
            color: #ddd; font-size: 13px; font-weight: 500; text-shadow: 0 1px 5px rgba(0,0,0,0.8);
        }

        /* BACK BUTTON */
        .back-btn {
            position: absolute; top: 20px; left: 20px; z-index: 1001;
            background: rgba(0,0,0,0.6); color: white;
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            text-decoration: none; border: 1px solid rgba(255,255,255,0.2);
            transition: 0.2s; backdrop-filter: blur(5px);
        }
        .back-btn:hover { background: rgba(255,255,255,0.1); transform: scale(1.05); }

        /* TOP RIGHT MENU */
        .top-menu {
            position: absolute; top: 20px; right: 20px; z-index: 1000;
            display: flex; gap: 15px;
        }
        .menu-item {
            color: #fff; font-size: 14px; font-weight: 500; cursor: pointer;
            text-shadow: 0 1px 3px rgba(0,0,0,0.8); opacity: 0.8; transition: 0.2s;
        }
        .menu-item:hover { opacity: 1; text-decoration: underline; }

        /* LEGEND */
        .legend-box {
            position: absolute; bottom: 30px; left: 20px; z-index: 1000;
            background: rgba(0,0,0,0.7); backdrop-filter: blur(5px);
            padding: 15px; border-radius: 8px; color: white; border: 1px solid rgba(255,255,255,0.1);
            max-width: 200px;
        }
        .legend-title { font-weight: 700; margin-bottom: 8px; font-size: 14px; }
        .legend-row { display: flex; align-items: center; gap: 10px; margin-bottom: 5px; font-size: 12px; }
        .swatch-line { width: 20px; height: 3px; background: #DC143C; }
        .swatch-icon { width: 12px; height: 12px; background: #FFD700; border-radius: 2px; }
        .swatch-dot { width: 10px; height: 10px; background: #00BFFF; border-radius: 50%; }

        /* FLOATING INFO LABELS (Tooltips) */
        .train-tooltip {
            background: rgba(0, 0, 0, 0.85);
            border: 1px solid #FFD700;
            color: #fff;
            border-radius: 4px; border: 1px solid #FFD700;
            padding: 2px 6px; /* Smaller padding */
            font-size: 10px; /* Smaller font */
            font-family: 'Segoe UI', sans-serif;
            box-shadow: 0 2px 5px rgba(0,0,0,0.5);
            line-height: 1.2;
            min-width: max-content;
        }
        .train-tooltip::before { border-top-color: #FFD700; }
        .leaflet-tooltip-top:before { border-top-color: rgba(0,0,0,0.85); }

        .tooltip-header { color: #FFD700; font-weight: 700; font-size: 11px; margin-bottom: 1px; }
        .tooltip-sub { color: #ccc; font-size: 9px; white-space: nowrap; }

        /* MARKERS */
        .train-icon-body {
            width: 20px; height: 20px; /* Smaller Icon */
            background: #FFD700; /* Yellow */
            border: 2px solid #fff;
            border-radius: 4px;
            box-shadow: 0 0 8px rgba(255, 215, 0, 0.6);
            display: flex; align-items: center; justify-content: center;
        }
        .train-icon-body i { color: #333; font-size: 10px; transform: rotate(-45deg); }

        .major-station {
            background: #00BFFF; /* Light Blue */
            border: 2px solid white;
            box-shadow: 0 0 10px rgba(0, 191, 255, 0.5);
        }

        /* MOBILE RESPONSIVE */
        @media (max-width: 768px) {
            .title-overlay { 
                top: 60px; /* Move down below back button */
                left: 20px; transform: none; text-align: left;
                pointer-events: none;
            }
            .title-overlay h1 { font-size: 18px; text-shadow: 0 2px 4px rgba(0,0,0,0.9); }
            .title-overlay .subtitle { font-size: 11px; color: #bbb; }
            
            .back-btn { top: 15px; left: 15px; width: 35px; height: 35px; }

            .top-menu { 
                top: 15px; right: 15px; gap: 10px; 
            }
            .menu-item { font-size: 12px; background: rgba(0,0,0,0.5); padding: 4px 8px; border-radius: 4px; }

            .legend-box {
                bottom: 20px; left: 15px; padding: 10px;
                transform: scale(0.9); origin: bottom left;
            }
            .legend-title { font-size: 12px; margin-bottom: 5px; }
            .legend-row { font-size: 10px; margin-bottom: 3px; }
            
            /* Hide excessive tooltips on mobile if zoom is far? No, user wants detail. */
            /* Just make sure they aren't huge */
            .train-tooltip { padding: 2px 5px; }
            .tooltip-header { font-size: 10px; }
            .tooltip-sub { font-size: 8px; }
        }
    </style>
</head>
<body>

    <div class="app-container">
        <div id="map"></div>
    
    <!-- Back Button -->
    <a href="{{ route('profile') }}" class="back-btn"><i class="fas fa-arrow-left"></i></a>

    <!-- UI Overlay -->
    <div class="title-overlay">
        <h1>JATIM RAIL TRACKER</h1>
        <div class="subtitle">DATA REALTIME - {{ now()->format('H:i') }} WIB</div>
    </div>

    <div class="top-menu">
        <div class="menu-item" style="border-bottom: 2px solid white;">Active</div>
        <div class="menu-item">Filter</div>
    </div>

    <div class="legend-box">
        <div class="legend-title">Keterangan</div>
        <div class="legend-row"><div class="swatch-line"></div> Rel Aktif (Main Line)</div>
        <div class="legend-row"><div class="swatch-icon"></div> Posisi Kereta</div>
        <div class="legend-row"><div class="swatch-dot"></div> Stasiun Besar</div>
    </div>
    </div> <!-- End app-container -->

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        // === CONFIG ===
        const CONFIG = {
            center: [-7.6, 112.6],
            zoom: 9,
            railColor: '#DC143C', // Crimson Red
            stationColor: '#00BFFF',
            trainSpeedBase: 0.008 // Base increment for progress
        };

        // === MAP SETUP ===
        const map = L.map('map', { 
            zoomControl: false, 
            attributionControl: false 
        }).setView(CONFIG.center, CONFIG.zoom);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/dark_all/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CARTO',
            subdomains: 'abcd', maxZoom: 19
        }).addTo(map);

        // === 1. DATA STASIUN (User JSON) ===
        // === 1. DATA STASIUN (User JSON) ===
        const STASIUN_DATA = {
            "Surabaya Gubeng": {"lat": -7.2662, "lon": 112.7661, "kota": "Surabaya"},
            "Sidoarjo": {"lat": -7.4526, "lon": 112.7160, "kota": "Sidoarjo"},
            "Lawang": {"lat": -7.8344, "lon": 112.7011, "kota": "Lawang"}, // Correct Label
            "Malang Kota Baru": {"lat": -7.9866, "lon": 112.6338, "kota": "Malang"},
            "Madiun": {"lat": -7.6253, "lon": 111.5306, "kota": "Madiun"},
            "Kediri": {"lat": -7.8223, "lon": 112.0125, "kota": "Kediri"},
            "Blitar": {"lat": -8.0967, "lon": 112.1645, "kota": "Blitar"},
            "Tulungagung": {"lat": -8.0706, "lon": 111.9056, "kota": "Tulungagung"},
            "Jember": {"lat": -8.1764, "lon": 113.7025, "kota": "Jember"},
            "Kertosono": {"lat": -7.6000, "lon": 112.0500, "kota": "Kertosono Junction"}, // Added Kertosono
            "Probolinggo": {"lat": -7.7554, "lon": 113.2081, "kota": "Probolinggo"},
            "Yogyakarta Tugu": {"lat": -7.7885, "lon": 110.3631, "kota": "Yogyakarta"} 
        };

        // Plot Stations
        Object.values(STASIUN_DATA).forEach(s => {
            L.circleMarker([s.lat, s.lon], {
                radius: 6, fillColor: CONFIG.stationColor, color: '#fff', weight: 2, fillOpacity: 1
            }).addTo(map).bindTooltip(s.kota, { 
                permanent: true, direction: 'right', offset: [5, 0], className: 'leaflet-tooltip-empty', opacity: 1
            });
        });
        
        // CSS override for tooltip text
        const style = document.createElement('style');
        style.innerHTML = `
            .leaflet-tooltip { 
                background: transparent; border: none; box-shadow: none; 
                color: #AEEEEE; font-weight: bold; text-shadow: 0 1px 3px #000; font-size: 13px;
            }
        `;
        document.head.appendChild(style);


        // === 2. DATA KOMPLEKS RUTE (RUTE_JATIM) ===
        // Prompt Logika: Setiap rute utama harus didefinisikan sebagai array koordinat (Linestring)
        const RUTE_JATIM = {
            // RUTE UTAMA (SBY - MADIUN)
            "Surabaya-Madiun": [
                [-7.2662, 112.7661], // Sby Gubeng
                [-7.295, 112.735], [-7.320, 112.720], // Wonokromo
                [-7.360, 112.690], // Sepanjang
                [-7.400, 112.620], // Krian
                [-7.440, 112.530], // Tarik
                [-7.4725, 112.4338], // Mojokerto
                [-7.500, 112.380], [-7.530, 112.280], // Curahmalang
                [-7.558, 112.233], // Jombang
                [-7.580, 112.150], // Sembung
                [-7.6000, 112.0500], // Kertosono (EXACT SHARED POINT)
                [-7.610, 111.980], // Baron
                [-7.653, 111.902], // Nganjuk
                [-7.640, 111.850], [-7.620, 111.770], // Bagor/Wilangan
                [-7.580, 111.700], // Caruban (Curve North)
                [-7.6253, 111.5306], // Madiun
                [-7.550, 111.450], // Magetan
                [-7.560, 110.820] // Solo approx
            ],
            
            // RUTE MALANG LOOP (SBY -> SIDOARJO -> BANGIL -> LAWANG -> MALANG -> KEDIRI -> KERTOSONO)
            "Surabaya-Malang-Loop": [
                [-7.2662, 112.7661], // Sby Gubeng
                [-7.350, 112.723], [-7.4526, 112.7160], // Sidoarjo
                [-7.520, 112.705], // Tanggulangin
                [-7.560, 112.705], // Porong
                [-7.601, 112.785], // Bangil (Junction)
                [-7.650, 112.750], // Climbing up
                [-7.8344, 112.7011], // Lawang (EXACT TARGET)
                [-7.900, 112.660], // Singosari
                [-7.9866, 112.6338], // Malang Kota Baru (EXACT TARGET)
                [-8.050, 112.580], // Pakisaji
                [-8.130, 112.560], // Kepanjen
                [-8.150, 112.450], // Sumberpucung
                [-8.140, 112.350], // Wlingi
                [-8.0967, 112.1645], // Blitar
                [-8.080, 112.050], // Ngunut
                [-8.0706, 111.9056], // Tulungagung
                [-7.950, 111.950], // Kras
                [-7.8223, 112.0125], // Kediri
                [-7.700, 112.030], // Papar
                [-7.6000, 112.0500] // Kertosono (EXACT SHARED POINT - Loop Close)
            ],

            // Lintas Timur (Bangil - Probolinggo - Jember - Banyuwangi)
            "Surabaya-Banyuwangi": [
                [-7.2662, 112.7661], // Sby
                [-7.4526, 112.7160], // Sidoarjo
                [-7.601, 112.785], // Bangil
                [-7.620, 112.850], // Pasuruan Coast
                [-7.6433, 112.9068], // Pasuruan Kota
                [-7.700, 113.050], // Grati
                [-7.7554, 113.2081], // Probolinggo
                [-7.780, 113.300], // Leces
                [-7.850, 113.350], // Klakah
                [-8.1764, 113.7025], // Jember
                [-8.250, 114.050], // Glenmore
                [-8.250, 114.320], // Rogojampi
                [-8.1485, 114.3965] // Banyuwangi Ketapang
            ],

            // Lintas Utara (Surabaya - Semarang)
            "Surabaya-Semarang": [
                [-7.2662, 112.7661], // Sby Gubeng
                [-7.240, 112.740], // Pasar Turi
                [-7.220, 112.650], // Kandangan
                [-7.120, 112.410], // Lamongan
                [-7.150, 112.050], // Bojonegoro
                [-7.120, 111.600], // Cepu
                [-7.100, 111.400] // Semarang
            ]
        };

        // Draw Rails
        Object.values(RUTE_JATIM).forEach(path => {
            L.polyline(path, { color: CONFIG.railColor, weight: 4, opacity: 0.9 }).addTo(map);
        });


        // === 3. LOGIKA IMPLEMENTASI PERGERAKAN ===
        
        // === 3. LOGIKA IMPLEMENTASI PERGERAKAN ===
        
        // Define Trains
        let trains = [
            { 
                id: 'KA 101', name: 'Argo Wilis', text: 'SBY-Madiun',
                routeKey: "Surabaya-Madiun", 
                speedSim: 1.5, currIdx: 0, nextIdx: 1, progress: 0.0, dir: 1,
                waitTimer: 0
            },
            { 
                id: 'KA 205', name: 'Penataran', text: 'SBY-Malang-Blitar',
                routeKey: "Surabaya-Malang-Loop", 
                speedSim: 1.2, currIdx: 0, nextIdx: 1, progress: 0.2, dir: 1,
                waitTimer: 0
            },
            {
                id: 'KA 440', name: 'Dhoho', text: 'Kertosono-Blitar (Loop)',
                routeKey: "Surabaya-Malang-Loop",
                speedSim: 1.0, currIdx: 18, nextIdx: 17, progress: 0.5, dir: -1,
                waitTimer: 0
            },
            {
                id: 'KA 312', name: 'Tawang Alun', text: 'SBY-Banyuwangi',
                routeKey: "Surabaya-Banyuwangi",
                speedSim: 1.3, currIdx: 0, nextIdx: 1, progress: 0.8, dir: 1,
                waitTimer: 0
            },
            {
                id: 'KA 501', name: 'Sembrani', text: 'SBY-Semarang',
                 routeKey: "Surabaya-Semarang",
                speedSim: 1.4, currIdx: 0, nextIdx: 1, progress: 0.1, dir: 1,
                waitTimer: 0
            }
        ];

        // Init Markers
        trains.forEach(t => {
            const icon = L.divIcon({
                className: 'train-icon-div',
                html: `<div class="train-icon-body"><i class="fas fa-arrow-up"></i></div>`,
                iconSize: [24, 24]
            });
            t.marker = L.marker([0,0], { icon: icon, zIndexOffset: 1000 }).addTo(map);
            t.marker.bindTooltip(`
                <div class="tooltip-header">${t.id}</div>
                <div class="tooltip-sub">${t.text}</div>
            `, { permanent: true, direction: 'top', className: 'train-tooltip', offset: [0, -15] });
        });

        // === FUNCTION GERAK MULUS (INTERPOLASI) ===
        function updateTrains() {
            trains.forEach(t => {
                try {
                    // Check Waiting State
                    if (t.waitTimer > 0) {
                        t.waitTimer -= 50; // Decrement approximately by frame time (50ms)
                        if (t.waitTimer <= 0) {
                             // Wake up!
                             // Direction was flipped previously, so just ensure indices are safe?
                             // Actually, we flip direction AFTER waiting usually.
                             // Let's simplified: Flip direction immediately upon arrival, but start Timer.
                             // Only move if Timer <= 0.
                        } else {
                            // Show "Stopped" status in tooltip?
                            // Optional refinement.
                            return; // Do not move
                        }
                    }

                    const route = RUTE_JATIM[t.routeKey];
                    if (!route || route.length < 2) return;

                    // Move Progress
                    t.progress += (CONFIG.trainSpeedBase * t.speedSim) * 0.05;

                    // Transisi Titik
                    if (t.progress >= 1.0) {
                        t.progress = 0.0;
                        
                        // Advance indices
                        if (t.dir === 1) {
                            t.currIdx++;
                            t.nextIdx++;
                        } else {
                            t.currIdx--;
                            t.nextIdx--;
                        }

                        // Boundary / Reversal Checks
                        let arrived = false;
                        if (t.dir === 1 && t.nextIdx >= route.length) {
                             t.dir = -1;
                             t.currIdx = route.length - 1;
                             t.nextIdx = route.length - 2;
                             arrived = true;
                        } else if (t.dir === -1 && t.nextIdx < 0) {
                            t.dir = 1;
                            t.currIdx = 0;
                            t.nextIdx = 1;
                            arrived = true;
                        }

                        if (arrived) {
                            // Random Wait: 2s to 8s
                            t.waitTimer = 2000 + Math.random() * 6000;
                        }
                    }

                    // Safety Check for Indices
                    if (!route[t.currIdx] || !route[t.nextIdx]) {
                        t.currIdx = 0; t.nextIdx = 1; t.progress = 0; t.dir = 1;
                    }

                    // Interpolation
                    const p1 = route[t.currIdx];
                    const p2 = route[t.nextIdx];

                    if (p1 && p2) {
                        const lat = p1[0] + (p2[0] - p1[0]) * t.progress;
                        const lng = p1[1] + (p2[1] - p1[1]) * t.progress;

                        // Angle Calculation (Bearing)
                        const dy = p2[0] - p1[0];
                        const dx = p2[1] - p1[1];
                        const angle = Math.atan2(dx, dy) * (180 / Math.PI);

                        // Update Visuals
                        t.marker.setLatLng([lat, lng]);
                        const el = t.marker.getElement().querySelector('.train-icon-body');
                        if(el) el.style.transform = `rotate(${angle}deg)`;
                    }
                } catch (e) {
                    console.error("Train update error:", e);
                }
            });

            requestAnimationFrame(updateTrains);
        }

        // Start Loop
        requestAnimationFrame(updateTrains);

    </script>
</body>
</html>
