<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Undangan Pernikahan <?php echo e($couple->groom_name ?? 'Mempelai Pria'); ?> & <?php echo e($couple->bride_name ?? 'Mempelai Wanita'); ?>">
    <meta property="og:title" content="Undangan Pernikahan <?php echo e($couple->groom_name ?? ''); ?> & <?php echo e($couple->bride_name ?? ''); ?>">
    <meta property="og:description" content="Kami mengundang Anda untuk hadir di acara pernikahan kami">
    <meta property="og:type" content="website">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Undangan Pernikahan <?php echo e($couple->groom_name ?? ''); ?> & <?php echo e($couple->bride_name ?? ''); ?></title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        sage: { 50: '#f6f7f4', 100: '#e8eae3', 200: '#d3d7c9', 300: '#b4bba5', 400: '#939d80', 500: '#778163', 600: '#5d664d', 700: '#49513e', 800: '#3c4234', 900: '#34392e' },
                        gold: { 50: '#fdfcf3', 100: '#faf6d9', 200: '#f4ebb3', 300: '#ecdb82', 400: '#e4c95a', 500: '#d4ad3a', 600: '#b8892d', 700: '#996627', 800: '#7d5126', 900: '#684424' },
                        cream: { 50: '#fefdfb', 100: '#fdf9f0', 200: '#faf2e0', 300: '#f5e6c8', 400: '#edd5a5', 500: '#e4c182', 600: '#d4a55e', 700: '#b8844a', 800: '#966a3f', 900: '#7a5736' },
                    },
                    fontFamily: {
                        serif: ['Playfair Display', 'Georgia', 'serif'],
                        sans: ['Poppins', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        * { scroll-behavior: smooth; }
        body { font-family: 'Poppins', sans-serif; }
        .font-serif { font-family: 'Playfair Display', Georgia, serif; }
        .cover-overlay { background: linear-gradient(to bottom, rgba(0,0,0,0.3), rgba(0,0,0,0.6)); }
        .pulse-btn { animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { transform: scale(1); } 50% { transform: scale(1.05); } }
        [x-cloak] { display: none !important; }

        /* Floating Animations */
        @keyframes float { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-20px) rotate(5deg); } }
        @keyframes floatReverse { 0%, 100% { transform: translateY(0px) rotate(0deg); } 50% { transform: translateY(-15px) rotate(-5deg); } }
        @keyframes spin-slow { from { transform: rotate(0deg); } to { transform: rotate(360deg); } }
        @keyframes sway { 0%, 100% { transform: rotate(-3deg); } 50% { transform: rotate(3deg); } }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes shimmer { 0% { background-position: -200% center; } 100% { background-position: 200% center; } }
        @keyframes sparkle { 0%, 100% { opacity: 0; transform: scale(0); } 50% { opacity: 1; transform: scale(1); } }

        .float-animation { animation: float 6s ease-in-out infinite; }
        .float-reverse { animation: floatReverse 5s ease-in-out infinite; }
        .spin-slow { animation: spin-slow 20s linear infinite; }
        .sway { animation: sway 4s ease-in-out infinite; }
        .shimmer-text { background: linear-gradient(90deg, #d4ad3a, #f4ebb3, #d4ad3a); background-size: 200% auto; -webkit-background-clip: text; -webkit-text-fill-color: transparent; animation: shimmer 3s linear infinite; }

        /* Batik Pattern */
        .batik-border {
            border-image: repeating-linear-gradient(45deg, #d4ad3a 0px, #d4ad3a 2px, transparent 2px, transparent 8px, #b8892d 8px, #b8892d 10px, transparent 10px, transparent 16px) 10;
        }
        .batik-bg {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23d4ad3a' fill-opacity='0.08'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }
        .javanese-ornament {
            background-image: url("data:image/svg+xml,%3Csvg width='80' height='40' viewBox='0 0 80 40' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M0 20 Q10 0 20 20 Q30 40 40 20 Q50 0 60 20 Q70 40 80 20' stroke='%23d4ad3a' stroke-width='1.5' fill='none' opacity='0.3'/%3E%3C/svg%3E");
            background-repeat: repeat-x;
            height: 40px;
        }

        /* Wayang Shadow */
        .wayang-shadow {
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.3));
            transition: transform 0.3s ease;
        }
        .wayang-shadow:hover { transform: scale(1.05) rotate(2deg); }

        /* Sparkle dots */
        .sparkle-container { position: relative; overflow: hidden; }
        .sparkle { position: absolute; width: 6px; height: 6px; background: #d4ad3a; border-radius: 50%; animation: sparkle 3s ease-in-out infinite; }
    </style>
</head>
<body class="bg-sage-50" x-data="invitation()" x-cloak>

    <!-- Floating Decorative Elements (visible after open) -->
    <div x-show="isOpen" class="fixed inset-0 pointer-events-none z-30 overflow-hidden">
        <!-- Floating Wayang Silhouettes -->
        <svg class="absolute top-10 left-4 w-16 h-24 opacity-10 float-animation" viewBox="0 0 60 90" fill="#d4ad3a"><path d="M30 0C20 0 15 10 15 20c0 8 5 15 10 18v12l-10 30c-1 3 1 5 3 5h4l8-25 8 25h4c2 0 4-2 3-5l-10-30V38c5-3 10-10 10-18C45 10 40 0 30 0zm0 8c4 0 7 5 7 12s-3 12-7 12-7-5-7-12 3-12 7-12z"/></svg>
        <svg class="absolute top-32 right-6 w-14 h-20 opacity-10 float-reverse" viewBox="0 0 60 90" fill="#d4ad3a"><path d="M30 0C20 0 15 10 15 20c0 8 5 15 10 18v12l-10 30c-1 3 1 5 3 5h4l8-25 8 25h4c2 0 4-2 3-5l-10-30V38c5-3 10-10 10-18C45 10 40 0 30 0zm0 8c4 0 7 5 7 12s-3 12-7 12-7-5-7-12 3-12 7-12z"/></svg>

        <!-- Floating Batik Flowers -->
        <svg class="absolute top-1/4 left-8 w-10 h-10 opacity-15 float-reverse" style="animation-delay: 1s;" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="4" fill="#d4ad3a"/><path d="M20 4c2 4 2 8 0 12M20 24c-2 4-2 8 0 12M4 20c4-2 8-2 12 0M24 20c4 2 8 2 12 0M8 8c3 2 5 5 4 8M28 28c-3-2-5-5-4-8M32 8c-3 2-5 5-4 8M8 28c3-2 5-5 4-8" stroke="#d4ad3a" stroke-width="1.5"/></svg>
        <svg class="absolute top-2/3 right-10 w-12 h-12 opacity-10 float-animation" style="animation-delay: 2s;" viewBox="0 0 40 40" fill="none"><circle cx="20" cy="20" r="4" fill="#b8892d"/><path d="M20 4c2 4 2 8 0 12M20 24c-2 4-2 8 0 12M4 20c4-2 8-2 12 0M24 20c4 2 8 2 12 0" stroke="#b8892d" stroke-width="1.5"/></svg>

        <!-- Spinning Mandala -->
        <svg class="absolute bottom-20 left-6 w-16 h-16 opacity-8 spin-slow" viewBox="0 0 60 60" fill="none"><circle cx="30" cy="30" r="28" stroke="#d4ad3a" stroke-width="0.5"/><circle cx="30" cy="30" r="20" stroke="#d4ad3a" stroke-width="0.5"/><circle cx="30" cy="30" r="12" stroke="#d4ad3a" stroke-width="0.5"/><path d="M30 2v56M2 30h56M8 8l44 44M52 8L8 52" stroke="#d4ad3a" stroke-width="0.3"/></svg>

        <!-- Sparkle dots -->
        <div class="sparkle" style="top: 15%; left: 20%; animation-delay: 0s;"></div>
        <div class="sparkle" style="top: 35%; right: 15%; animation-delay: 1s;"></div>
        <div class="sparkle" style="top: 55%; left: 10%; animation-delay: 2s;"></div>
        <div class="sparkle" style="top: 75%; right: 25%; animation-delay: 0.5s;"></div>
        <div class="sparkle" style="top: 45%; left: 85%; animation-delay: 1.5s;"></div>
        <div class="sparkle" style="top: 85%; left: 30%; animation-delay: 2.5s;"></div>
    </div>

    <!-- Cover Section -->
    <section id="cover" class="fixed inset-0 z-50 flex items-center justify-center" x-show="!isOpen" x-transition:leave="transition ease-in duration-500" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('https://images.unsplash.com/photo-1519741497674-611481863552?w=1200&q=80');">
            <div class="cover-overlay absolute inset-0"></div>
        </div>

        <!-- Wayang decorations on cover -->
        <div class="absolute bottom-0 left-0 w-full flex justify-between items-end px-4 opacity-20">
            <svg class="w-20 h-32 md:w-28 md:h-44 sway" viewBox="0 0 80 130" fill="white"><path d="M40 0c-12 0-18 12-18 25 0 10 6 18 12 22v15L20 105c-1 4 1 6 4 6h5l11-32 11 32h5c3 0 5-2 4-6L46 62V47c6-4 12-12 12-22C58 12 52 0 40 0zm0 10c5 0 9 6 9 15s-4 15-9 15-9-6-9-15 4-15 9-15z"/><rect x="35" y="62" width="10" height="3" rx="1"/><circle cx="40" cy="20" r="3"/></svg>
            <svg class="w-20 h-32 md:w-28 md:h-44 sway" style="animation-delay: 1s; transform: scaleX(-1);" viewBox="0 0 80 130" fill="white"><path d="M40 0c-12 0-18 12-18 25 0 10 6 18 12 22v15L20 105c-1 4 1 6 4 6h5l11-32 11 32h5c3 0 5-2 4-6L46 62V47c6-4 12-12 12-22C58 12 52 0 40 0zm0 10c5 0 9 6 9 15s-4 15-9 15-9-6-9-15 4-15 9-15z"/><rect x="35" y="62" width="10" height="3" rx="1"/><circle cx="40" cy="20" r="3"/></svg>
        </div>

        <div class="relative text-center text-white px-6">
            <p class="text-sm uppercase tracking-[4px] mb-4 font-sans">The Wedding Of</p>
            <h1 class="font-serif text-4xl md:text-6xl font-bold mb-2"><?php echo e($couple->groom_name ?? 'Ahmad'); ?></h1>
            <p class="font-serif text-3xl md:text-5xl mb-2">&</p>
            <h1 class="font-serif text-4xl md:text-6xl font-bold mb-8"><?php echo e($couple->bride_name ?? 'Putri'); ?></h1>
            <div class="mb-8">
                <p class="text-sm font-sans opacity-90">Kepada Yth.</p>
                <p class="text-xl font-semibold font-sans"><?php echo e($guestName); ?></p>
            </div>
            <button @click="openInvitation()" class="pulse-btn bg-gold-500 hover:bg-gold-600 text-white font-semibold py-3 px-8 rounded-full transition-all duration-300 shadow-lg">
                <span class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"/>
                        <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"/>
                    </svg>
                    Buka Undangan
                </span>
            </button>
        </div>
    </section>

    <!-- Main Content -->
    <main x-show="isOpen" x-transition:enter="transition ease-out duration-700" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">

        <!-- Bismillah -->
        <section class="py-20 bg-sage-50 text-center px-6 batik-bg relative overflow-hidden">
            <!-- Ornamental Corner Decorations -->
            <div class="absolute top-4 left-4 w-20 h-20 opacity-20" data-aos="fade-down-right">
                <svg viewBox="0 0 80 80" fill="none"><path d="M0 0 Q40 10 40 40 Q10 40 0 0Z" stroke="#d4ad3a" stroke-width="1.5" fill="#d4ad3a" fill-opacity="0.1"/><circle cx="20" cy="20" r="3" fill="#d4ad3a"/></svg>
            </div>
            <div class="absolute top-4 right-4 w-20 h-20 opacity-20" data-aos="fade-down-left">
                <svg viewBox="0 0 80 80" fill="none" style="transform: scaleX(-1);"><path d="M0 0 Q40 10 40 40 Q10 40 0 0Z" stroke="#d4ad3a" stroke-width="1.5" fill="#d4ad3a" fill-opacity="0.1"/><circle cx="20" cy="20" r="3" fill="#d4ad3a"/></svg>
            </div>
            <div class="absolute bottom-4 left-4 w-20 h-20 opacity-20">
                <svg viewBox="0 0 80 80" fill="none" style="transform: scaleY(-1);"><path d="M0 0 Q40 10 40 40 Q10 40 0 0Z" stroke="#d4ad3a" stroke-width="1.5" fill="#d4ad3a" fill-opacity="0.1"/><circle cx="20" cy="20" r="3" fill="#d4ad3a"/></svg>
            </div>
            <div class="absolute bottom-4 right-4 w-20 h-20 opacity-20">
                <svg viewBox="0 0 80 80" fill="none" style="transform: scale(-1);"><path d="M0 0 Q40 10 40 40 Q10 40 0 0Z" stroke="#d4ad3a" stroke-width="1.5" fill="#d4ad3a" fill-opacity="0.1"/><circle cx="20" cy="20" r="3" fill="#d4ad3a"/></svg>
            </div>

            <div data-aos="fade-up" class="relative z-10">
                <!-- Javanese Ornament Top -->
                <div class="max-w-xs mx-auto mb-6">
                    <svg viewBox="0 0 200 30" class="w-full h-8 opacity-60"><path d="M0 15 Q25 0 50 15 Q75 30 100 15 Q125 0 150 15 Q175 30 200 15" stroke="#d4ad3a" stroke-width="1.5" fill="none"/><circle cx="100" cy="15" r="4" fill="#d4ad3a"/><circle cx="50" cy="15" r="2" fill="#d4ad3a"/><circle cx="150" cy="15" r="2" fill="#d4ad3a"/></svg>
                </div>
                <p class="font-serif text-2xl md:text-3xl text-sage-700 italic mb-4">&#1576;&#1616;&#1587;&#1618;&#1605;&#1616; &#1575;&#1604;&#1604;&#1617;&#1614;&#1607;&#1616; &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1618;&#1605;&#1614;&#1606;&#1616; &#1575;&#1604;&#1585;&#1617;&#1614;&#1581;&#1616;&#1610;&#1605;</p>
                <p class="text-sage-600 font-sans text-sm md:text-base max-w-lg mx-auto">
                    Assalamu'alaikum Warahmatullahi Wabarakatuh<br><br>
                    Dengan memohon rahmat dan ridho Allah SWT, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara pernikahan kami.
                </p>
                <!-- Javanese Ornament Bottom -->
                <div class="max-w-xs mx-auto mt-6">
                    <svg viewBox="0 0 200 30" class="w-full h-8 opacity-60"><path d="M0 15 Q25 30 50 15 Q75 0 100 15 Q125 30 150 15 Q175 0 200 15" stroke="#d4ad3a" stroke-width="1.5" fill="none"/><circle cx="100" cy="15" r="4" fill="#d4ad3a"/><circle cx="50" cy="15" r="2" fill="#d4ad3a"/><circle cx="150" cy="15" r="2" fill="#d4ad3a"/></svg>
                </div>
            </div>
        </section>

        <!-- Javanese Ornament Divider -->
        <div class="javanese-ornament"></div>

        <!-- Couple Section -->
        <section class="py-20 bg-white px-6 relative overflow-hidden">
            <!-- Wayang decorations on sides -->
            <div class="absolute top-1/2 -translate-y-1/2 left-0 opacity-[0.07] hidden md:block">
                <svg class="w-24 h-40 sway" viewBox="0 0 60 100" fill="#3c4234"><path d="M30 0C22 0 17 8 17 18c0 7 4 13 9 16v10l-9 26c-1 3 1 4 3 4h3l7-22 7 22h3c2 0 4-1 3-4l-9-26V34c5-3 9-9 9-16C43 8 38 0 30 0zm0 7c4 0 6 4 6 11s-2 11-6 11-6-4-6-11 2-11 6-11z"/></svg>
            </div>
            <div class="absolute top-1/2 -translate-y-1/2 right-0 opacity-[0.07] hidden md:block">
                <svg class="w-24 h-40 sway" style="animation-delay: 1.5s; transform: scaleX(-1);" viewBox="0 0 60 100" fill="#3c4234"><path d="M30 0C22 0 17 8 17 18c0 7 4 13 9 16v10l-9 26c-1 3 1 4 3 4h3l7-22 7 22h3c2 0 4-1 3-4l-9-26V34c5-3 9-9 9-16C43 8 38 0 30 0zm0 7c4 0 6 4 6 11s-2 11-6 11-6-4-6-11 2-11 6-11z"/></svg>
            </div>

            <div class="max-w-4xl mx-auto relative z-10">
                <div class="grid md:grid-cols-2 gap-12 items-center">
                    <div class="text-center" data-aos="fade-right">
                        <div class="w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden border-4 border-gold-300 shadow-lg">
                            <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=400&h=400&fit=crop&crop=face" alt="Mempelai Pria" class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-serif text-2xl md:text-3xl text-sage-800 mb-2"><?php echo e($couple->groom_name ?? 'Ahmad Fauzan'); ?></h3>
                        <p class="text-sage-600 text-sm mb-1"><?php echo e($couple->groom_child_order ?? 'Putra kedua'); ?> dari</p>
                        <p class="text-sage-700 font-medium"><?php echo e($couple->groom_father ?? 'Bapak H. Muhammad Ridwan'); ?></p>
                        <p class="text-sage-600">&</p>
                        <p class="text-sage-700 font-medium"><?php echo e($couple->groom_mother ?? 'Ibu Hj. Siti Aminah'); ?></p>
                    </div>
                    <div class="text-center" data-aos="fade-left">
                        <div class="w-48 h-48 mx-auto mb-6 rounded-full overflow-hidden border-4 border-gold-300 shadow-lg">
                            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=400&h=400&fit=crop&crop=face" alt="Mempelai Wanita" class="w-full h-full object-cover">
                        </div>
                        <h3 class="font-serif text-2xl md:text-3xl text-sage-800 mb-2"><?php echo e($couple->bride_name ?? 'Putri Rahayu'); ?></h3>
                        <p class="text-sage-600 text-sm mb-1"><?php echo e($couple->bride_child_order ?? 'Putri pertama'); ?> dari</p>
                        <p class="text-sage-700 font-medium"><?php echo e($couple->bride_father ?? 'Bapak H. Suryadi'); ?></p>
                        <p class="text-sage-600">&</p>
                        <p class="text-sage-700 font-medium"><?php echo e($couple->bride_mother ?? 'Ibu Hj. Nurhasanah'); ?></p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Javanese Ornament Divider -->
        <div class="javanese-ornament"></div>

        <!-- Event Section -->
        <section class="py-20 bg-sage-50 px-6 batik-bg">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="font-serif text-3xl md:text-4xl text-sage-800 mb-12" data-aos="fade-up">Waktu & Tempat</h2>
                <div class="grid md:grid-cols-2 gap-8">
                    <?php $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-2xl p-8 shadow-md" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 200); ?>">
                        <div class="w-16 h-16 mx-auto mb-4 bg-gold-100 rounded-full flex items-center justify-center">
                            <?php if($event->type === 'akad'): ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                            <?php else: ?>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-gold-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 15.546c-.523 0-1.046.151-1.5.454a2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0 2.704 2.704 0 01-3 0 2.704 2.704 0 00-3 0A2.704 2.704 0 013 15.546M12 2v4m0 0a2 2 0 100 4 2 2 0 000-4z"/></svg>
                            <?php endif; ?>
                        </div>
                        <h3 class="font-serif text-2xl text-sage-800 mb-4 capitalize"><?php echo e($event->type); ?></h3>
                        <div class="space-y-2 text-sage-600">
                            <p class="font-semibold text-sage-700"><?php echo e(\Carbon\Carbon::parse($event->date)->translatedFormat('l, d F Y')); ?></p>
                            <p>Pukul <?php echo e(\Carbon\Carbon::parse($event->date)->format('H:i')); ?> WIB - Selesai</p>
                            <p class="font-semibold text-sage-700 mt-4"><?php echo e($event->venue_name); ?></p>
                            <p class="text-sm"><?php echo e($event->address); ?></p>
                        </div>
                        <?php if($event->maps_url): ?>
                        <a href="<?php echo e($event->maps_url); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 mt-4 bg-sage-600 hover:bg-sage-700 text-white py-2 px-4 rounded-full text-sm transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            Lihat Lokasi
                        </a>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <!-- Javanese Ornament Divider -->
        <div class="javanese-ornament"></div>

        <!-- Countdown -->
        <section class="py-20 bg-white px-6 relative overflow-hidden">
            <!-- Spinning mandala background -->
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-72 h-72 opacity-[0.04] spin-slow">
                <svg viewBox="0 0 200 200" fill="none"><circle cx="100" cy="100" r="95" stroke="#d4ad3a" stroke-width="1"/><circle cx="100" cy="100" r="75" stroke="#d4ad3a" stroke-width="1"/><circle cx="100" cy="100" r="55" stroke="#d4ad3a" stroke-width="1"/><circle cx="100" cy="100" r="35" stroke="#d4ad3a" stroke-width="1"/><path d="M100 5v190M5 100h190M20 20l160 160M180 20L20 180" stroke="#d4ad3a" stroke-width="0.5"/><path d="M100 5l30 95-30 95-30-95z" stroke="#d4ad3a" stroke-width="0.5"/><path d="M5 100l95-30 95 30-95 30z" stroke="#d4ad3a" stroke-width="0.5"/></svg>
            </div>
            <div class="max-w-4xl mx-auto text-center relative z-10" data-aos="fade-up">
                <h2 class="font-serif text-3xl md:text-4xl text-sage-800 mb-8 shimmer-text">Menghitung Hari</h2>
                <div class="grid grid-cols-4 gap-4 max-w-md mx-auto">
                    <div class="bg-sage-50 rounded-xl p-4">
                        <span class="block text-3xl md:text-4xl font-bold text-gold-600" x-text="countdown.days">0</span>
                        <span class="text-xs text-sage-600 uppercase tracking-wider">Hari</span>
                    </div>
                    <div class="bg-sage-50 rounded-xl p-4">
                        <span class="block text-3xl md:text-4xl font-bold text-gold-600" x-text="countdown.hours">0</span>
                        <span class="text-xs text-sage-600 uppercase tracking-wider">Jam</span>
                    </div>
                    <div class="bg-sage-50 rounded-xl p-4">
                        <span class="block text-3xl md:text-4xl font-bold text-gold-600" x-text="countdown.minutes">0</span>
                        <span class="text-xs text-sage-600 uppercase tracking-wider">Menit</span>
                    </div>
                    <div class="bg-sage-50 rounded-xl p-4">
                        <span class="block text-3xl md:text-4xl font-bold text-gold-600" x-text="countdown.seconds">0</span>
                        <span class="text-xs text-sage-600 uppercase tracking-wider">Detik</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Love Story -->
        <section class="py-20 bg-sage-50 px-6">
            <div class="max-w-3xl mx-auto">
                <h2 class="font-serif text-3xl md:text-4xl text-sage-800 mb-12 text-center" data-aos="fade-up">Love Story</h2>
                <div class="space-y-12">
                    <?php $__currentLoopData = $stories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $story): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex items-start gap-6" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 150); ?>">
                        <div class="flex-shrink-0 w-12 h-12 bg-gold-500 rounded-full flex items-center justify-center text-white font-bold shadow-md"><?php echo e($loop->iteration); ?></div>
                        <div class="flex-1 bg-white rounded-xl p-6 shadow-sm">
                            <h4 class="font-serif text-xl text-sage-800 mb-1"><?php echo e($story->title); ?></h4>
                            <p class="text-gold-600 text-sm mb-3"><?php echo e(\Carbon\Carbon::parse($story->date)->translatedFormat('F Y')); ?></p>
                            <p class="text-sage-600 text-sm leading-relaxed"><?php echo e($story->description); ?></p>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <!-- Gallery -->
        <section class="py-20 bg-white px-6">
            <div class="max-w-5xl mx-auto">
                <h2 class="font-serif text-3xl md:text-4xl text-sage-800 mb-12 text-center" data-aos="fade-up">Galeri Foto</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="aspect-square rounded-xl overflow-hidden shadow-md cursor-pointer" data-aos="zoom-in" data-aos-delay="<?php echo e($loop->index * 100); ?>" @click="openLightbox('https://images.unsplash.com/photo-1519741497674-611481863552?w=1200&q=90&sig=<?php echo e($loop->index); ?>', '<?php echo e($gallery->caption); ?>')">
                        <img src="https://images.unsplash.com/photo-1519741497674-611481863552?w=400&h=400&fit=crop&crop=center&q=80&sig=<?php echo e($loop->index); ?>" alt="<?php echo e($gallery->caption); ?>" class="w-full h-full object-cover hover:scale-110 transition-transform duration-500">
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <!-- Lightbox Modal with Navigation -->
        <div x-show="lightboxOpen" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/90" @click.self="lightboxOpen = false" @keydown.escape.window="lightboxOpen = false" @keydown.left.window="prevPhoto()" @keydown.right.window="nextPhoto()" @touchstart="touchStartX = $event.touches[0].clientX" @touchend="handleSwipe($event)">
            <!-- Close Button -->
            <button @click="lightboxOpen = false" class="absolute top-4 right-4 text-white hover:text-gold-400 transition-colors z-[61]" aria-label="Tutup">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>

            <!-- Previous Button -->
            <button @click.stop="prevPhoto()" class="absolute left-2 md:left-6 top-1/2 -translate-y-1/2 text-white hover:text-gold-400 transition-colors z-[61] bg-black/30 hover:bg-black/50 rounded-full p-2" aria-label="Foto sebelumnya">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            </button>

            <!-- Next Button -->
            <button @click.stop="nextPhoto()" class="absolute right-2 md:right-6 top-1/2 -translate-y-1/2 text-white hover:text-gold-400 transition-colors z-[61] bg-black/30 hover:bg-black/50 rounded-full p-2" aria-label="Foto berikutnya">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </button>

            <!-- Image -->
            <div class="max-w-4xl max-h-[85vh] w-full" @click.stop>
                <img :src="lightboxImage" :alt="lightboxCaption" class="w-full h-full object-contain rounded-lg shadow-2xl transition-opacity duration-200">
                <div class="text-center mt-3">
                    <p x-show="lightboxCaption" x-text="lightboxCaption" class="text-white text-sm font-sans"></p>
                    <p class="text-white/50 text-xs mt-1" x-text="(lightboxIndex + 1) + ' / ' + galleryImages.length"></p>
                </div>
            </div>
        </div>

        <!-- RSVP -->
        <section class="py-20 bg-sage-50 px-6">
            <div class="max-w-lg mx-auto">
                <h2 class="font-serif text-3xl md:text-4xl text-sage-800 mb-4 text-center" data-aos="fade-up">Konfirmasi Kehadiran</h2>
                <p class="text-sage-600 text-center mb-8 text-sm" data-aos="fade-up">Mohon konfirmasi kehadiran Anda</p>
                <form @submit.prevent="submitRsvp()" class="bg-white rounded-2xl p-8 shadow-md" data-aos="fade-up">
                    <div class="space-y-4">
                        <div>
                            <label for="rsvp-name" class="block text-sm font-medium text-sage-700 mb-1">Nama</label>
                            <input type="text" id="rsvp-name" x-model="rsvpForm.name" required class="w-full px-4 py-3 border border-sage-200 rounded-lg focus:ring-2 focus:ring-gold-400 focus:border-transparent outline-none transition" placeholder="Nama lengkap Anda">
                        </div>
                        <div>
                            <label for="rsvp-attendance" class="block text-sm font-medium text-sage-700 mb-1">Konfirmasi</label>
                            <select id="rsvp-attendance" x-model="rsvpForm.attendance" required class="w-full px-4 py-3 border border-sage-200 rounded-lg focus:ring-2 focus:ring-gold-400 focus:border-transparent outline-none transition">
                                <option value="">-- Pilih --</option>
                                <option value="hadir">Hadir</option>
                                <option value="tidak">Tidak Hadir</option>
                            </select>
                        </div>
                        <div x-show="rsvpForm.attendance === 'hadir'">
                            <label for="rsvp-guest" class="block text-sm font-medium text-sage-700 mb-1">Jumlah Tamu</label>
                            <input type="number" id="rsvp-guest" x-model="rsvpForm.guest_count" min="1" max="10" class="w-full px-4 py-3 border border-sage-200 rounded-lg focus:ring-2 focus:ring-gold-400 focus:border-transparent outline-none transition" placeholder="1">
                        </div>
                        <button type="submit" :disabled="rsvpLoading" class="w-full bg-gold-500 hover:bg-gold-600 disabled:bg-gray-300 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                            <span x-show="!rsvpLoading">Kirim Konfirmasi</span>
                            <span x-show="rsvpLoading">Mengirim...</span>
                        </button>
                    </div>
                    <div x-show="rsvpMessage" x-text="rsvpMessage" class="mt-4 text-center text-sm font-medium" :class="rsvpSuccess ? 'text-green-600' : 'text-red-600'"></div>
                </form>
            </div>
        </section>

        <!-- Wishes -->
        <section class="py-20 bg-white px-6">
            <div class="max-w-lg mx-auto">
                <h2 class="font-serif text-3xl md:text-4xl text-sage-800 mb-4 text-center" data-aos="fade-up">Ucapan & Doa</h2>
                <p class="text-sage-600 text-center mb-8 text-sm" data-aos="fade-up">Kirimkan ucapan dan doa terbaik Anda</p>
                <form @submit.prevent="submitWish()" class="bg-sage-50 rounded-2xl p-6 shadow-sm mb-8" data-aos="fade-up">
                    <div class="space-y-4">
                        <div>
                            <label for="wish-name" class="block text-sm font-medium text-sage-700 mb-1">Nama</label>
                            <input type="text" id="wish-name" x-model="wishForm.name" required class="w-full px-4 py-3 border border-sage-200 rounded-lg focus:ring-2 focus:ring-gold-400 focus:border-transparent outline-none transition bg-white" placeholder="Nama Anda">
                        </div>
                        <div>
                            <label for="wish-message" class="block text-sm font-medium text-sage-700 mb-1">Ucapan</label>
                            <textarea id="wish-message" x-model="wishForm.message" required rows="3" class="w-full px-4 py-3 border border-sage-200 rounded-lg focus:ring-2 focus:ring-gold-400 focus:border-transparent outline-none transition bg-white resize-none" placeholder="Tulis ucapan dan doa Anda..."></textarea>
                        </div>
                        <button type="submit" :disabled="wishLoading" class="w-full bg-sage-600 hover:bg-sage-700 disabled:bg-gray-300 text-white font-semibold py-3 px-6 rounded-lg transition-colors">
                            <span x-show="!wishLoading">Kirim Ucapan</span>
                            <span x-show="wishLoading">Mengirim...</span>
                        </button>
                    </div>
                </form>
                <div class="space-y-4 max-h-96 overflow-y-auto" data-aos="fade-up">
                    <template x-for="wish in wishes" :key="wish.id">
                        <div class="bg-sage-50 rounded-xl p-4">
                            <div class="flex items-center gap-3 mb-2">
                                <div class="w-8 h-8 bg-gold-400 rounded-full flex items-center justify-center text-white text-sm font-bold" x-text="wish.name.charAt(0).toUpperCase()"></div>
                                <div>
                                    <p class="font-medium text-sage-800 text-sm" x-text="wish.name"></p>
                                    <p class="text-xs text-sage-500" x-text="formatDate(wish.created_at)"></p>
                                </div>
                            </div>
                            <p class="text-sage-600 text-sm pl-11" x-text="wish.message"></p>
                        </div>
                    </template>
                    <p x-show="wishes.length === 0" class="text-center text-sage-500 text-sm py-8">Belum ada ucapan. Jadilah yang pertama!</p>
                </div>
            </div>
        </section>

        <!-- Gift -->
        <section class="py-20 bg-sage-50 px-6">
            <div class="max-w-lg mx-auto text-center">
                <h2 class="font-serif text-3xl md:text-4xl text-sage-800 mb-4" data-aos="fade-up">Amplop Digital</h2>
                <p class="text-sage-600 mb-8 text-sm" data-aos="fade-up">Doa restu Anda merupakan karunia yang sangat berarti bagi kami. Namun jika Anda ingin memberikan tanda kasih, kami menyediakan amplop digital.</p>
                <div class="space-y-4">
                    <?php $__currentLoopData = $gifts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gift): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="bg-white rounded-xl p-6 shadow-sm" data-aos="fade-up" data-aos-delay="<?php echo e($loop->index * 100); ?>">
                        <p class="font-semibold text-sage-700 mb-1"><?php echo e($gift->bank_name); ?></p>
                        <p class="text-sage-800 text-lg font-mono mb-1"><?php echo e($gift->account_number); ?></p>
                        <p class="text-sage-600 text-sm mb-3">a.n. <?php echo e($gift->account_holder); ?></p>
                        <button @click="copyToClipboard('<?php echo e($gift->account_number); ?>')" class="inline-flex items-center gap-2 bg-gold-100 hover:bg-gold-200 text-gold-700 py-2 px-4 rounded-full text-sm transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            Salin Nomor
                        </button>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="py-12 bg-sage-800 text-center px-6 relative overflow-hidden">
            <!-- Wayang silhouettes in footer -->
            <div class="absolute bottom-0 left-4 opacity-10">
                <svg class="w-16 h-28 sway" viewBox="0 0 60 100" fill="white"><path d="M30 0C22 0 17 8 17 18c0 7 4 13 9 16v10l-9 26c-1 3 1 4 3 4h3l7-22 7 22h3c2 0 4-1 3-4l-9-26V34c5-3 9-9 9-16C43 8 38 0 30 0zm0 7c4 0 6 4 6 11s-2 11-6 11-6-4-6-11 2-11 6-11z"/></svg>
            </div>
            <div class="absolute bottom-0 right-4 opacity-10">
                <svg class="w-16 h-28 sway" style="animation-delay: 2s; transform: scaleX(-1);" viewBox="0 0 60 100" fill="white"><path d="M30 0C22 0 17 8 17 18c0 7 4 13 9 16v10l-9 26c-1 3 1 4 3 4h3l7-22 7 22h3c2 0 4-1 3-4l-9-26V34c5-3 9-9 9-16C43 8 38 0 30 0zm0 7c4 0 6 4 6 11s-2 11-6 11-6-4-6-11 2-11 6-11z"/></svg>
            </div>
            <div class="max-w-lg mx-auto relative z-10">
                <!-- Ornament top -->
                <div class="max-w-[200px] mx-auto mb-4">
                    <svg viewBox="0 0 200 20" class="w-full h-5 opacity-40"><path d="M0 10 Q25 0 50 10 Q75 20 100 10 Q125 0 150 10 Q175 20 200 10" stroke="#d4ad3a" stroke-width="1.5" fill="none"/></svg>
                </div>
                <p class="font-serif text-2xl text-white mb-2">Terima Kasih</p>
                <p class="text-sage-300 text-sm mb-4">Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir untuk memberikan doa restu.</p>
                <p class="font-serif text-xl text-gold-400 shimmer-text"><?php echo e($couple->groom_name ?? 'Ahmad'); ?> & <?php echo e($couple->bride_name ?? 'Putri'); ?></p>
                <!-- Ornament bottom -->
                <div class="max-w-[200px] mx-auto mt-4">
                    <svg viewBox="0 0 200 20" class="w-full h-5 opacity-40"><path d="M0 10 Q25 20 50 10 Q75 0 100 10 Q125 20 150 10 Q175 0 200 10" stroke="#d4ad3a" stroke-width="1.5" fill="none"/></svg>
                </div>
                <p class="text-sage-400 text-xs mt-6">Made with love</p>
            </div>
        </footer>
    </main>

    <!-- Music Toggle Button -->
    <button @click="toggleMusic()" class="fixed bottom-6 right-6 z-40 w-12 h-12 bg-gold-500 hover:bg-gold-600 text-white rounded-full shadow-lg flex items-center justify-center transition-colors" x-show="isOpen" aria-label="Toggle musik">
        <svg x-show="isPlaying" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/></svg>
        <svg x-show="!isPlaying" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2"/></svg>
    </button>

    <audio id="bgMusic" loop>
        <source src="/music/Kabagyan.mp3" type="audio/mpeg">
    </audio>

    <!-- AOS Init -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({ duration: 800, once: true });

        function invitation() {
            return {
                isOpen: false,
                isPlaying: false,
                lightboxOpen: false,
                lightboxImage: '',
                lightboxCaption: '',
                lightboxIndex: 0,
                touchStartX: 0,
                galleryImages: [
                    <?php $__currentLoopData = $galleries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $gallery): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    { src: 'https://images.unsplash.com/photo-1519741497674-611481863552?w=1200&q=90&sig=<?php echo e($loop->index); ?>', caption: '<?php echo e($gallery->caption); ?>' },
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                ],
                countdown: { days: 0, hours: 0, minutes: 0, seconds: 0 },
                wishes: <?php echo json_encode($wishes, 15, 512) ?>,
                rsvpForm: { name: '', attendance: '', guest_count: 1 },
                wishForm: { name: '', message: '' },
                rsvpLoading: false,
                wishLoading: false,
                rsvpMessage: '',
                rsvpSuccess: false,

                init() {
                    this.startCountdown();
                },

                openInvitation() {
                    this.isOpen = true;
                    this.playMusic();
                    this.$nextTick(() => AOS.refresh());
                },

                startCountdown() {
                    const weddingDate = new Date('2025-03-15T08:00:00').getTime();
                    setInterval(() => {
                        const now = new Date().getTime();
                        const distance = weddingDate - now;
                        if (distance > 0) {
                            this.countdown.days = Math.floor(distance / (1000 * 60 * 60 * 24));
                            this.countdown.hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                            this.countdown.minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                            this.countdown.seconds = Math.floor((distance % (1000 * 60)) / 1000);
                        }
                    }, 1000);
                },

                playMusic() {
                    const audio = document.getElementById('bgMusic');
                    audio.play().then(() => { this.isPlaying = true; }).catch(() => { this.isPlaying = false; });
                },

                toggleMusic() {
                    const audio = document.getElementById('bgMusic');
                    if (this.isPlaying) { audio.pause(); } else { audio.play(); }
                    this.isPlaying = !this.isPlaying;
                },

                async submitRsvp() {
                    this.rsvpLoading = true;
                    this.rsvpMessage = '';
                    try {
                        const res = await fetch('/rsvp', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: JSON.stringify(this.rsvpForm)
                        });
                        const data = await res.json();
                        if (res.ok) { this.rsvpSuccess = true; this.rsvpMessage = data.message; this.rsvpForm = { name: '', attendance: '', guest_count: 1 }; }
                        else { this.rsvpSuccess = false; this.rsvpMessage = data.message || 'Terjadi kesalahan.'; }
                    } catch (e) { this.rsvpSuccess = false; this.rsvpMessage = 'Gagal mengirim. Coba lagi.'; }
                    this.rsvpLoading = false;
                },

                async submitWish() {
                    this.wishLoading = true;
                    try {
                        const res = await fetch('/wishes', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                            body: JSON.stringify(this.wishForm)
                        });
                        const data = await res.json();
                        if (res.ok) { this.wishes.unshift(data.data); this.wishForm = { name: '', message: '' }; }
                    } catch (e) { console.error(e); }
                    this.wishLoading = false;
                },

                openLightbox(src, caption) {
                    this.lightboxImage = src;
                    this.lightboxCaption = caption;
                    this.lightboxIndex = this.galleryImages.findIndex(img => img.src === src);
                    if (this.lightboxIndex === -1) this.lightboxIndex = 0;
                    this.lightboxOpen = true;
                },

                prevPhoto() {
                    if (!this.lightboxOpen) return;
                    this.lightboxIndex = (this.lightboxIndex - 1 + this.galleryImages.length) % this.galleryImages.length;
                    this.lightboxImage = this.galleryImages[this.lightboxIndex].src;
                    this.lightboxCaption = this.galleryImages[this.lightboxIndex].caption;
                },

                nextPhoto() {
                    if (!this.lightboxOpen) return;
                    this.lightboxIndex = (this.lightboxIndex + 1) % this.galleryImages.length;
                    this.lightboxImage = this.galleryImages[this.lightboxIndex].src;
                    this.lightboxCaption = this.galleryImages[this.lightboxIndex].caption;
                },

                handleSwipe(event) {
                    if (!this.lightboxOpen) return;
                    const touchEndX = event.changedTouches[0].clientX;
                    const diff = this.touchStartX - touchEndX;
                    if (Math.abs(diff) > 50) {
                        if (diff > 0) this.nextPhoto();
                        else this.prevPhoto();
                    }
                },

                copyToClipboard(text) {
                    navigator.clipboard.writeText(text).then(() => alert('Nomor rekening berhasil disalin!')).catch(() => {
                        const el = document.createElement('textarea'); el.value = text; document.body.appendChild(el); el.select(); document.execCommand('copy'); document.body.removeChild(el); alert('Nomor rekening berhasil disalin!');
                    });
                },

                formatDate(dateStr) {
                    if (!dateStr) return '';
                    const d = new Date(dateStr);
                    return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit' });
                }
            }
        }
    </script>
</body>
</html>
<?php /**PATH A:\scirpt_aidrob\coding_projeck\web_undangan\resources\views/invitation.blade.php ENDPATH**/ ?>