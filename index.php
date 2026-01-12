<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Amazing Delivery | Fast • Reliable • Affordable</title>
    <link rel="icon" href="https://ik.imagekit.io/iulfb3bjm/fev-del.png" type="image/x-icon">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lenis@1.1.18/dist/lenis.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --brand-yellow: #005DA4;
            --brand-dark: #020617;
            --speed-transition: cubic-bezier(0.23, 1, 0.32, 1);
        }

        html {
            scroll-behavior: initial;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--brand-dark);
            color: #fff;
            margin: 0;
            overflow-x: hidden;
        }

        /* --- MOBILE MENU ANIMATION --- */
        /* --- NAVIGATION & SCROLL SPY --- */
        .nav-link.active {
            color: var(--brand-yellow);
        }
        .nav-link.active::after {
            content: '';
            display: block;
            width: 100%;
            height: 2px;
            background: var(--brand-yellow);
            margin-top: 4px;
            border-radius: 10px;
        }

        /* --- MOBILE MENU ANIMATION --- */
        #mobileMenu {
            transform: translateX(-100%);
            transition: transform 0.6s cubic-bezier(0.85, 0, 0.15, 1);
        }
        #mobileMenu.open { transform: translateX(0); }
        .menu-item-anim {
            opacity: 0;
            transform: translateX(-20px);
            transition: all 0.4s ease;
        }
        #mobileMenu.open .menu-item-anim {
            opacity: 1;
            transform: translateX(0);
        }

        /* --- HYPER-SLIDER SYSTEM --- */
        .hero-slider {
            position: relative;
            width: 100%;
            height: 100vh;
            overflow: hidden;
            perspective: 2000px;
        }

        .slide {
            position: absolute;
            inset: 0;
            opacity: 0;
            transform: scale(1.15) translateZ(-200px);
            transition: all 1.4s var(--speed-transition);
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .slide.active {
            opacity: 1;
            transform: scale(1) translateZ(0);
            pointer-events: auto;
        }

        /* Slider BG Images */
        .slide-bg-img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.15;
            filter: grayscale(100%) contrast(120%);
            z-index: 1;
        }

        .slide::after {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(circle at center, transparent 20%, rgba(2, 6, 23, 0.9) 100%);
            z-index: 2;
        }

        .slide-bg-text {
            position: relative;
            z-index: 3;
            font-size: 25vw;
            font-weight: 900;
            text-transform: uppercase;
            color: transparent;
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.08);
            white-space: nowrap;
            user-select: none;
            line-height: 0.7;
            letter-spacing: -0.08em;
            transition: transform 2s var(--speed-transition), filter 0.8s ease;
        }

        .active .slide-bg-text {
            transform: scale(1.05);
            -webkit-text-stroke: 1px rgba(0, 93, 164, 0.15);
        }

        .is-transitioning .slide-bg-text {
            filter: blur(10px);
            text-shadow: 10px 0 0 rgba(255,0,0,0.2), -10px 0 0 rgba(0,255,255,0.2);
        }

        .slide-bg-text {
            font-size: 25vw;
            font-weight: 900;
            text-transform: uppercase;
            color: transparent;
            -webkit-text-stroke: 1px rgba(255, 255, 255, 0.08);
            white-space: nowrap;
            user-select: none;
            line-height: 0.7;
            letter-spacing: -0.08em;
            transition: transform 2s var(--speed-transition), filter 0.8s ease;
        }

        .active .slide-bg-text {
            transform: scale(1.05);
            -webkit-text-stroke: 1px rgba(0, 93, 164, 0.15);
        }

        .is-transitioning .slide-bg-text {
            filter: blur(10px);
            text-shadow: 10px 0 0 rgba(255,0,0,0.2), -10px 0 0 rgba(0,255,255,0.2);
        }

        /* --- ADVANCED RIDER STAGE --- */
        .rider-stage {
            position: absolute;
            inset: 0;
            z-index: 50;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .rider-wrapper {
            width: 480px;
            height: 480px;
            transition: transform 0.6s cubic-bezier(0.165, 0.84, 0.44, 1);
            filter: drop-shadow(0 40px 60px rgba(0,0,0,0.9));
            position: relative;
            will-change: transform;
        }

        @media (max-width: 768px) {
            .rider-wrapper { width: 280px; height: 280px; }
        }

        .delivery-img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            animation: ridePhysics 0.6s infinite alternate ease-in-out;
        }

        .rider-transitioning {
            transform: scale(0.85) translateX(180px) rotate(12deg) !important;
            filter: blur(1px) drop-shadow(0 0 40px rgba(0, 93, 164, 0.4));
        }

        @keyframes ridePhysics { 
            0% { transform: translateY(0) rotate(-0.5deg); }
            100% { transform: translateY(-15px) rotate(2.5deg); }
        }

        #speedTrails {
            position: absolute;
            inset: 0;
            z-index: 45;
            pointer-events: none;
            opacity: 0;
            transition: opacity 0.5s;
        }

        .is-transitioning #speedTrails {
            opacity: 1;
        }

        /* --- TURBO ROAD --- */
        .road-perspective {
            position: absolute;
            bottom: 0;
            width: 100%;
            height: 35vh;
            background: linear-gradient(to top, rgba(0,0,0,0.9), transparent);
            z-index: 5;
            overflow: hidden;
            mask-image: linear-gradient(to top, black 30%, transparent 100%);
        }

        .road-line {
            position: absolute;
            top: 45%;
            width: 200%;
            height: 12px;
            background: repeating-linear-gradient(90deg, 
                var(--brand-yellow) 0, 
                var(--brand-yellow) 120px, 
                transparent 120px, 
                transparent 240px
            );
            animation: turboRoad 0.4s linear infinite;
        }

        .is-transitioning .road-line {
            animation-duration: 0.1s;
        }

        @keyframes turboRoad { 
            from { transform: translateX(0); } 
            to { transform: translateX(-240px); } 
        }

        /* --- RESPONSIVE DASH CONTROLS --- */
        .dash-controls {
            position: absolute;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            gap: 12px;
            z-index: 100;
            background: rgba(0,0,0,0.6);
            padding: 8px;
            border-radius: 100px;
            border: 1px solid rgba(255,255,255,0.1);
            backdrop-filter: blur(20px);
            width: calc(100% - 40px);
            max-width: 600px;
            justify-content: space-between;
        }

        .nav-step {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            opacity: 0.3;
            transition: all 0.4s var(--speed-transition);
            padding: 4px 12px;
        }

        .nav-step.active { opacity: 1; }

        .step-num {
            font-size: 10px;
            font-weight: 900;
            background: rgba(255,255,255,0.1);
            width: 28px;
            height: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 8px;
        }

        .active .step-num {
            background: var(--brand-yellow);
            color: #000;
            box-shadow: 0 0 20px rgba(0, 93, 164,0.4);
        }

        .step-label {
            font-size: 10px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            display: none; /* Hidden on small mobile */
        }

        @media (min-width: 480px) {
            .step-label { display: block; }
            .dash-controls { padding: 10px 10px 10px 24px; }
        }

        .power-btn {
            background: var(--brand-yellow);
            color: #000;
            padding: 10px 20px;
            border-radius: 100px;
            font-size: 10px;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            transition: transform 0.3s;
            white-space: nowrap;
        }
        .power-btn:hover { transform: scale(1.05); }

        .speed-hud {
            position: absolute;
            bottom: 40px;
            right: 40px;
            z-index: 100;
            text-align: right;
        }

        .speed-val {
            font-size: 5rem;
            font-weight: 900;
            font-style: italic;
            line-height: 0.7;
            color: var(--brand-yellow);
            display: block;
            text-shadow: 0 0 30px rgba(0, 93, 164,0.3);
        }

        .speed-bar {
            height: 4px;
            background: rgba(255,255,255,0.1);
            width: 150px;
            margin-top: 10px;
            border-radius: 10px;
            overflow: hidden;
        }

        .speed-bar-fill {
            height: 100%;
            background: var(--brand-yellow);
            width: 60%;
            transition: width 0.3s;
        }

        /* Generic Section Styling */
        .section-tag {
            display: inline-block;
            background: rgb(255, 255, 255);
            color: rgb(0, 93, 164);
            padding: 0.5rem 1rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
        }

        /* Smooth reveal for cards */
        .contact-card {
            transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        .contact-card:hover {
            transform: translateY(-5px);
        }

        .price-card {
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.05);
            transition: all 0.3s ease;
        }
        .price-card:hover {
            border-color: var(--brand-yellow);
            background: rgba(0, 93, 164,0.05);
        }

        .step-card::before {
            content: '';
            position: absolute;
            left: -20px;
            top: 50%;
            width: 1px;
            height: 40px;
            background: var(--brand-yellow);
            opacity: 0.3;
        }

        .mobile-logoo{
            display: none;
        }

        .object-contain{
            width: 250px; 
            filter: brightness(0) invert(1);
        }

        @media (max-width: 550px) {
            .object-contain{
                width: 150px;
            }
        }

        @media (max-width: 470px) {

            .object-contain{
                width: 80px;
            }

            .mobile-logoo{
                display: block;

            }

            .comp-logoo{
                display: none;
            }

            .amz-logo-cont{
                justify-content: center;
                align-items: center;
            }

            .pr-6 {
                /* padding-right: 0 !important; */
                padding: 10px !important;
            }
        }
    </style>
