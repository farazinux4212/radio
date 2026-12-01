<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#2c1606">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <link rel="manifest" href="manifest.json?v=<?php echo time(); ?>">
    <link rel="apple-touch-icon" href="radio_192x192.png">
    <title>Nostalgia FM - Radio Klasik Jawa Tengah</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:wght@400;700&family=Playfair+Display:ital,wght@0,600;0,800;1,600&family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root, [data-skin="jati"] {
            --wood-dark: #2c1606;
            --wood-mid: #542a0c;
            --wood-light: #7c3f13;
            --cabinet-border: #221003;
            --bezel-top: #1f0f04;
            --bezel-bottom: #3a1d08;
            --grille-bg: #382a1e;
            --grille-dot: #140e09;
            --brass-light: #f3e5ab;
            --brass-mid: #d4af37;
            --brass-dark: #997a15;
            --dial-bg: #221c15;
            --dial-on-center: #4d3312;
            --dial-on-edge: #120b04;
            --dial-glow: #ffcf7d;
            --knob-center: #3a2210;
            --knob-edge: #0d0602;
        }

        [data-skin="bakelit"] {
            --wood-dark: #0a0a0c;
            --wood-mid: #1c1d21;
            --wood-light: #2e3036;
            --cabinet-border: #050505;
            --bezel-top: #09090b;
            --bezel-bottom: #18181b;
            --grille-bg: #18181b;
            --grille-dot: #050505;
            --brass-light: #f4f4f5;
            --brass-mid: #a1a1aa;
            --brass-dark: #52525b;
            --dial-bg: #09141a;
            --dial-on-center: #0c3b49;
            --dial-on-edge: #04131a;
            --dial-glow: #67e8f9;
            --knob-center: #27272a;
            --knob-edge: #09090b;
        }

        [data-skin="mint"] {
            --wood-dark: #134e4a;
            --wood-mid: #287a71;
            --wood-light: #48a999;
            --cabinet-border: #0f3f3c;
            --bezel-top: #11423e;
            --bezel-bottom: #1f635c;
            --grille-bg: #d6ceb8;
            --grille-dot: #8c826b;
            --brass-light: #fef3c7;
            --brass-mid: #f59e0b;
            --brass-dark: #b45309;
            --dial-bg: #1e2422;
            --dial-on-center: #3b4220;
            --dial-on-edge: #14170b;
            --dial-glow: #fde047;
            --knob-center: #f5ebd6;
            --knob-edge: #b8a686;
        }

        [data-skin="marun"] {
            --wood-dark: #2e070d;
            --wood-mid: #590d19;
            --wood-light: #801526;
            --cabinet-border: #1f0408;
            --bezel-top: #26050a;
            --bezel-bottom: #470a14;
            --grille-bg: #2b1418;
            --grille-dot: #120406;
            --brass-light: #fde68a;
            --brass-mid: #eab308;
            --brass-dark: #854d0e;
            --dial-bg: #1c1012;
            --dial-on-center: #522112;
            --dial-on-edge: #1a0904;
            --dial-glow: #fdba74;
            --knob-center: #4a0d17;
            --knob-edge: #1a0307;
        }

        [data-skin="perak"] {
            --wood-dark: #334155;
            --wood-mid: #64748b;
            --wood-light: #94a3b8;
            --cabinet-border: #1e293b;
            --bezel-top: #1e293b;
            --bezel-bottom: #334155;
            --grille-bg: #1e293b;
            --grille-dot: #0f172a;
            --brass-light: #f8fafc;
            --brass-mid: #cbd5e1;
            --brass-dark: #64748b;
            --dial-bg: #0f172a;
            --dial-on-center: #1e3a8a;
            --dial-on-edge: #091128;
            --dial-glow: #93c5fd;
            --knob-center: #475569;
            --knob-edge: #1e293b;
        }

        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        body {
            background: radial-gradient(circle at center, #2b2520 0%, #110e0c 100%);
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            color: #e6dace;
            margin: 0;
            padding: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .wood-cabinet {
            background: 
                repeating-linear-gradient(90deg, rgba(0,0,0,0.06) 0px, rgba(0,0,0,0.06) 2px, transparent 2px, transparent 8px),
                linear-gradient(145deg, var(--wood-light) 0%, var(--wood-mid) 45%, var(--wood-dark) 100%);
            box-shadow: 
                0 20px 50px rgba(0,0,0,0.85),
                inset 0 2px 4px rgba(255,255,255,0.25),
                inset 0 -10px 25px rgba(0,0,0,0.8);
            border: 6px solid var(--cabinet-border);
            border-radius: 2rem;
            padding: 16px;
            width: 100%;
            max-width: 768px;
            position: relative;
        }

        .wood-inner-bezel {
            background: linear-gradient(180deg, var(--bezel-top) 0%, var(--bezel-bottom) 100%);
            box-shadow: inset 0 6px 12px rgba(0,0,0,0.9);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 16px;
        }

        .speaker-grille {
            background-color: var(--grille-bg);
            background-image: 
                radial-gradient(var(--grille-dot) 35%, transparent 36%),
                radial-gradient(var(--grille-dot) 35%, transparent 36%),
                linear-gradient(45deg, rgba(212, 175, 55, 0.1) 25%, transparent 25%, transparent 75%, rgba(212, 175, 55, 0.1) 75%, rgba(212, 175, 55, 0.1));
            background-size: 8px 8px, 8px 8px, 16px 16px, 16px 16px;
            border: 3px solid var(--brass-dark);
            border-radius: 16px;
            padding: 12px;
            margin-bottom: 16px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: space-between;
            min-height: 140px;
        }

        .brass-trim {
            background: linear-gradient(90deg, var(--brass-dark) 0%, var(--brass-light) 30%, var(--brass-mid) 50%, var(--brass-light) 70%, var(--brass-dark) 100%);
        }

        .brass-plate {
            background: linear-gradient(135deg, var(--brass-light) 0%, var(--brass-mid) 50%, var(--brass-dark) 100%);
            color: #261b03;
            text-shadow: 0 1px 0 rgba(255,255,255,0.4);
        }

        .dial-window {
            background: var(--dial-bg);
            box-shadow: inset 0 0 35px #000000;
            border: 4px solid var(--brass-dark);
            border-radius: 10px;
            padding: 12px;
            position: relative;
            overflow: hidden;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            cursor: pointer;
        }

        .dial-window.powered-on {
            background: radial-gradient(ellipse at center, var(--dial-on-center) 0%, var(--dial-on-edge) 90%);
        }

        .dial-glass-reflection {
            background: linear-gradient(135deg, rgba(255,255,255,0.08) 0%, transparent 40%);
            pointer-events: none;
            position: absolute;
            inset: 0;
            z-index: 1;
        }

        .dial-text {
            font-family: 'Courier Prime', monospace;
            color: #7c6c55;
        }

        .powered-on .dial-text {
            color: var(--dial-glow);
            text-shadow: 0 0 8px var(--dial-glow);
        }

        .needle {
            width: 3px;
            background: linear-gradient(to bottom, #ff3300 0%, #ff5500 80%, transparent 100%);
            position: absolute;
            top: 0;
            bottom: 0;
            z-index: 2;
            transition: left 0.1s ease-out;
            pointer-events: none;
        }

        .magic-eye {
            width: 22px;
            height: 22px;
            border-radius: 50%;
            background: #0d1a0d;
            border: 2px solid #5a4b3c;
            box-shadow: inset 0 0 5px #000;
            display: inline-block;
        }

        .magic-eye.powered-on {
            background: radial-gradient(circle, #2f7a2f 20%, #092409 85%);
        }

        .magic-eye.stereo-lock {
            background: radial-gradient(circle, #50ff50 10%, #159915 60%, #052605 90%);
            box-shadow: 0 0 10px rgba(80, 255, 80, 0.6);
        }

        .knob-outer {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: conic-gradient(
                #b89225 0deg, #f3e5ab 45deg, #876810 90deg, 
                #d4af37 135deg, #75590b 180deg, #e8d07d 225deg, 
                #947414 270deg, #f3e5ab 315deg, #b89225 360deg
            );
            box-shadow: 0 6px 14px rgba(0,0,0,0.8);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            touch-action: none;
            position: relative;
            z-index: 5;
        }

        .knob-inner {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: radial-gradient(circle at 35% 35%, var(--knob-center) 0%, var(--knob-edge) 85%);
            border: 2px solid var(--brass-dark);
            position: relative;
            pointer-events: none;
        }

        .knob-marker {
            width: 3px;
            height: 14px;
            background: #f3e5ab;
            position: absolute;
            top: 4px;
            left: 50%;
            transform: translateX(-50%);
            border-radius: 2px;
        }

        .push-btn {
            background: linear-gradient(180deg, #f5ebd6 0%, #d9c398 85%, #9e8456 100%);
            border: 2px solid #2b1d0c;
            border-bottom-width: 5px;
            color: #2b1d0c;
            box-shadow: 0 4px 8px rgba(0,0,0,0.6);
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            padding: 8px 12px;
            touch-action: manipulation;
            position: relative;
            z-index: 5;
        }

        .push-btn:active, .push-btn.active {
            transform: translateY(3px);
            border-bottom-width: 2px;
            background: linear-gradient(180deg, #d1bf99 0%, #bfa678 100%);
        }

        .power-btn {
            background: linear-gradient(180deg, #b91c1c 0%, #7f1d1d 100%);
            color: #fff;
            border-color: #450a0a;
        }

        .power-btn.active {
            background: linear-gradient(180deg, #15803d 0%, #166534 100%);
            border-color: #052e16;
        }

        input[type=range].vintage-slider {
            -webkit-appearance: none;
            background: #1f1105;
            height: 6px;
            border-radius: 3px;
            border: 1px solid var(--brass-dark);
            width: 110px;
        }
        input[type=range].vintage-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            height: 20px;
            width: 14px;
            border-radius: 2px;
            background: linear-gradient(180deg, #f3e5ab, #b89121);
            border: 1px solid #2b1d0c;
            cursor: pointer;
        }

        /* MODAL INSTALL TENGAH */
        #installModal {
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.85);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 99999;
            padding: 20px;
        }
        .modal-content {
            background: #2c1606;
            border: 4px solid var(--brass-mid);
            border-radius: 20px;
            padding: 24px;
            max-width: 340px;
            width: 100%;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.9);
        }

        .vintage-logo { font-family: 'Playfair Display', serif; }

        @media (max-width: 640px) {
            .wood-cabinet { padding: 12px !important; border-width: 4px; }
            .speaker-grille { min-height: 120px !important; padding: 8px !important; }
            .dial-window { min-height: 110px !important; padding: 8px !important; }
            .knob-outer { width: 60px !important; height: 60px !important; }
            .knob-inner { width: 46px !important; height: 46px !important; }
        }
    </style>
</head>
<body>

    <!-- Header & Pemilih Skin -->
    <div class="w-full max-w-3xl flex flex-wrap items-center justify-between gap-2 mb-3">
        <div class="flex items-center gap-2">
            <i class="fas fa-broadcast-tower text-amber-400 text-lg animate-pulse"></i>
            <div>
                <h1 class="text-xl sm:text-2xl font-bold vintage-logo text-amber-100 tracking-wide m-0">Nostalgia FM</h1>
                <div class="text-[10px] text-amber-400/80 font-mono">Radio Klasik Jawa Tengah</div>
            </div>
        </div>

        <div class="bg-stone-900/90 border border-amber-800/50 rounded-lg px-2.5 py-1.5 flex items-center gap-2">
            <span class="text-[10px] font-mono text-amber-300"><i class="fas fa-palette"></i> Skin:</span>
            <div class="flex items-center gap-1.5" id="skinSelector">
                <button type="button" data-skin-target="jati" class="skin-btn w-5 h-5 rounded-full bg-[#7c3f13] border-2 border-amber-400" title="Jati"></button>
                <button type="button" data-skin-target="bakelit" class="skin-btn w-5 h-5 rounded-full bg-zinc-800 border-2 border-stone-600" title="Hitam"></button>
                <button type="button" data-skin-target="mint" class="skin-btn w-5 h-5 rounded-full bg-teal-500 border-2 border-stone-600" title="Mint"></button>
                <button type="button" data-skin-target="marun" class="skin-btn w-5 h-5 rounded-full bg-rose-900 border-2 border-stone-600" title="Marun"></button>
                <button type="button" data-skin-target="perak" class="skin-btn w-5 h-5 rounded-full bg-slate-400 border-2 border-stone-600" title="Perak"></button>
            </div>
        </div>
    </div>

    <!-- KABINET UTAMA RADIO -->
    <div class="wood-cabinet">
        <div class="brass-trim h-1 w-full rounded-full mb-3"></div>

        <!-- SPEAKER AREA -->
        <div class="speaker-grille" id="speakerArea">
            <div class="w-full flex items-center justify-center gap-2 opacity-50">
                <div class="h-0.5 flex-1 brass-trim"></div>
                <div class="w-2 h-2 rotate-45 brass-plate"></div>
                <div class="h-0.5 flex-1 brass-trim"></div>
            </div>

            <div class="brass-plate px-5 py-1.5 rounded-lg border-2 border-amber-950/80 text-center shadow-lg my-1">
                <span class="vintage-logo italic font-black text-lg sm:text-xl block leading-none">Suara Emas</span>
                <span class="text-[8px] font-bold tracking-widest uppercase block mt-0.5">Hi-Fi Vacuum Tube</span>
            </div>

            <!-- Signal & Visualizer -->
            <div class="w-full flex flex-wrap items-center justify-between gap-1 px-1 z-10">
                <div class="flex items-center gap-1.5 bg-black/60 px-2 py-0.5 rounded-full border border-amber-800/40">
                    <div id="magicEye" class="magic-eye"></div>
                    <div class="text-[9px] font-mono leading-none">
                        <div class="text-amber-400/80">SINYAL</div>
                        <div id="signalStatus" class="text-stone-400 font-bold">MATI</div>
                    </div>
                </div>

                <canvas id="audioVisualizer" width="130" height="22" class="rounded bg-black/40 border border-amber-900/30"></canvas>

                <div class="bg-black/60 px-2.5 py-0.5 rounded-full border border-amber-800/40 text-right font-mono leading-none">
                    <div class="text-[9px] text-amber-400/80">BAND</div>
                    <div class="text-[10px] text-amber-200 font-bold">FM STEREO</div>
                </div>
            </div>
        </div>

        <!-- TUNING DIAL WINDOW -->
        <div class="wood-inner-bezel">
            <div id="dialWindow" class="dial-window">
                <div class="dial-glass-reflection"></div>
                
                <div class="flex justify-between items-center border-b border-amber-500/20 pb-1 z-10">
                    <div class="flex items-center gap-2">
                        <span id="onAirBadge" class="px-2 py-0.5 text-[10px] font-mono font-bold rounded bg-stone-800 text-stone-500">OFF AIR</span>
                        <span id="stationTitle" class="dial-text font-bold text-xs sm:text-sm truncate max-w-[150px] sm:max-w-xs uppercase">RADIO MATI - TEKAN POWER</span>
                    </div>
                    <div class="dial-text text-xs sm:text-sm font-bold tracking-wider">
                        <span id="freqReadout">105.6</span> <span class="text-[10px]">MHz</span>
                    </div>
                </div>

                <div class="relative w-full my-auto py-2 z-10">
                    <div class="flex justify-between dial-text text-[10px] sm:text-xs font-bold px-1 mb-0.5">
                        <span>88</span><span>92</span><span>96</span><span>100</span><span>104</span><span>108</span>
                    </div>
                    <div id="dialTicks" class="w-full h-4 flex justify-between items-end px-1 border-b border-t border-amber-500/30 py-0.5"></div>
                    <div id="stationMarkers" class="w-full h-1.5 relative mt-0.5"></div>
                    <div id="dialNeedle" class="needle" style="left: 88%;"></div>
                </div>

                <div class="flex justify-between items-center text-[9px] dial-text opacity-80 z-10 font-mono">
                    <span id="stationGenre">GENRE: -</span>
                    <span id="volumeReadout">VOL: 75%</span>
                </div>
            </div>
        </div>

        <!-- PANEL KONTROL -->
        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center bg-black/30 p-3 rounded-xl border border-amber-950/50">
            <div class="md:col-span-3 flex flex-col items-center">
                <div id="volKnob" class="knob-outer">
                    <div id="volKnobInner" class="knob-inner" style="transform: rotate(45deg);">
                        <div class="knob-marker"></div>
                    </div>
                </div>
                <span class="mt-1 text-[10px] font-bold tracking-widest text-amber-200/80 uppercase font-mono">Volume</span>
                <input id="volSlider" type="range" min="0" max="100" value="75" class="vintage-slider mt-1">
            </div>

            <div class="md:col-span-6 flex flex-col items-center">
                <div class="text-[10px] font-mono text-amber-300/80 mb-1.5 tracking-wider uppercase">Tombol Preset Saluran</div>
                <div class="flex flex-wrap justify-center gap-1.5">
                    <button type="button" id="btnPower" class="push-btn power-btn px-3 py-2 text-xs flex items-center gap-1">
                        <i class="fas fa-power-off"></i> <span id="powerText">POWER</span>
                    </button>
                    <button type="button" data-preset="0" class="preset-btn push-btn px-3 py-2 text-xs">1. Rasika</button>
                    <button type="button" data-preset="1" class="preset-btn push-btn px-3 py-2 text-xs">2. RRI 1</button>
                    <button type="button" data-preset="2" class="preset-btn push-btn px-3 py-2 text-xs">3. Idola</button>
                    <button type="button" data-preset="3" class="preset-btn push-btn px-3 py-2 text-xs">4. Solo</button>
                    <button type="button" data-preset="4" class="preset-btn push-btn px-3 py-2 text-xs">5. Gajahmada</button>
                </div>
                <div class="flex items-center gap-2 mt-2.5">
                    <button type="button" id="btnScanPrev" class="px-2.5 py-1 rounded bg-stone-900 border border-amber-800/60 text-amber-200 text-[10px] font-mono">
                        <i class="fas fa-backward"></i> SCAN -
                    </button>
                    <button type="button" id="btnScanNext" class="px-2.5 py-1 rounded bg-stone-900 border border-amber-800/60 text-amber-200 text-[10px] font-mono">
                        SCAN + <i class="fas fa-forward"></i>
                    </button>
                </div>
            </div>

            <div class="md:col-span-3 flex flex-col items-center">
                <div id="tuneKnob" class="knob-outer">
                    <div id="tuneKnobInner" class="knob-inner" style="transform: rotate(0deg);">
                        <div class="knob-marker"></div>
                    </div>
                </div>
                <span class="mt-1 text-[10px] font-bold tracking-widest text-amber-200/80 uppercase font-mono">Tuning FM</span>
                <input id="tuneSlider" type="range" min="88.0" max="108.0" step="0.1" value="105.6" class="vintage-slider mt-1">
            </div>
        </div>

        <div class="brass-trim h-1 w-full rounded-full mt-3"></div>
    </div>

    <!-- DAFTAR STASIUN -->
    <div class="w-full max-w-3xl mt-4 bg-stone-900/80 border border-amber-900/40 rounded-xl p-3 backdrop-blur-sm">
        <div class="flex items-center justify-between border-b border-amber-900/40 pb-2 mb-2">
            <h2 class="text-xs sm:text-sm font-bold text-amber-200 m-0">
                <i class="fas fa-list-ul text-amber-400 mr-1"></i> Daftar Saluran (<span id="stationCountBadge">28</span>)
            </h2>
            <button type="button" id="btnToggleCustom" class="text-[10px] bg-amber-900/50 hover:bg-amber-800 text-amber-200 border border-amber-700/50 px-2.5 py-1 rounded">
                <i class="fas fa-plus"></i> Tambah Kustom
            </button>
        </div>

        <div class="flex flex-wrap gap-1 mb-2.5" id="regionFilterBar">
            <button type="button" data-region="ALL" class="region-tab px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-600 text-stone-950">Semua</button>
            <button type="button" data-region="Semarang" class="region-tab px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300">Semarang</button>
            <button type="button" data-region="Pantura" class="region-tab px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300">Pantura</button>
            <button type="button" data-region="SoloJogja" class="region-tab px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300">Solo/Jogja</button>
            <button type="button" data-region="Campursari" class="region-tab px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300">Campursari</button>
        </div>

        <form id="customStationForm" class="hidden bg-black/50 p-2.5 rounded-lg border border-amber-800/40 mb-3 grid grid-cols-1 sm:grid-cols-4 gap-2 text-xs">
            <input id="customName" type="text" placeholder="Nama Radio" required class="bg-stone-900 border border-amber-900/60 rounded px-2 py-1 text-amber-100">
            <input id="customFreq" type="number" step="0.1" min="88.0" max="108.0" placeholder="Frekuensi" required class="bg-stone-900 border border-amber-900/60 rounded px-2 py-1 text-amber-100">
            <input id="customUrl" type="url" placeholder="URL Stream Audio" required class="bg-stone-900 border border-amber-900/60 rounded px-2 py-1 text-amber-100">
            <button type="submit" class="bg-amber-600 font-bold rounded py-1 text-stone-950">Simpan</button>
        </form>

        <div id="stationListContainer" class="grid grid-cols-2 sm:grid-cols-4 gap-2"></div>
    </div>

    <!-- MODAL INSTALL TENGAH -->
    <div id="installModal">
        <div class="modal-content">
            <img src="radio_192x192.png" class="w-16 h-16 rounded-2xl border-2 border-amber-500 mx-auto mb-3 shadow-lg" alt="Icon">
            <h3 class="text-lg font-bold text-amber-100 mb-1" style="font-family: 'Playfair Display';">Pasang Nostalgia FM</h3>
            <p class="text-xs text-amber-300/80 mb-5">Install sebagai aplikasi di HP agar lebih cepat dan tanpa browser.</p>
            <button type="button" id="btnInstallConfirm" class="w-full bg-amber-500 hover:bg-amber-400 text-stone-950 font-bold py-2.5 rounded-xl text-sm mb-2 shadow-md">INSTALL SEKARANG</button>
            <button type="button" id="btnInstallCancel" class="text-stone-400 hover:text-stone-200 text-xs font-semibold py-1">Nanti Saja</button>
        </div>
    </div>

    <audio id="radioAudio" preload="none"></audio>

    <script>
        const stations = [
            { freq: 105.6, name: "Rasika FM Semarang", genre: "Pop & Campursari", region: "Semarang", url: "https://svara-stream.radioddns.net/rasikafm_stereo", presetIndex: 0 },
            { freq: 89.0, name: "RRI Pro 1 Semarang", genre: "Berita & Informasi", region: "Semarang", url: "https://stream-node0.rri.co.id/streaming/16/9016/rrisemarangpro1.mp3", presetIndex: 1 },
            { freq: 92.6, name: "Radio Idola Semarang", genre: "Talkshow & News", region: "Semarang", url: "https://stream.radioidola.com/listen/idolafm/live", presetIndex: 2 },
            { freq: 99.6, name: "PTPN Radio Solo", genre: "Legendaris Solo", region: "SoloJogja", url: "https://stream.denger.in/", presetIndex: 3 },
            { freq: 102.4, name: "Gajahmada FM", genre: "Pop Hits Indonesia", region: "Semarang", url: "https://server.radioimeldafm.co.id/radio/8040/gajahmadafm", presetIndex: 4 },
            { freq: 88.2, name: "RRI Pro 4 Semarang", genre: "Budaya Jawa & Campursari", region: "Campursari", url: "https://stream-node0.rri.co.id/streaming/16/9016/rrisemarangpro4.mp3", presetIndex: null },
            { freq: 87.6, name: "Unimma FM Magelang", genre: "Hits Kedu Raya", region: "SoloJogja", url: "https://ssg.streamingmurah.com:8048/stream/;", presetIndex: null },
            { freq: 87.8, name: "Radio Gaul Semarang", genre: "Hits Komunitas", region: "Semarang", url: "https://878.radiogaulfmsmg.com/gaulfmsmg.mp3", presetIndex: null },
            { freq: 88.7, name: "I-Radio Jogja", genre: "100% Musik Indonesia", region: "SoloJogja", url: "https://n02.radiojar.com/4ywdgup3bnzuv", presetIndex: null },
            { freq: 88.9, name: "Rasika Pekalongan", genre: "Pemandu Pantura", region: "Pantura", url: "https://svara-stream.radioddns.net/rasikafm_stereo", presetIndex: null },
            { freq: 89.2, name: "Gending Jawa Asli", genre: "Langgam & Karawitan", region: "Campursari", url: "https://a8.siar.us/listen/campursari/stream", presetIndex: null },
            { freq: 90.2, name: "Trax FM Semarang", genre: "Hits Anak Muda", region: "Semarang", url: "https://n0e.radiojar.com/fr9zqhv80k8uv", presetIndex: null },
            { freq: 91.0, name: "Elshinta Semarang", genre: "Berita & Info", region: "Semarang", url: "https://stream-ssl.arenastreaming.com:8000/jakarta", presetIndex: null },
            { freq: 94.0, name: "Sebayu FM Tegal", genre: "Kota Bahari", region: "Pantura", url: "https://radio-streaming.tegalkota.go.id/stream.mp3", presetIndex: null },
            { freq: 95.3, name: "RRI Pro 2 Semarang", genre: "Suara Kreatif Muda", region: "Semarang", url: "https://stream-node0.rri.co.id/streaming/16/9016/rrisemarangpro2.mp3", presetIndex: null },
            { freq: 95.8, name: "Prambors Jogja", genre: "Top 40", region: "SoloJogja", url: "https://22243.live.streamtheworld.com/PRAMBORS_FM.mp3", presetIndex: null },
            { freq: 96.9, name: "Swara Semarang FM", genre: "Pop & Info Kota", region: "Semarang", url: "https://server.radioimeldafm.co.id/radio/8010/swarasemarang", presetIndex: null },
            { freq: 97.5, name: "RRI Pro 1 Solo", genre: "Siaran Budaya Solo", region: "SoloJogja", url: "https://stream-node0.rri.co.id/streaming/17/9017/rrisurakartapro1.mp3", presetIndex: null },
            { freq: 98.2, name: "Mettaswara Koplo", genre: "Dangdut Koplo", region: "Campursari", url: "https://mettaswara.com:8700//koplo", presetIndex: null },
            { freq: 99.1, name: "Delta FM", genre: "Lagu Enak Nostalgia", region: "Semarang", url: "https://s1.cloudmu.id/listen/delta_fm/radio.mp3", presetIndex: null },
            { freq: 100.2, name: "Mettaswara Campursari", genre: "Campursari Asli", region: "Campursari", url: "https://mettaswara.com:8700/cps", presetIndex: null },
            { freq: 101.0, name: "Paspati FM Pati", genre: "Muria Raya", region: "Pantura", url: "https://ssg.streamingmurah.com:8886/AAC/;", presetIndex: null },
            { freq: 102.8, name: "JFM Semarang", genre: "Gaya Hidup", region: "Semarang", url: "https://c2.siar.us/radio/8180/radio.mp3", presetIndex: null },
            { freq: 103.2, name: "Kis FM Semarang", genre: "Pop Kontemporer", region: "Semarang", url: "https://i.klikhost.com/8070/stream", presetIndex: null },
            { freq: 104.4, name: "Imelda FM Semarang", genre: "Tembang Kenangan", region: "Semarang", url: "https://server.radioimeldafm.co.id/radio/8030/imeldafm", presetIndex: null },
            { freq: 106.4, name: "Sahara FM Kendal", genre: "Info Pantura Barat", region: "Pantura", url: "https://pu.klikhost.com/proxy/pungki/live", presetIndex: null }
        ];

        const state = {
            isPoweredOn: false,
            frequency: 105.6,
            volume: 0.75,
            currentStation: null,
            selectedRegion: 'ALL',
            skin: 'jati'
        };

        const audioEl = document.getElementById('radioAudio');
        const dialWindow = document.getElementById('dialWindow');
        const dialNeedle = document.getElementById('dialNeedle');
        const freqReadout = document.getElementById('freqReadout');
        const stationTitle = document.getElementById('stationTitle');
        const stationGenre = document.getElementById('stationGenre');
        const volumeReadout = document.getElementById('volumeReadout');
        const onAirBadge = document.getElementById('onAirBadge');
        const magicEye = document.getElementById('magicEye');
        const signalStatus = document.getElementById('signalStatus');
        const speakerArea = document.getElementById('speakerArea');
        const btnPower = document.getElementById('btnPower');
        const powerText = document.getElementById('powerText');
        const volSlider = document.getElementById('volSlider');
        const tuneSlider = document.getElementById('tuneSlider');
        const stationListContainer = document.getElementById('stationListContainer');
        const installModal = document.getElementById('installModal');

        let audioCtx = null;
        let staticGainNode = null;
        let staticSource = null;

        function initWebAudio() {
            if (audioCtx) return;
            try {
                audioCtx = new (window.AudioContext || window.webkitAudioContext)();
                const bufferSize = audioCtx.sampleRate * 2;
                const noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
                const output = noiseBuffer.getChannelData(0);
                for (let i = 0; i < bufferSize; i++) output[i] = Math.random() * 2 - 1;

                staticSource = audioCtx.createBufferSource();
                staticSource.buffer = noiseBuffer;
                staticSource.loop = true;

                const filter = audioCtx.createBiquadFilter();
                filter.type = 'bandpass'; filter.frequency.value = 1200; filter.Q.value = 0.7;

                staticGainNode = audioCtx.createGain();
                staticGainNode.gain.value = 0;

                staticSource.connect(filter);
                filter.connect(staticGainNode);
                staticGainNode.connect(audioCtx.destination);
                staticSource.start(0);
            } catch(e) {}
        }

        function updateStaticNoise(hasSignal) {
            if (!staticGainNode || !state.isPoweredOn) return;
            const target = hasSignal ? 0.002 : (0.03 * state.volume);
            staticGainNode.gain.setTargetAtTime(target, audioCtx.currentTime, 0.1);
        }

        function buildDialScale() {
            const ticksContainer = document.getElementById('dialTicks');
            ticksContainer.innerHTML = '';
            for (let i = 0; i < 41; i++) {
                const tick = document.createElement('div');
                const isMajor = i % 4 === 0;
                tick.className = `w-0.5 ${isMajor ? 'h-3.5 bg-amber-300' : 'h-2 bg-amber-600/40'}`;
                ticksContainer.appendChild(tick);
            }
            renderStationMarkers();
        }

        function renderStationMarkers() {
            const container = document.getElementById('stationMarkers');
            container.innerHTML = '';
            stations.forEach(st => {
                const p = ((st.freq - 88.0) / 20.0) * 96 + 2;
                const dot = document.createElement('div');
                dot.className = 'w-1 h-1 rounded-full bg-amber-400/80 absolute -ml-[2px] top-0';
                dot.style.left = `${p}%`;
                container.appendChild(dot);
            });
        }

        function renderStationCards() {
            stationListContainer.innerHTML = '';
            document.getElementById('stationCountBadge').textContent = stations.length;

            const filtered = stations
                .filter(st => state.selectedRegion === 'ALL' || st.region === state.selectedRegion)
                .sort((a, b) => a.freq - b.freq);

            filtered.forEach(st => {
                const isCurrent = state.isPoweredOn && state.currentStation && state.currentStation.freq === st.freq;
                const card = document.createElement('button');
                card.type = 'button';
                card.className = `text-left p-2 rounded-lg border text-xs transition ${
                    isCurrent 
                        ? 'bg-amber-900/60 border-amber-400 text-amber-100 font-bold' 
                        : 'bg-black/40 border-amber-900/30 text-stone-300'
                }`;
                card.innerHTML = `
                    <div class="flex justify-between items-center font-mono text-[10px] text-amber-400">
                        <span>${st.freq.toFixed(1)} FM</span>
                        ${isCurrent ? '<span class="w-1.5 h-1.5 bg-green-400 rounded-full animate-ping"></span>' : ''}
                    </div>
                    <div class="truncate font-semibold mt-0.5">${st.name}</div>
                `;
                card.onclick = function() {
                    if (!state.isPoweredOn) togglePower(true);
                    setFrequency(st.freq);
                };
                stationListContainer.appendChild(card);
            });
        }

        function togglePower(forceState) {
            initWebAudio();
            if (audioCtx && audioCtx.state === 'suspended') audioCtx.resume();

            state.isPoweredOn = forceState !== undefined ? forceState : !state.isPoweredOn;

            if (state.isPoweredOn) {
                btnPower.classList.add('active');
                powerText.textContent = "ON";
                dialWindow.classList.add('powered-on');
                magicEye.classList.add('powered-on');
                setFrequency(state.frequency, true);
            } else {
                btnPower.classList.remove('active');
                powerText.textContent = "POWER";
                dialWindow.classList.remove('powered-on');
                magicEye.classList.remove('powered-on', 'stereo-lock');
                
                audioEl.pause();
                audioEl.src = '';
                state.currentStation = null;
                updateStaticNoise(true);

                onAirBadge.textContent = 'OFF AIR';
                onAirBadge.className = 'px-2 py-0.5 text-[10px] font-mono font-bold rounded bg-stone-800 text-stone-500';
                stationTitle.textContent = 'RADIO MATI - TEKAN POWER';
                stationGenre.textContent = 'GENRE: -';
                signalStatus.textContent = 'MATI';
                signalStatus.className = 'text-stone-400 font-bold';
                renderStationCards();
            }
        }

        function setFrequency(newFreq, forceReload = false) {
            state.frequency = Math.round(Math.max(88.0, Math.min(108.0, newFreq)) * 10) / 10;

            freqReadout.textContent = state.frequency.toFixed(1);
            tuneSlider.value = state.frequency;

            const percent = ((state.frequency - 88.0) / 20.0) * 96 + 2;
            dialNeedle.style.left = `${percent}%`;

            const angle = ((state.frequency - 88.0) / 20.0) * 270 - 135;
            document.getElementById('tuneKnobInner').style.transform = `rotate(${angle}deg)`;

            if (!state.isPoweredOn) return;

            const matchedStation = stations.find(s => Math.abs(s.freq - state.frequency) <= 0.12);

            document.querySelectorAll('.preset-btn').forEach(btn => {
                const idx = parseInt(btn.getAttribute('data-preset'));
                if (matchedStation && matchedStation.presetIndex === idx) {
                    btn.classList.add('active');
                } else {
                    btn.classList.remove('active');
                }
            });

            if (matchedStation) {
                magicEye.classList.add('stereo-lock');
                signalStatus.textContent = 'KUAT';
                signalStatus.className = 'text-green-400 font-bold';
                onAirBadge.textContent = 'ON AIR';
                onAirBadge.className = 'px-2 py-0.5 text-[10px] font-mono font-bold rounded bg-amber-500 text-stone-950 shadow';
                
                stationTitle.textContent = matchedStation.name;
                stationGenre.textContent = `GENRE: ${matchedStation.genre.toUpperCase()}`;
                updateStaticNoise(true);

                if (forceReload || !state.currentStation || state.currentStation.freq !== matchedStation.freq) {
                    state.currentStation = matchedStation;
                    playStationStream(matchedStation);
                }
            } else {
                magicEye.classList.remove('stereo-lock');
                signalStatus.textContent = 'DESIS';
                signalStatus.className = 'text-amber-500 font-bold';
                onAirBadge.textContent = 'TUNING';
                onAirBadge.className = 'px-2 py-0.5 text-[10px] font-mono font-bold rounded bg-amber-950 text-amber-400';
                
                stationTitle.textContent = 'MENCARI GELOMBANG...';
                stationGenre.textContent = 'GENRE: DESIS FREKUENSI';

                if (state.currentStation) {
                    audioEl.pause();
                    state.currentStation = null;
                }
                updateStaticNoise(false);
            }

            renderStationCards();
        }

        async function playStationStream(station) {
            audioEl.volume = state.volume;
            try {
                audioEl.src = station.url;
                audioEl.load();
                await audioEl.play();
            } catch (err) {
                stationTitle.textContent = `${station.name} (GANGGUAN STREAM)`;
            }
        }

        function setVolume(val) {
            const clamped = Math.max(0, Math.min(100, parseInt(val)));
            state.volume = clamped / 100;
            audioEl.volume = state.volume;
            volSlider.value = clamped;
            volumeReadout.textContent = `VOL: ${clamped}%`;

            const angle = (clamped / 100) * 270 - 135;
            document.getElementById('volKnobInner').style.transform = `rotate(${angle}deg)`;

            if (state.isPoweredOn) updateStaticNoise(!!state.currentStation);
        }

        function setupKnob(knobEl, onDeltaChange) {
            let dragging = false;
            let startY = 0;

            const start = (y) => { dragging = true; startY = y; };
            const move = (y) => {
                if (!dragging) return;
                const dy = startY - y;
                if (Math.abs(dy) > 2) {
                    onDeltaChange(dy);
                    startY = y;
                }
            };
            const end = () => { dragging = false; };

            knobEl.addEventListener('mousedown', (e) => start(e.clientY));
            window.addEventListener('mousemove', (e) => move(e.clientY));
            window.addEventListener('mouseup', end);

            knobEl.addEventListener('touchstart', (e) => start(e.touches[0].clientY), { passive: true });
            window.addEventListener('touchmove', (e) => { if (dragging) move(e.touches[0].clientY); }, { passive: true });
            window.addEventListener('touchend', end);
        }

        function startVisualizer() {
            const canvas = document.getElementById('audioVisualizer');
            const ctx = canvas.getContext('2d');
            let phase = 0;

            function draw() {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                if (!state.isPoweredOn) {
                    ctx.strokeStyle = '#3b2d1d';
                    ctx.beginPath(); ctx.moveTo(0, 11); ctx.lineTo(130, 11); ctx.stroke();
                } else if (state.currentStation && !audioEl.paused) {
                    ctx.strokeStyle = '#50ff50';
                    ctx.lineWidth = 1.5;
                    ctx.beginPath();
                    for (let x = 0; x < 130; x++) {
                        const y = 11 + (Math.sin(x * 0.08 + phase) * Math.cos(x * 0.03 - phase)) * (8 * state.volume);
                        x === 0 ? ctx.moveTo(x, y) : ctx.lineTo(x, y);
                    }
                    ctx.stroke();
                    phase += 0.15;
                } else {
                    ctx.strokeStyle = '#ffb84d';
                    ctx.lineWidth = 1;
                    ctx.beginPath();
                    for (let x = 0; x < 130; x += 3) {
                        const noise = (Math.random() - 0.5) * 10 * state.volume;
                        x === 0 ? ctx.moveTo(x, 11 + noise) : ctx.lineTo(x, 11 + noise);
                    }
                    ctx.stroke();
                }
                requestAnimationFrame(draw);
            }
            draw();
        }

        // Setup Event Handlers
        btnPower.onclick = function() { togglePower(); };
        volSlider.oninput = function() { setVolume(this.value); };
        tuneSlider.oninput = function() { setFrequency(parseFloat(this.value)); };

        dialWindow.onclick = function(e) {
            const rect = dialWindow.getBoundingClientRect();
            const clickX = e.clientX - rect.left;
            const ratio = Math.max(0, Math.min(1, clickX / rect.width));
            setFrequency(88.0 + ratio * 20.0);
        };

        document.querySelectorAll('.preset-btn').forEach(btn => {
            btn.onclick = function() {
                const idx = parseInt(this.getAttribute('data-preset'));
                const target = stations.find(s => s.presetIndex === idx);
                if (target) {
                    if (!state.isPoweredOn) togglePower(true);
                    setFrequency(target.freq);
                }
            };
        });

        document.getElementById('btnScanNext').onclick = function() {
            if (!state.isPoweredOn) togglePower(true);
            const sorted = [...stations].sort((a, b) => a.freq - b.freq);
            const next = sorted.find(s => s.freq > state.frequency + 0.15) || sorted[0];
            setFrequency(next.freq);
        };

        document.getElementById('btnScanPrev').onclick = function() {
            if (!state.isPoweredOn) togglePower(true);
            const sorted = [...stations].sort((a, b) => b.freq - a.freq);
            const prev = sorted.find(s => s.freq < state.frequency - 0.15) || sorted[0];
            setFrequency(prev.freq);
        };

        setupKnob(document.getElementById('volKnob'), delta => {
            setVolume(Math.round(state.volume * 100) + (delta > 0 ? 3 : -3));
        });

        setupKnob(document.getElementById('tuneKnob'), delta => {
            setFrequency(state.frequency + (delta > 0 ? 0.1 : -0.1));
        });

        document.querySelectorAll('.skin-btn').forEach(btn => {
            btn.onclick = function() {
                const skin = this.getAttribute('data-skin-target');
                state.skin = skin;
                document.body.setAttribute('data-skin', skin);
            };
        });

        document.querySelectorAll('.region-tab').forEach(tab => {
            tab.onclick = function() {
                state.selectedRegion = this.getAttribute('data-region');
                document.querySelectorAll('.region-tab').forEach(t => {
                    if (t.getAttribute('data-region') === state.selectedRegion) {
                        t.className = 'region-tab px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-600 text-stone-950';
                    } else {
                        t.className = 'region-tab px-2.5 py-0.5 rounded-full text-[10px] font-medium bg-stone-800 text-stone-300';
                    }
                });
                renderStationCards();
            };
        });

        document.getElementById('btnToggleCustom').onclick = function() {
            document.getElementById('customStationForm').classList.toggle('hidden');
        };

        document.getElementById('customStationForm').onsubmit = function(e) {
            e.preventDefault();
            const name = document.getElementById('customName').value.trim();
            const freq = parseFloat(document.getElementById('customFreq').value);
            const url = document.getElementById('customUrl').value.trim();

            if (name && !isNaN(freq) && url) {
                stations.push({ freq: Math.round(freq * 10) / 10, name, genre: "Saluran Kustom", region: "ALL", url, presetIndex: null });
                renderStationMarkers();
                renderStationCards();
                document.getElementById('customStationForm').reset();
                document.getElementById('customStationForm').classList.add('hidden');
                if (!state.isPoweredOn) togglePower(true);
                setFrequency(freq, true);
            }
        };

        // PWA Install Prompt Logic (Hanya tampil jika belum di-install sebagai PWA)
        let deferredPrompt;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            const isPWA = window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone;
            if (!isPWA) {
                setTimeout(() => { installModal.style.display = 'flex'; }, 2500);
            }
        });

        document.getElementById('btnInstallConfirm').onclick = function() {
            if (deferredPrompt) {
                deferredPrompt.prompt();
                deferredPrompt.userChoice.then((choiceResult) => {
                    if (choiceResult.outcome === 'accepted') {
                        installModal.style.display = 'none';
                    }
                    deferredPrompt = null;
                });
            }
        };

        document.getElementById('btnInstallCancel').onclick = function() {
            installModal.style.display = 'none';
        };

        // Jika sudah dibuka sebagai aplikasi mandiri (PWA standalone)
        if (window.matchMedia('(display-mode: standalone)').matches || window.navigator.standalone) {
            installModal.style.display = 'none';
        }

        window.onload = function() {
            buildDialScale();
            setVolume(75);
            setFrequency(105.6);
            renderStationCards();
            startVisualizer();
            if ('serviceWorker' in navigator) {
                navigator.serviceWorker.register('sw.js?v=' + Date.now()).catch(() => {});
            }
        };
    </script>
</body>
</html>