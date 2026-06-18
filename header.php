<!DOCTYPE html>
<html lang="fr" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ISI SUPTECH - Excellence Institutionnelle & Precision Technique</title>
<?php wp_head(); ?>
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,400;0,600;0,700;0,800;0,900;1,400&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
<script>
  tailwind.config = {
    theme: {
      extend: {
        colors: {
          primary: '#1f4085',
          'primary-dark': '#162e5f',
          'primary-mid': '#3a589e',
          'primary-light': '#dae2ff',
          gold: '#ffba2d',
          'gold-light': '#fff3d0',
          surface: '#f7f9fb',
          'surface-low': '#f2f4f6',
          'surface-container': '#eceef0',
        },
        fontFamily: {
          display: ['"Public Sans"', 'sans-serif'],
          body: ['Inter', 'sans-serif'],
        }
      }
    }
  }
</script>
<style>
  * { box-sizing: border-box; }
  .material-symbols-outlined {
    font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
    vertical-align: middle;
    display: inline-block;
  }
  .star-fill { font-variation-settings: 'FILL' 1, 'wght' 400, 'GRAD' 0, 'opsz' 24; }

  /* Animated gradient text */
  .text-gradient {
    background: linear-gradient(135deg, #fff 0%, #b1c5ff 60%, #ffba2d 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
  }

  /* Nav link hover underline */
  .nav-link { position: relative; }
  .nav-link::after {
    content: '';
    position: absolute;
    bottom: -2px; left: 0;
    width: 0; height: 2px;
    background: #1f4085;
    transition: width 0.25s ease;
  }
  .nav-link:hover::after, .nav-link.active::after { width: 100%; }

  /* Card hover lift */
  .card-lift {
    transition: transform 0.25s ease, box-shadow 0.25s ease;
  }
  .card-lift:hover {
    transform: translateY(-5px);
    box-shadow: 0 24px 64px rgba(31, 64, 133, 0.12);
  }

  /* Image zoom in card */
  .img-zoom-wrap { overflow: hidden; }
  .img-zoom-wrap img { transition: transform 0.55s ease; }
  .card-lift:hover .img-zoom-wrap img { transform: scale(1.07); }

  /* Glassmorphism */
  .glass {
    background: rgba(255,255,255,0.88);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
  }

  /* Dot grid pattern */
  .dot-grid {
    background-image: radial-gradient(circle at 1px 1px, rgba(255,255,255,0.15) 1px, transparent 0);
    background-size: 32px 32px;
  }

  /* Scroll indicator bounce */
  @keyframes bounce-slow {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(6px); }
  }
  .bounce-slow { animation: bounce-slow 1.8s ease-in-out infinite; }

  /* Fade-in-up animation */
  @keyframes fadeInUp {
    from { opacity: 0; transform: translateY(20px); }
    to   { opacity: 1; transform: translateY(0); }
  }
  .anim-1 { opacity:0; animation: fadeInUp 0.7s 0.15s ease forwards; }
  .anim-2 { opacity:0; animation: fadeInUp 0.7s 0.30s ease forwards; }
  .anim-3 { opacity:0; animation: fadeInUp 0.7s 0.45s ease forwards; }
  .anim-4 { opacity:0; animation: fadeInUp 0.7s 0.60s ease forwards; }
  .anim-5 { opacity:0; animation: fadeInUp 0.7s 0.80s ease forwards; }

  /* Progress bar */
  .progress-bar { height: 4px; border-radius: 2px; }

  /* Pill badge */
  .badge {
    display: inline-flex; align-items: center; gap: 4px;
    padding: 3px 11px;
    border-radius: 9999px;
    font-size: 11px; font-weight: 700;
    letter-spacing: 0.06em; text-transform: uppercase;
  }

  section { scroll-margin-top: 80px; }

  /* Custom scrollbar */
  ::-webkit-scrollbar { width: 5px; }
  ::-webkit-scrollbar-track { background: #f1f1f1; }
  ::-webkit-scrollbar-thumb { background: #3a589e; border-radius: 3px; }
</style>
</head>
<body <?php body_class("bg-surface font-body text-gray-900 antialiased"); ?>>

<!-- ===================== HEADER ===================== -->
<header id="top" class="bg-white/95 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100 shadow-sm">
  <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

    <!-- Logo -->
    <a href="#top" class="flex items-center gap-3 group flex-shrink-0">
      <div class="w-11 h-11 bg-primary rounded-xl flex items-center justify-center text-white font-black text-[15px] shadow-lg group-hover:bg-primary-mid transition-colors duration-200">
        IS
      </div>
      <div class="hidden sm:block">
        <div class="font-display font-extrabold text-xl text-primary tracking-tight leading-none">ISI SUPTECH</div>
        <div class="text-[10px] text-slate-400 font-semibold tracking-widest uppercase">Institut Superieur d'Informatique</div>
      </div>
    </a>

<?php
  // Helper: return active classes if condition is true
  function nav_class($is_active) {
    if ($is_active) return 'nav-link active font-display font-semibold text-sm text-primary';
    return 'nav-link font-display font-medium text-sm text-slate-600 hover:text-primary transition-colors';
  }
?>
    <!-- Navigation -->
    <nav class="hidden lg:flex items-center gap-8">
      <a href="<?php echo home_url(); ?>"               class="<?php echo nav_class(is_front_page()); ?>">Accueil</a>
      <a href="<?php echo home_url('/formations/'); ?>" class="<?php echo nav_class(is_page('formations')); ?>">Formations</a>
      <a href="<?php echo home_url('/admissions/'); ?>" class="<?php echo nav_class(is_page('admissions')); ?>">Admissions</a>
      <a href="<?php echo home_url('/vie-etudiante/'); ?>" class="<?php echo nav_class(is_page('vie-etudiante')); ?>">Vie Etudiante</a>
      <a href="<?php echo home_url('/a-propos/'); ?>"   class="<?php echo nav_class(is_page('a-propos')); ?>">A Propos</a>
      <a href="<?php echo home_url('/contact/'); ?>"    class="<?php echo nav_class(is_page('contact')); ?>">Contact</a>
    </nav>

    <!-- Actions -->
    <div class="flex items-center gap-3">
      <a href="#" class="hidden md:inline text-sm font-semibold text-slate-500 hover:text-primary transition-colors px-3">Espace Etudiant</a>
      <a href="<?php echo home_url('/admissions/'); ?>" class="hidden lg:inline-flex bg-primary hover:bg-primary-mid text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-md hover:shadow-lg transition-all active:scale-95">
        S'inscrire
      </a>
      <!-- Hamburger button (mobile only) -->
      <button id="mobile-menu-btn" class="lg:hidden flex flex-col justify-center items-center w-10 h-10 rounded-xl hover:bg-slate-100 transition-colors gap-1.5" aria-label="Menu">
        <span class="block w-5 h-0.5 bg-slate-700 transition-all duration-300" id="ham-line1"></span>
        <span class="block w-5 h-0.5 bg-slate-700 transition-all duration-300" id="ham-line2"></span>
        <span class="block w-4 h-0.5 bg-slate-700 transition-all duration-300" id="ham-line3"></span>
      </button>
    </div>
  </div>
</header>

<!-- ===================== MOBILE MENU ===================== -->
<!-- Overlay -->
<div id="mobile-overlay" class="fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none transition-opacity duration-300"></div>

<!-- Drawer -->
<div id="mobile-menu" class="fixed top-0 right-0 h-full w-80 max-w-full bg-white z-50 shadow-2xl flex flex-col translate-x-full transition-transform duration-300 ease-in-out">

  <!-- Drawer header -->
  <div class="flex items-center justify-between px-6 h-20 border-b border-slate-100">
    <div class="flex items-center gap-3">
      <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white font-black text-sm">IS</div>
      <span class="font-display font-extrabold text-lg text-primary">ISI SUPTECH</span>
    </div>
    <button id="mobile-close-btn" class="w-9 h-9 flex items-center justify-center rounded-xl hover:bg-slate-100 transition-colors">
      <span class="material-symbols-outlined text-slate-600" style="font-size:22px">close</span>
    </button>
  </div>

  <!-- Drawer nav links -->
  <nav class="flex flex-col px-4 py-6 gap-1 flex-1 overflow-y-auto">
    <a href="<?php echo home_url(); ?>"               class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo is_front_page() ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50'; ?> font-display text-sm transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">home</span> Accueil
    </a>
    <a href="<?php echo home_url('/formations/'); ?>"  class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo is_page('formations') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50'; ?> font-display text-sm transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">school</span> Formations
    </a>
    <a href="<?php echo home_url('/admissions/'); ?>"  class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo is_page('admissions') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50'; ?> font-display text-sm transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">edit_note</span> Admissions
    </a>
    <a href="<?php echo home_url('/vie-etudiante/'); ?>" class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo is_page('vie-etudiante') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50'; ?> font-display text-sm transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">groups</span> Vie Etudiante
    </a>
    <a href="<?php echo home_url('/actualites/'); ?>"  class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo is_page('actualites') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50'; ?> font-display text-sm transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">article</span> Actualites
    </a>
    <a href="<?php echo home_url('/a-propos/'); ?>"    class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo is_page('a-propos') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50'; ?> font-display text-sm transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">info</span> A Propos
    </a>
    <a href="<?php echo home_url('/contact/'); ?>"     class="flex items-center gap-3 px-4 py-3 rounded-xl <?php echo is_page('contact') ? 'bg-primary-light text-primary font-bold' : 'text-slate-700 hover:bg-slate-50'; ?> font-display text-sm transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">mail</span> Contact
    </a>
  </nav>

  <!-- Drawer footer CTA -->
  <div class="px-6 py-6 border-t border-slate-100 space-y-3">
    <a href="#" class="flex items-center justify-center gap-2 w-full py-3 rounded-xl border border-slate-200 text-slate-600 font-semibold text-sm hover:border-primary hover:text-primary transition-colors">
      <span class="material-symbols-outlined" style="font-size:18px">person</span> Espace Etudiant
    </a>
    <a href="<?php echo home_url('/admissions/'); ?>" class="flex items-center justify-center gap-2 w-full bg-primary hover:bg-primary-mid text-white py-3 rounded-xl font-bold text-sm transition-colors shadow-lg">
      <span class="material-symbols-outlined" style="font-size:18px">arrow_forward</span> S'inscrire maintenant
    </a>
  </div>
</div>

<script>
  (function() {
    var btn     = document.getElementById('mobile-menu-btn');
    var closeBtn= document.getElementById('mobile-close-btn');
    var menu    = document.getElementById('mobile-menu');
    var overlay = document.getElementById('mobile-overlay');
    var l1 = document.getElementById('ham-line1');
    var l2 = document.getElementById('ham-line2');
    var l3 = document.getElementById('ham-line3');

    function openMenu() {
      menu.classList.remove('translate-x-full');
      overlay.classList.remove('opacity-0','pointer-events-none');
      document.body.style.overflow = 'hidden';
      l1.style.transform = 'translateY(8px) rotate(45deg)';
      l2.style.opacity   = '0';
      l3.style.transform = 'translateY(-8px) rotate(-45deg)';
      l3.style.width     = '20px';
    }
    function closeMenu() {
      menu.classList.add('translate-x-full');
      overlay.classList.add('opacity-0','pointer-events-none');
      document.body.style.overflow = '';
      l1.style.transform = '';
      l2.style.opacity   = '';
      l3.style.transform = '';
      l3.style.width     = '';
    }

    btn.addEventListener('click', openMenu);
    closeBtn.addEventListener('click', closeMenu);
    overlay.addEventListener('click', closeMenu);
  })();
</script>