</head>
<body id="sliderRoot">

    <!-- Header / Navbar -->
    <nav class="fixed top-0 w-full z-[200] p-6 lg:p-10 flex justify-between items-center">
        <!-- Logo -->
        <div class="flex items-center gap-4 bg-black/40 backdrop-blur-md p-2 pr-6 rounded-2xl border border-white/10 shadow-2xl amz-logo-cont">
            <img src="https://ik.imagekit.io/utdnb6vxg/amaizing.png" 
                 alt="Amazing Delivery" 
                 class="object-contain rounded-xl comp-logoo">

            <!-- mobile -->
            <img src="https://ik.imagekit.io/utdnb6vxg/fevvv.webp" 
                 alt="Amazing Delivery" 
                 class="object-contain rounded-xl mobile-logoo">
        </div>
        
        <!-- Desktop Nav with Scroll Spy -->
        <div class="hidden lg:flex items-center gap-8 bg-black/40 backdrop-blur-2xl p-2 px-8 rounded-full border border-white/10">
            <a href="#sliderRoot" class="nav-link text-[10px] font-black uppercase tracking-widest hover:text-blue-700 transition-colors">Home</a>
            <a href="#about" class="nav-link text-[10px] font-black uppercase tracking-widest hover:text-blue-700 transition-colors">About</a>
            <a href="#services" class="nav-link text-[10px] font-black uppercase tracking-widest hover:text-blue-700 transition-colors">Services</a>
            <a href="#pricing" class="nav-link text-[10px] font-black uppercase tracking-widest hover:text-blue-700 transition-colors">Pricing</a>
            <a href="#contact" class="nav-link text-[10px] font-black uppercase tracking-widest hover:text-blue-700 transition-colors">Contact</a>
            <a href="javascript:void(0)" onclick="toggleModal()" class="bg-blue-700 text-black px-6 py-2.5 rounded-full text-[10px] font-black uppercase tracking-tighter hover:scale-105 transition-transform">Book Now</a>
        </div>

        <!-- Mobile Menu Toggle -->
        <button onclick="toggleMenu()" class="lg:hidden w-12 h-12 bg-blue-700 rounded-2xl flex items-center justify-center text-black shadow-xl">
            <i class="fa-solid fa-bars-staggered text-xl text-white"></i>
        </button>
    </nav>

    <div id="bookingModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center px-4">
        <div class="absolute inset-0 bg-black/95 backdrop-blur-xl transition-opacity duration-500" onclick="toggleModal()"></div>
        
        <div class="relative bg-[#050505] border border-blue-700/30 w-full max-w-lg rounded-[3rem] overflow-hidden shadow-[0_0_50px_-12px_rgba(29,78,216,0.5)] transform transition-all duration-500 scale-95 opacity-0" id="modalContent">
            
            <div class="absolute -top-24 -left-24 w-48 h-48 bg-blue-700/20 blur-[80px] rounded-full"></div>

            <div class="p-10 pb-6 relative">
                <h3 class="text-4xl font-black italic tracking-tighter text-white leading-none">
                    LET'S <span class="text-blue-700">MOVE</span> IT.
                </h3>
                <p class="text-[10px] uppercase font-black text-blue-500/50 tracking-[0.3em] mt-2">Swift Logistics Portal</p>
                
                <button onclick="toggleModal()" class="absolute top-8 right-8 w-12 h-12 rounded-2xl bg-white/5 flex items-center justify-center hover:bg-red-500 hover:rotate-90 transition-all duration-300">
                    <i class="fa-solid fa-xmark text-white"></i>
                </button>
            </div>

            <form id="bookingForm" class="p-10 pt-0 space-y-8">
                
                <div class="space-y-4">
                    <label class="text-[10px] font-black uppercase tracking-widest text-white/30 ml-2">Choose your vibe</label>
                    <div class="relative">
                        <select id="serviceTier" 
                            class="w-full bg-[#0a0a0a] border-2 border-white/5 rounded-2xl p-5 text-white font-bold outline-none focus:border-blue-700 transition-all appearance-none cursor-pointer hover:bg-blue-700/5"
                            onchange="updateFormFields()">
                            <option class="bg-[#0a0a0a]" value="" disabled selected>Select Service...</option>
                            <option class="bg-[#0a0a0a]" value="Mombasa Circuit">Mombasa Circuit (100-150/-)</option>
                            <option class="bg-[#0a0a0a]" value="Nairobi Express">Nairobi Express (400-700/-)</option>
                            <option class="bg-[#0a0a0a]" value="Rent a Shelf">Rent a Shelf (1,500/- PM)</option>
                            <option class="bg-[#0a0a0a]" value="Custom Route">📍 Custom / Long Distance</option>
                        </select>
                        <div class="absolute right-5 top-1/2 -translate-y-1/2 pointer-events-none text-blue-700">
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                    </div>
                </div>

                <div id="dynamicFields" class="space-y-5">
                    <div class="relative group">
                        <input type="text" id="pickup" placeholder=" " class="peer w-full bg-transparent border-b-2 border-white/10 p-4 text-white outline-none focus:border-blue-700 transition-all">
                        <label class="absolute left-4 top-4 text-white/20 uppercase text-[10px] font-black tracking-widest transition-all peer-focus:-top-2 peer-focus:text-blue-700 peer-focus:text-[9px] peer-[:not(:placeholder-shown)]:-top-2">Pickup Point</label>
                    </div>

                    <div class="relative group">
                        <input type="text" id="dropoff" placeholder=" " class="peer w-full bg-transparent border-b-2 border-white/10 p-4 text-white outline-none focus:border-blue-700 transition-all">
                        <label class="absolute left-4 top-4 text-white/20 uppercase text-[10px] font-black tracking-widest transition-all peer-focus:-top-2 peer-focus:text-blue-700 peer-focus:text-[9px] peer-[:not(:placeholder-shown)]:-top-2">Destination</label>
                    </div>
                </div>

                <button type="button" onclick="sendToWhatsApp()" 
                    class="group relative w-full bg-blue-700 overflow-hidden py-6 rounded-2xl font-black uppercase text-xs tracking-[0.3em] transition-all hover:shadow-[0_0_30px_rgba(29,78,216,0.5)] active:scale-95">
                    <span class="relative z-10 flex items-center justify-center gap-3">
                        Send to WhatsApp 
                        <i class="fa-brands fa-whatsapp text-xl group-hover:rotate-12 transition-transform"></i>
                    </span>
                    <div class="absolute inset-0 bg-white opacity-0 group-hover:opacity-10 transition-opacity"></div>
                </button>
                
                <p class="text-center text-[9px] font-bold text-white/10 uppercase tracking-widest">
                    Fast Response • Verified Riders • Secure
                </p>
            </form>
        </div>
    </div>

    <script>
        function toggleModal() {
            const modal = document.getElementById('bookingModal');
            const content = document.getElementById('modalContent');
            
            if (modal.classList.contains('hidden')) {
                modal.classList.remove('hidden');
                setTimeout(() => {
                    content.classList.remove('scale-95', 'opacity-0');
                    content.classList.add('scale-100', 'opacity-100');
                }, 10);
            } else {
                content.classList.remove('scale-100', 'opacity-100');
                content.classList.add('scale-95', 'opacity-0');
                setTimeout(() => {
                    modal.classList.add('hidden');
                }, 500);
            }
        }

        function updateFormFields() {
            const tier = document.getElementById('serviceTier').value;
            const container = document.getElementById('dynamicFields');
            
            // Playful transition effect
            container.style.opacity = '0';
            
            setTimeout(() => {
                if (tier === "Rent a Shelf") {
                    container.innerHTML = `
                        <div class="relative group">
                            <input type="text" id="pickup" placeholder=" " class="peer w-full bg-transparent border-b-2 border-white/10 p-4 text-white outline-none focus:border-blue-700 transition-all">
                            <label class="absolute left-4 top-4 text-white/20 uppercase text-[10px] font-black tracking-widest transition-all peer-focus:-top-2 peer-focus:text-blue-700 peer-focus:text-[9px] peer-[:not(:placeholder-shown)]:-top-2">Business Name</label>
                        </div>
                        <div class="relative group">
                            <input type="text" id="dropoff" placeholder=" " class="peer w-full bg-transparent border-b-2 border-white/10 p-4 text-white outline-none focus:border-blue-700 transition-all">
                            <label class="absolute left-4 top-4 text-white/20 uppercase text-[10px] font-black tracking-widest transition-all peer-focus:-top-2 peer-focus:text-blue-700 peer-focus:text-[9px] peer-[:not(:placeholder-shown)]:-top-2">Type of Goods</label>
                        </div>
                    `;
                } else {
                    // This handles Mombasa, Nairobi, and Custom
                    const pickupLabel = tier === "Custom Route" ? "Your Current Location" : "Pickup Point";
                    const dropoffLabel = tier === "Custom Route" ? "Final Destination" : "Drop-off Point";
                    
                    container.innerHTML = `
                        <div class="relative group">
                            <input type="text" id="pickup" placeholder=" " class="peer w-full bg-transparent border-b-2 border-white/10 p-4 text-white outline-none focus:border-blue-700 transition-all">
                            <label class="absolute left-4 top-4 text-white/20 uppercase text-[10px] font-black tracking-widest transition-all peer-focus:-top-2 peer-focus:text-blue-700 peer-focus:text-[9px] peer-[:not(:placeholder-shown)]:-top-2">${pickupLabel}</label>
                        </div>
                        <div class="relative group">
                            <input type="text" id="dropoff" placeholder=" " class="peer w-full bg-transparent border-b-2 border-white/10 p-4 text-white outline-none focus:border-blue-700 transition-all">
                            <label class="absolute left-4 top-4 text-white/20 uppercase text-[10px] font-black tracking-widest transition-all peer-focus:-top-2 peer-focus:text-blue-700 peer-focus:text-[9px] peer-[:not(:placeholder-shown)]:-top-2">${dropoffLabel}</label>
                        </div>
                        <div class="relative group">
                            <textarea id="instructions" placeholder=" " class="peer w-full bg-transparent border-b-2 border-white/10 p-4 text-white outline-none focus:border-blue-700 transition-all rows="1"></textarea>
                            <label class="absolute left-4 top-4 text-white/20 uppercase text-[10px] font-black tracking-widest transition-all peer-focus:-top-2 peer-focus:text-blue-700 peer-focus:text-[9px] peer-[:not(:placeholder-shown)]:-top-2">Urgency / Extra Details</label>
                        </div>
                    `;
                }
                container.style.opacity = '1';
            }, 200);
        }

        function sendToWhatsApp() {
            const tier = document.getElementById('serviceTier').value;
            const from = document.getElementById('pickup').value;
            const to = document.getElementById('dropoff').value;
            const note = document.getElementById('instructions') ? document.getElementById('instructions').value : 'No notes provided';

            if (!tier || !from || !to) {
                // Shake animation for feedback
                const content = document.getElementById('modalContent');
                content.classList.add('translate-x-2');
                setTimeout(() => content.classList.remove('translate-x-2'), 100);
                return;
            }

            const phone = "254784112181";
            const message = `*⚡ NEW LOGISTICS BOOKING*%0A` +
                            `----------------------------%0A` +
                            `*TIER:* ${tier.toUpperCase()}%0A` +
                            `*FROM:* ${from}%0A` +
                            `*TO:* ${to}%0A` +
                            `*DETAILS:* ${note}%0A` +
                            `----------------------------%0A` +
                            `_Sent via Website Portal_`;

            window.open(`https://wa.me/${phone}?text=${message}`, '_blank');
        }
    </script>

    <!-- Creative Mobile Sidebar -->
    <div id="mobileMenu" class="fixed inset-0 z-[300] pointer-events-none">
        <div id="menuBackdrop" onclick="toggleMenu()" class="absolute inset-0 bg-black/80 backdrop-blur-sm opacity-0 transition-opacity duration-500 pointer-events-none"></div>
        <div class="relative w-[85%] max-w-sm h-full bg-[#020617] border-r border-white/10 p-10 flex flex-col pointer-events-auto">
            <div class="flex justify-between items-center mb-16">
                <img src="https://ik.imagekit.io/utdnb6vxg/amaizing.png" class="object-contain rounded-lg" style="width: 200px; filter: brightness(0) invert(1);">
                <button onclick="toggleMenu()" class="text-white/40 hover:text-blue-700 transition-colors"><i class="fa-solid fa-xmark text-2xl"></i></button>
            </div>
            <nav class="flex flex-col gap-8">
                <a href="#sliderRoot" onclick="toggleMenu()" class="menu-item-anim text-3xl font-black italic tracking-tighter uppercase group" style="transition-delay: 0.1s;"><span class="text-blue-700 group-hover:pl-4 transition-all duration-300">Home</span></a>
                <a href="#about" onclick="toggleMenu()" class="menu-item-anim text-3xl font-black italic tracking-tighter uppercase group" style="transition-delay: 0.2s;"><span class="hover:text-blue-700 group-hover:pl-4 transition-all duration-300">About</span></a>
                <a href="#services" onclick="toggleMenu()" class="menu-item-anim text-3xl font-black italic tracking-tighter uppercase group" style="transition-delay: 0.3s;"><span class="hover:text-blue-700 group-hover:pl-4 transition-all duration-300">Services</span></a>
                <a href="#pricing" onclick="toggleMenu()" class="menu-item-anim text-3xl font-black italic tracking-tighter uppercase group" style="transition-delay: 0.4s;"><span class="hover:text-blue-700 group-hover:pl-4 transition-all duration-300">Pricing</span></a>
                <a href="#contact" onclick="toggleMenu()" class="menu-item-anim text-3xl font-black italic tracking-tighter uppercase group" style="transition-delay: 0.5s;"><span class="hover:text-blue-700 group-hover:pl-4 transition-all duration-300">Contact</span></a>
            </nav>
            <div class="mt-auto space-y-6 pt-10 border-t border-white/5 menu-item-anim" style="transition-delay: 0.6s;">
                <div class="flex items-center gap-4">
                    <a href="tel:0790112181" class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center"><i class="fa-solid fa-phone"></i></a>
                    <a href="https://wa.me/254784112181" class="w-12 h-12 rounded-full bg-[#25D366]/20 flex items-center justify-center text-[#25D366]"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
                <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.2em]">Fast • Reliable • Affordable</p>
            </div>
        </div>
    </div>

    <!-- Interactive Hero Slider -->
    <section class="hero-slider" id="home">
        <canvas id="speedTrails"></canvas>

        <!-- Slide 1: City -->
        <div class="slide active" data-slide="0">
            <img src="https://ik.imagekit.io/utdnb6vxg/Mombasa1.jpg" class="slide-bg-img" alt="Mombasa">
            <div class="slide-bg-text">MOMBASA</div>
        </div>

        <!-- Slide 2: Coast -->
        <div class="slide" data-slide="1">
            <img src="https://ik.imagekit.io/utdnb6vxg/Coastal%20Road.jpg" class="slide-bg-img" alt="Coastal Road">
            <div class="slide-bg-text">COASTAL</div>
        </div>

        <!-- Slide 3: Capital -->
        <div class="slide" data-slide="2">
            <img src="https://ik.imagekit.io/utdnb6vxg/nairobi.jpg" class="slide-bg-img" alt="Nairobi">
            <div class="slide-bg-text">NAIROBI</div>
        </div>

        <!-- Static Environment -->
        <div class="road-perspective">
            <div class="road-line" id="roadLine"></div>
        </div>

        <!-- The Rider -->
        <div class="rider-stage">
            <div class="rider-wrapper" id="mainRider">
                <img src="https://ik.imagekit.io/utdnb6vxg/delivery.png" alt="Rider" class="delivery-img">
            </div>
        </div>

        <!-- HUD UI -->
        <div class="speed-hud hidden md:block">
            <span class="text-[10px] font-black uppercase tracking-widest opacity-30">Hyper Velocity</span>
            <span class="speed-val" id="speedDisplay">85</span>
            <div class="speed-bar"><div class="speed-bar-fill" id="speedBarFill"></div></div>
        </div>

        <!-- Dash Controls (Fully Responsive) -->
        <div class="dash-controls">
            <div class="flex items-center gap-2 md:gap-6">
                <div class="nav-step active" onclick="goToSlide(0)">
                    <span class="step-num">01</span>
                    <span class="step-label">Urban</span>
                </div>
                <div class="nav-step" onclick="goToSlide(1)">
                    <span class="step-num">02</span>
                    <span class="step-label">Coast</span>
                </div>
                <div class="nav-step" onclick="goToSlide(2)">
                    <span class="step-num">03</span>
                    <span class="step-label">City</span>
                </div>
            </div>
            <a href="javascript:void(0)" onclick="toggleModal()" class="power-btn">Book Rider</a>
        </div>

        <div class="absolute bottom-32 left-6 md:left-10 z-[100]">
            <div class="bg-black/60 border border-white/10 px-6 py-4 rounded-2xl backdrop-blur-2xl">
                <div class="flex items-center gap-3 mb-1">
                    <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                    <p id="zoneLabel" class="text-[10px] font-black text-blue-700 uppercase tracking-[0.3em]">Amazing Delivery</p>
                </div>
                <p id="currentStatus" class="text-xs font-bold text-white/50">Fast • Reliable • Affordable Delivery Services</p>
            </div>
        </div>
    </section>

    <!-- ABOUT US -->
    <section id="about" class="py-20 md:py-32 px-6 bg-[#01040f]">
        <div class="container mx-auto max-w-7xl">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                <div class="order-2 lg:order-1">
                    <span class="section-tag">Who We Are</span>
                    <h2 class="text-5xl lg:text-7xl font-black italic tracking-tighter mb-8 uppercase leading-none">A Legacy of<br><span class="text-blue-700">Precision.</span></h2>
                    <p class="text-lg md:text-xl text-white/50 leading-relaxed mb-10">
                        Amazing Delivery is a trusted local delivery service committed to providing fast, reliable, and professional delivery solutions. We understand the importance of time, care, and customer satisfaction in every delivery we make.
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-8">
                        <div>
                            <h4 class="text-blue-700 font-black italic text-lg mb-2">Our Mission</h4>
                            <p class="text-sm text-white/40">To deliver items safely, quickly, and affordably while offering excellent customer service.</p>
                        </div>
                        <div>
                            <h4 class="text-blue-700 font-black italic text-lg mb-2">Our Values</h4>
                            <p class="text-sm text-white/40">Speed & Reliability, Professionalism, Customer Satisfaction, Honesty & Transparency.</p>
                        </div>
                    </div>
                </div>
                <div class="relative order-1 lg:order-2">
                    <div class="aspect-square bg-white/5 rounded-[2rem] md:rounded-[3rem] overflow-hidden border border-white/10 group relative">
                        <div class="absolute"></div>
                        <div class="flex items-center justify-center h-full text-[10rem] md:text-[15rem]">
                            <img src="https://ik.imagekit.io/utdnb6vxg/about.png" alt="" style="aspect-ratio: 1/1; width: 100%; object-fit: cover;">
                        </div>
                        <div class="absolute bottom-6 left-6 right-6 md:bottom-10 md:left-10 md:right-10 p-6 md:p-8 bg-black/60 backdrop-blur-xl rounded-2xl border border-white/10">
                            <p class="text-xl md:text-2xl font-black italic tracking-tighter">Established 2019</p>
                            <p class="text-[10px] md:text-xs text-white/40 uppercase tracking-widest mt-2">Trusted by thousands of customers</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- OUR SERVICES -->
    <section id="services" class="py-20 md:py-32 px-6 bg-[#020617] relative">
        <div class="container mx-auto max-w-7xl">
            <div class="text-center mb-16 md:mb-24">
                <span class="section-tag">Our Capabilities</span>
                <h2 class="text-5xl md:text-8xl font-black italic tracking-tighter uppercase leading-none">Service <span class="text-blue-700">Fleet.</span></h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Pick & Drop -->
                <div class="group bg-white/5 p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] border border-white/5 hover:border-blue-700/50 transition-all duration-500">
                    <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-blue-700 group-hover:text-black transition-all">
                        <i class="fa-solid fa-truck-ramp-box"></i>
                    </div>
                    <h3 class="text-2xl font-black italic mb-4">Pick & Drop</h3>
                    <p class="text-white/40 text-sm leading-relaxed mb-6">
                        Fast delivery of parcels, documents, and packages from one location to another.
                    </p>
                    <div class="pt-6 border-t border-white/5 text-blue-700 text-[10px] font-black uppercase tracking-[0.2em]">City-Wide Coverage</div>
                </div>

                <!-- Coast-Capital Link -->
                <div class="group bg-blue-700 p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] text-black">
                    <div class="w-16 h-16 bg-black text-blue-700 rounded-2xl flex items-center justify-center text-3xl mb-8">
                        <i class="fa-solid fa-road"></i>
                    </div>
                    <h3 class="text-2xl font-black italic mb-4">Msa ↔ Nrb Link</h3>
                    <p class="text-black/70 text-sm leading-relaxed mb-6">Mombasa to Nairobi and Nairobi to Mombasa door-to-door services. Daily departures.</p>
                    <div class="pt-6 border-t border-black/10 text-black text-[10px] font-black uppercase tracking-[0.2em]">Intercity Express</div>
                </div>

                <!-- Errands -->
                <div class="group bg-white/5 p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] border border-white/5 hover:border-blue-700/50 transition-all duration-500">
                    <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-blue-700 group-hover:text-black transition-all">
                        <i class="fa-solid fa-cart-shopping"></i>
                    </div>
                    <h3 class="text-2xl font-black italic mb-4">Errand Delivery</h3>
                    <p class="text-white/40 text-sm leading-relaxed mb-6">We handle supermarket, market, and shop errands on your behalf with care.</p>
                    <div class="pt-6 border-t border-white/5 text-blue-700 text-[10px] font-black uppercase tracking-[0.2em]">Personal Assistant</div>
                </div>

                <!-- Business -->
                <div class="group bg-white/5 p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] border border-white/5 hover:border-blue-700/50 transition-all duration-500">
                    <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-blue-700 group-hover:text-black transition-all">
                        <i class="fa-solid fa-building"></i>
                    </div>
                    <h3 class="text-2xl font-black italic mb-4">Office Courier</h3>
                    <p class="text-white/40 text-sm leading-relaxed mb-6">Reliable delivery solutions for offices, shops, and corporate businesses.</p>
                    <div class="pt-6 border-t border-white/5 text-blue-700 text-[10px] font-black uppercase tracking-[0.2em]">B2B Logistics</div>
                </div>

                <!-- Emergency -->
                <div class="group bg-white/5 p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] border border-white/5 hover:border-blue-700/50 transition-all duration-500">
                    <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-red-500 group-hover:text-white transition-all">
                        <i class="fa-solid fa-fire-extinguisher"></i>
                    </div>
                    <h3 class="text-2xl font-black italic mb-4">Express Delivery</h3>
                    <p class="text-white/40 text-sm leading-relaxed mb-6">Urgent delivery? Need it right now? We’ve got you covered with priority bikes.</p>
                    <div class="pt-6 border-t border-white/5 text-blue-700 text-[10px] font-black uppercase tracking-[0.2em]">Top Priority</div>
                </div>

                <!-- Documents -->
                <div class="group bg-white/5 p-8 md:p-10 rounded-[2rem] md:rounded-[2.5rem] border border-white/5 hover:border-blue-700/50 transition-all duration-500">
                    <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center text-3xl mb-8 group-hover:bg-blue-700 group-hover:text-black transition-all">
                        <i class="fa-solid fa-file-contract"></i>
                    </div>
                    <h3 class="text-2xl font-black italic mb-4">Secure Docs</h3>
                    <p class="text-white/40 text-sm leading-relaxed mb-6">Confidential and secure handling of important documents and legal papers.</p>
                    <div class="pt-6 border-t border-white/5 text-blue-700 text-[10px] font-black uppercase tracking-[0.2em]">Encrypted Handover</div>
                </div>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section id="pricing" class="py-24 md:py-32 px-6 bg-[#01040f] overflow-hidden">
    <div class="container mx-auto max-w-7xl">
        <div class="relative mb-20">
            <div class="absolute -left-10 -top-10 w-40 h-40 bg-blue-700/10 blur-[100px] rounded-full"></div>
            <span class="inline-block px-4 py-1.5 border border-blue-700/30 rounded-full text-[10px] font-black uppercase tracking-[0.2em] text-blue-500 mb-6 bg-blue-700/5">
                Standardized Logistics 2024
            </span>
            <h2 class="text-6xl md:text-9xl font-black italic tracking-tighter leading-[0.85] mb-8">
                FIXED <br> <span class="text-blue-700">PRICING.</span>
            </h2>
            <p class="max-w-md text-white/40 font-medium italic text-lg leading-tight">
                No hidden surcharges. Transparent zones for Mombasa and Nairobi operations.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <div class="group relative p-8 md:p-10 rounded-[3rem] bg-gradient-to-b from-white/[0.03] to-transparent border border-white/10 hover:border-blue-700/50 transition-all duration-500">
                <div class="flex justify-between items-start mb-10">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-blue-700 mb-1">Region 001</p>
                        <h3 class="text-3xl font-black italic uppercase">Mombasa</h3>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl group-hover:bg-blue-700/20 transition-colors">
                        <i class="fa-solid fa-anchor text-blue-700"></i>
                    </div>
                </div>

                <div class="space-y-4 mb-10">
                    <div class="p-4 rounded-2xl bg-white/5 border border-white/5 group-hover:border-blue-700/20 transition-all">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-[10px] font-black uppercase tracking-tighter px-2 py-0.5 bg-blue-700 text-black">Base Rate</span>
                            <span class="text-xl font-black italic">100/-</span>
                        </div>
                        <ul class="text-[11px] font-bold text-white/40 space-y-1 uppercase tracking-tight">
                            <li>• Within Town / CBD ⇄ Kizingo</li>
                            <li>• CBD ⇄ Tudor</li>
                        </ul>
                    </div>
                    <div class="p-4 rounded-2xl border border-white/5">
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-[10px] font-black uppercase tracking-tighter px-2 py-0.5 border border-white/20 text-white/50">Extended</span>
                            <span class="text-xl font-black italic text-blue-700">150/-</span>
                        </div>
                        <ul class="grid grid-cols-2 gap-2 text-[10px] font-bold text-white/40 uppercase tracking-tighter">
                            <li><i class="fa-solid fa-check text-blue-700/50 mr-1"></i> Shimanzi</li>
                            <li><i class="fa-solid fa-check text-blue-700/50 mr-1"></i> Mama Ngina</li>
                            <li><i class="fa-solid fa-check text-blue-700/50 mr-1"></i> Tudor Nora</li>
                            <li><i class="fa-solid fa-check text-blue-700/50 mr-1"></i> Likoni Twr</li>
                        </ul>
                    </div>
                </div>

                <a href="javascript:void(0)" onclick="toggleModal()" class="flex items-center justify-between w-full bg-white text-black p-5 rounded-full font-black uppercase text-[11px] tracking-widest hover:bg-blue-700 hover:text-white transition-all">
                    <span>Dispatch Rider</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>

            <div class="group relative p-8 md:p-10 rounded-[3rem] bg-blue-700 border border-blue-600 transition-all duration-500 scale-100 lg:scale-105 shadow-2xl shadow-blue-700/20">
                <div class="flex justify-between items-start mb-10 text-black">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest opacity-60 mb-1">Region 047</p>
                        <h3 class="text-3xl font-black italic uppercase">Nairobi</h3>
                    </div>
                    <div class="p-3 bg-black/10 rounded-2xl">
                        <i class="fa-solid fa-city"></i>
                    </div>
                </div>

                <div class="space-y-3 mb-12">
                    <div class="flex justify-between items-center p-4 rounded-2xl bg-black/5 border border-black/10">
                        <span class="text-[10px] font-black uppercase">Zone A (CBD/Westlands)</span>
                        <span class="text-xl font-black italic">400/-</span>
                    </div>
                    <div class="flex justify-between items-center p-4 rounded-2xl bg-black/5 border border-black/10">
                        <span class="text-[10px] font-black uppercase">Zone B (Lang'ata/East)</span>
                        <span class="text-xl font-black italic">500/-</span>
                    </div>
                    <div class="flex justify-between items-center p-4 rounded-2xl bg-black/10 border border-black/20">
                        <span class="text-[10px] font-black uppercase">Zone C (Outskirts/SGR)</span>
                        <span class="text-xl font-black italic">700/-</span>
                    </div>
                </div>

                <a href="javascript:void(0)" onclick="toggleModal()" class="flex items-center justify-between w-full bg-black text-white p-5 rounded-full font-black uppercase text-[11px] tracking-widest hover:bg-white hover:text-black transition-all">
                    <span>Explore Zones</span>
                    <i class="fa-solid fa-map-location-dot"></i>
                </a>
            </div>

            <div class="group relative p-8 md:p-10 rounded-[3rem] bg-gradient-to-b from-white/[0.03] to-transparent border border-white/10 hover:border-blue-700/50 transition-all duration-500">
                <div class="flex justify-between items-start mb-10">
                    <div>
                        <p class="text-[11px] font-black uppercase tracking-widest text-blue-700 mb-1">Business</p>
                        <h3 class="text-3xl font-black italic uppercase">Solutions</h3>
                    </div>
                    <div class="p-3 bg-white/5 rounded-2xl group-hover:bg-blue-700/20 transition-colors">
                        <i class="fa-solid fa-warehouse text-blue-700"></i>
                    </div>
                </div>

                <div class="mb-10">
                    <div class="mb-6">
                        <p class="text-[10px] font-black text-blue-700 uppercase mb-2 tracking-widest">Storage & Fulfillment</p>
                        <h4 class="text-5xl font-black italic">1,500 <span class="text-sm not-italic opacity-30">KSH/MO</span></h4>
                        <p class="text-xs font-bold text-white/40 mt-2 uppercase italic">Rent-a-Shelf Service</p>
                    </div>
                    
                    <ul class="space-y-3">
                        <li class="flex items-center text-[11px] font-black uppercase text-white/60">
                            <i class="fa-solid fa-circle-check text-blue-700 mr-2"></i> Secured Inventory
                        </li>
                        <li class="flex items-center text-[11px] font-black uppercase text-white/60">
                            <i class="fa-solid fa-circle-check text-blue-700 mr-2"></i> Client Pick-up Point
                        </li>
                    </ul>
                </div>

                <div class="pt-6 border-t border-white/5 mb-8">
                    <p class="text-[10px] font-black text-white/20 uppercase tracking-[0.2em]">Inter-City Transit</p>
                    <p class="text-xs font-bold italic text-white/50 mt-1">Custom quotes for Long Distance & Bulk deliveries.</p>
                </div>

                <a href="javascript:void(0)" onclick="toggleModal()" class="flex items-center justify-between w-full border border-white/10 p-5 rounded-full font-black uppercase text-[11px] tracking-widest hover:bg-white hover:text-black transition-all">
                    <span>Get Quote</span>
                    <i class="fa-solid fa-phone-volume"></i>
                </a>
            </div>
        </div>

        <div class="mt-16 flex flex-col md:flex-row items-center justify-center gap-4 text-center">
            <div class="h-[1px] w-12 bg-blue-700/30"></div>
            <p class="text-[10px] font-bold text-white/20 uppercase tracking-[0.3em]">
                Rates are subject to parcel weight and specific GPS coordinates
            </p>
            <div class="h-[1px] w-12 bg-blue-700/30"></div>
        </div>
    </div>
</section>

    <!-- HOW IT WORKS -->
    <section id="how-it-works" class="py-20 md:py-32 px-6 bg-[#020617]">
        <div class="container mx-auto max-w-7xl">
            <div class="text-center mb-16 md:mb-24">
                <span class="section-tag">The Pipeline</span>
                <h2 class="text-5xl md:text-8xl font-black italic tracking-tighter uppercase leading-none">Simple <span class="text-blue-700">Steps.</span></h2>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-12">
                <div class="relative step-card">
                    <span class="text-5xl font-black text-white/5 mb-6 block italic">01</span>
                    <h4 class="text-xl font-black italic mb-3">Contact Us</h4>
                    <p class="text-sm text-white/40">Reach out via Call or WhatsApp to request a pickup.</p>
                </div>
                <div class="relative step-card">
                    <span class="text-5xl font-black text-white/5 mb-6 block italic">02</span>
                    <h4 class="text-xl font-black italic mb-3">Share Details</h4>
                    <p class="text-sm text-white/40">Provide pickup and drop-off locations and item type.</p>
                </div>
                <div class="relative step-card">
                    <span class="text-5xl font-black text-white/5 mb-6 block italic">03</span>
                    <h4 class="text-xl font-black italic mb-3">Rider Assign</h4>
                    <p class="text-sm text-white/40">Our professional rider collects your item instantly.</p>
                </div>
                <div class="relative step-card">
                    <span class="text-5xl font-black text-white/5 mb-6 block italic">04</span>
                    <h4 class="text-xl font-black italic mb-3">Delivered</h4>
                    <p class="text-sm text-white/40">Safe and fast arrival at the final destination.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="py-20 md:py-32 px-6 bg-[#01040f] overflow-hidden">
        <div class="container mx-auto max-w-7xl">
            <div class="grid lg:grid-cols-2 gap-16 lg:gap-20">
                <div>
                    <span class="section-tag">Success Stories</span>
                    <h2 class="text-5xl md:text-6xl font-black italic tracking-tighter mb-10 leading-none">WHY <span class="text-blue-700">CHOOSE US?</span></h2>
                    <ul class="space-y-6">
                        <li class="flex items-center gap-4">
                            <i class="fa-solid fa-check-circle text-blue-700 text-xl"></i>
                            <span class="font-bold text-white/60">Fast response time within minutes</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i class="fa-solid fa-check-circle text-blue-700 text-xl"></i>
                            <span class="font-bold text-white/60">Affordable & competitive local pricing</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i class="fa-solid fa-check-circle text-blue-700 text-xl"></i>
                            <span class="font-bold text-white/60">Professional and trusted bike riders</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i class="fa-solid fa-check-circle text-blue-700 text-xl"></i>
                            <span class="font-bold text-white/60">Safe handling of fragile goods</span>
                        </li>
                        <li class="flex items-center gap-4">
                            <i class="fa-solid fa-check-circle text-blue-700 text-xl"></i>
                            <span class="font-bold text-white/60">Friendly customer support</span>
                        </li>
                    </ul>
                </div>
                
                <div class="space-y-8">
                    <div class="bg-white/5 p-8 md:p-10 rounded-[2rem] border-l-4 border-blue-700">
                        <div class="flex gap-1 text-blue-700 text-xs mb-4">
                            <i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i>
                        </div>
                        <p class="text-lg font-medium italic text-white/80 mb-6">“Fast and reliable service. Highly recommended for any urgent document delivery!”</p>
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-30">— Verified Customer</p>
                    </div>
                    <div class="bg-white/5 p-8 md:p-10 rounded-[2rem] border-l-4 border-blue-700">
                        <div class="flex gap-1 text-blue-700 text-xs mb-4">
                            <i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i><i class="fa-solid fa-star text-white"></i>
                        </div>
                        <p class="text-lg font-medium italic text-white/80 mb-6">“Very professional and affordable. Amazing Delivery never disappoints on intercity routes.”</p>
                        <p class="text-[10px] font-black uppercase tracking-widest opacity-30">— Corporate Client</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CONTACT US -->
    <section id="contact" class="py-16 md:py-24 lg:py-32 px-4 sm:px-6 bg-[#020617] border-t border-white/5 overflow-hidden">
        <div class="container mx-auto max-w-7xl">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-20 items-center">
                
                <!-- Left Content: Branding & Info -->
                <div class="space-y-8 md:space-y-12">
                    <div class="text-center lg:text-left">
                        <span class="section-tag">Get In Touch</span>
                        <h2 class="text-5xl sm:text-6xl md:text-7xl lg:text-8xl font-black italic tracking-tighter leading-none mb-6">
                            LET'S <span class="text-blue-700">MOVE.</span>
                        </h2>
                    </div>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-8 md:gap-10">
                        <!-- Hotline -->
                        <div class="flex items-start gap-4 sm:gap-6 group">
                            <div class="shrink-0 w-12 h-12 bg-blue-700/10 rounded-xl flex items-center justify-center text-blue-700 text-xl group-hover:bg-blue-700 group-hover:text-black transition-all duration-300">
                                <i class="fa-solid fa-phone"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-widest text-white/30 mb-1">Hotline</p>
                                <a href="tel:0790112181" class="text-xl sm:text-2xl font-black hover:text-blue-700 transition-colors block truncate">0790 112 181</a>
                            </div>
                        </div>

                        <!-- WhatsApp -->
                        <div class="flex items-start gap-4 sm:gap-6 group">
                            <div class="shrink-0 w-12 h-12 bg-[#25D366]/10 rounded-xl flex items-center justify-center text-[#25D366] text-xl group-hover:bg-[#25D366] group-hover:text-white transition-all duration-300">
                                <i class="fa-brands fa-whatsapp"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-widest text-white/30 mb-1">WhatsApp Chat</p>
                                <a href="https://wa.me/254784112181" class="text-xl sm:text-2xl font-black hover:text-[#25D366] transition-colors block truncate">0784 112 181</a>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="flex items-start gap-4 sm:gap-6 group">
                            <div class="shrink-0 w-12 h-12 bg-blue-400/10 rounded-xl flex items-center justify-center text-blue-700 text-xl group-hover:bg-blue-400 group-hover:text-white transition-all duration-300">
                                <i class="fa-solid fa-envelope"></i>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[10px] font-black uppercase tracking-widest text-white/30 mb-1">Email Support</p>
                                <a href="mailto:amazingoffice001@gmail.com" class="text-lg sm:text-2xl font-black hover:text-blue-700 transition-colors block break-all">amazingoffice001@gmail.com</a>
                            </div>
                        </div>

                        <!-- Hours -->
                        <div class="flex items-start gap-4 sm:gap-6 group">
                            <div class="shrink-0 w-12 h-12 bg-white/5 rounded-xl flex items-center justify-center text-white/30 text-xl group-hover:bg-white/10 transition-all duration-300">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <div>
                                <p class="text-[10px] font-black uppercase tracking-widest text-white/30 mb-1">Operating Hours</p>
                                <p class="text-lg sm:text-xl font-bold">Daily: 8:15 AM — 9:00 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Content: Service Area Card -->
                <div class="relative mt-8 lg:mt-0">
                    <!-- Decorative Background Glow -->
                    <div class="absolute -inset-4 bg-blue-700/10 blur-3xl rounded-full opacity-50 pointer-events-none"></div>
                    
                    <div class="relative bg-white/5 p-8 md:p-12 rounded-[2rem] md:rounded-[3rem] border border-white/5 backdrop-blur-sm">
                        <h4 class="text-2xl md:text-3xl font-black italic mb-8 flex items-center gap-3">
                            <i class="fa-solid fa-map-location-dot text-blue-700"></i>
                            Service Area
                        </h4>
                        
                        <div class="space-y-4 md:space-y-6 mb-10">
                            <div class="contact-card p-5 md:p-6 bg-black/40 rounded-2xl border border-white/5 hover:border-blue-700/30">
                                <p class="text-blue-700 font-black italic mb-2 flex items-center gap-2 text-white">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-700 animate-pulse"></span>
                                    Town Coverage
                                </p>
                                <p class="text-sm md:text-base text-white/50 leading-relaxed">Full service within Mombasa Town and its immediate environs.</p>
                            </div>
                            
                            <div class="contact-card p-5 md:p-6 bg-black/40 rounded-2xl border border-white/5 hover:border-blue-700/30">
                                <p class="text-blue-700 font-black italic mb-2 flex items-center gap-2 text-white">
                                    <span class="w-1.5 h-1.5 rounded-full bg-blue-700 animate-pulse"></span>
                                    Long Distance
                                </p>
                                <p class="text-sm md:text-base text-white/50 leading-relaxed">Specialized Daily Intercity Parcels (Mombasa - Nairobi Route).</p>
                            </div>
                        </div>
                        
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pt-6 border-t border-white/5">
                            <p class="text-[10px] text-white/20 uppercase tracking-[0.3em] font-black">Location: Mombasa, Kenya</p>
                            <div class="flex gap-4">
                                <a href="#" class="text-white/30 hover:text-blue-700 transition-colors"><i class="fa-brands fa-facebook-f"></i></a>
                                <a href="#" class="text-white/30 hover:text-blue-700 transition-colors"><i class="fa-brands fa-instagram"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="bg-black py-16 md:py-20 px-6 text-center border-t border-white/5">
        <div class="container mx-auto max-w-4xl">
            <div class="flex items-center justify-center gap-4 mb-10">
                <img src="https://ik.imagekit.io/utdnb6vxg/amaizing.png" alt="Amazing Delivery" class="object-contain rounded-xl"> 
            </div>
            
            <p class="text-[10px] font-black uppercase tracking-[0.5em] md:tracking-[1em] text-white/10 mb-8 px-4">Fast • Reliable • Affordable</p>
            
            <nav class="flex flex-wrap justify-center gap-6 md:gap-8 text-xs font-bold text-white/30 uppercase tracking-widest mb-12 px-4">
                <a href="#sliderRoot" class="hover:text-blue-700 transition-colors">Home</a>
                <a href="#about" class="hover:text-blue-700 transition-colors">About</a>
                <a href="#services" class="hover:text-blue-700 transition-colors">Services</a>
                <a href="#pricing" class="hover:text-blue-700 transition-colors">Pricing</a>
            </nav>

            <p class="text-[10px] font-bold text-white/20 border-t border-white/5 pt-8">&copy; 2019 Amazing Delivery. All Rights Reserved.</p>
        </div>
    </footer>

    <script>

        const sections = document.querySelectorAll('section');
        const navLinks = document.querySelectorAll('.nav-link');

        window.addEventListener('scroll', () => {
            let current = "";
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                if (pageYOffset >= sectionTop - 150) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href').includes(current)) {
                    link.classList.add('active');
                }
            });
        });

        // Menu Toggle
        function toggleMenu() {
            const menu = document.getElementById('mobileMenu');
            const backdrop = document.getElementById('menuBackdrop');
            const isOpen = menu.classList.toggle('open');
            
            if(isOpen) {
                backdrop.classList.add('opacity-100', 'pointer-events-auto');
                document.body.style.overflow = 'hidden';
            } else {
                backdrop.classList.remove('opacity-100', 'pointer-events-auto');
                document.body.style.overflow = '';
            }
        }

        let currentSlide = 0;
        let isTransitioning = false;
        const root = document.getElementById('sliderRoot');
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.nav-step');
        const rider = document.getElementById('mainRider');
        const speedDisplay = document.getElementById('speedDisplay');
        const speedBarFill = document.getElementById('speedBarFill');
        const canvas = document.getElementById('speedTrails');
        const ctx = canvas.getContext('2d');
        
        const details = [
            { speed: 65 },
            { speed: 95 },
            { speed: 72 }
        ];

        // Canvas Setup
        function resize() {
            canvas.width = window.innerWidth;
            canvas.height = window.innerHeight;
        }
        window.addEventListener('resize', resize);
        resize();

        // Speed Trails Animation
        let particles = [];
        class Particle {
            constructor() {
                this.x = canvas.width;
                this.y = Math.random() * canvas.height;
                this.length = Math.random() * 100 + 50;
                this.speed = Math.random() * 30 + 20;
                this.opacity = Math.random() * 0.5;
            }
            update() {
                this.x -= this.speed;
                if (this.x + this.length < 0) this.x = canvas.width;
            }
            draw() {
                ctx.strokeStyle = `rgba(0, 93, 164, ${this.opacity})`;
                ctx.lineWidth = 1;
                ctx.beginPath();
                ctx.moveTo(this.x, this.y);
                ctx.lineTo(this.x + this.length, this.y);
                ctx.stroke();
            }
        }
        for (let i = 0; i < 40; i++) particles.push(new Particle());

        function animateTrails() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            particles.forEach(p => {
                p.update();
                p.draw();
            });
            requestAnimationFrame(animateTrails);
        }
        animateTrails();

        // Mouse Physics for Rider
        let mouseX = 0, mouseY = 0;
        let riderX = 0, riderY = 0;
        window.addEventListener('mousemove', (e) => {
            mouseX = (e.clientX - window.innerWidth / 2) * 0.05;
            mouseY = (e.clientY - window.innerHeight / 2) * 0.05;
        });

        function updateRiderPos() {
            if (!isTransitioning) {
                riderX += (mouseX - riderX) * 0.05;
                riderY += (mouseY - riderY) * 0.05;
                rider.style.transform = `translate(${riderX}px, ${riderY}px)`;
            }
            requestAnimationFrame(updateRiderPos);
        }
        updateRiderPos();

        async function goToSlide(index) {
            if (index === currentSlide || isTransitioning) return;

            isTransitioning = true;
            document.getElementById('sliderRoot').classList.add('is-transitioning');
            rider.classList.add('rider-transitioning');
            
            let startSpeed = details[currentSlide].speed;
            let targetSpeed = details[index].speed;
            animateValue(speedDisplay, startSpeed, 140, 400);
            speedBarFill.style.width = "100%";

            slides[currentSlide].classList.remove('active');
            dots[currentSlide].classList.remove('active');

            await new Promise(r => setTimeout(r, 700));

            currentSlide = index;
            slides[currentSlide].classList.add('active');
            dots[currentSlide].classList.add('active');
            
            await new Promise(r => setTimeout(r, 300));
            
            document.getElementById('sliderRoot').classList.remove('is-transitioning');
            rider.classList.remove('rider-transitioning');
            animateValue(speedDisplay, 140, targetSpeed, 800);
            speedBarFill.style.width = `${(targetSpeed/140) * 100}%`;
            
            isTransitioning = false;
        }

        function animateValue(obj, start, end, duration) {
            let startTimestamp = null;
            const step = (timestamp) => {
                if (!startTimestamp) startTimestamp = timestamp;
                const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                obj.innerHTML = Math.floor(progress * (end - start) + start);
                if (progress < 1) window.requestAnimationFrame(step);
            };
            window.requestAnimationFrame(step);
        }

        setInterval(() => {
            if (!isTransitioning) {
                let next = (currentSlide + 1) % slides.length;
                goToSlide(next);
            }
        }, 10000);

        // Init Lenis
        const lenis = new Lenis();
        function raf(time) {
            lenis.raf(time);
            requestAnimationFrame(raf);
        }
        requestAnimationFrame(raf);

        // Link smooth scroll override for Lenis
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                lenis.scrollTo(this.getAttribute('href'));
            });
        });
    </script>
    
    <?php include 'whatsapp.php'; ?>
    
</body>
</html>