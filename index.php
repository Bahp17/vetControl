
<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>VetControl | Gestión para clínicas veterinarias</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = {
  theme: { extend: {
    fontFamily: { sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
    colors: {
      brand: { DEFAULT: '#10B981', dark: '#047857', deep: '#064E3B' },
      mint: { 50: '#F0FDF7', 100: '#DCFCEB', 200: '#BBF7D8' },
      ink: { DEFAULT: '#1F2937', soft: '#4B5563' }
    },
    boxShadow: { soft: '0 10px 30px -12px rgba(6,78,59,.18)' }
  } }
}
</script>
<style>
  :focus-visible { outline: 3px solid #047857; outline-offset: 2px; }
  @keyframes pop { from { opacity: 0; transform: translateY(12px) scale(.98); } to { opacity: 1; transform: none; } }
  .modal-card { animation: pop .22s ease-out; }
  @media (prefers-reduced-motion: reduce) { .modal-card { animation: none; } html { scroll-behavior: auto; } }
</style>
</head>
<body class="font-sans text-ink bg-white antialiased">

<!-- NAVBAR -->
<header class="sticky top-0 z-40 bg-white/90 backdrop-blur border-b border-mint-100">
  <nav class="max-w-6xl mx-auto px-5 h-16 flex items-center justify-between" aria-label="Principal">
    <a href="#inicio" class="flex items-center gap-2 font-extrabold text-xl text-brand-deep">
      <span class="w-9 h-9 rounded-xl bg-brand grid place-items-center text-white">
        <svg viewBox="0 0 24 24" class="w-5 h-5" fill="currentColor" aria-hidden="true"><ellipse cx="5.5" cy="10" rx="2" ry="2.6"/><ellipse cx="9.5" cy="5.5" rx="2" ry="2.6"/><ellipse cx="14.5" cy="5.5" rx="2" ry="2.6"/><ellipse cx="18.5" cy="10" rx="2" ry="2.6"/><path d="M12 11c-3 0-6 3.2-6 6 0 1.8 1.4 3 3 3 1.2 0 2-.6 3-.6s1.8.6 3 .6c1.6 0 3-1.2 3-3 0-2.8-3-6-6-6z"/></svg>
      </span>
      VetControl
    </a>
    <div class="hidden md:flex items-center gap-8 text-[15px] font-semibold text-ink-soft">
      <a href="#inicio" class="hover:text-brand-dark">Inicio</a>
      <a href="#caracteristicas" class="hover:text-brand-dark">Características</a>
      <a href="#beneficios" class="hover:text-brand-dark">Beneficios</a>
    </div>
    <div class="flex items-center gap-2">
      <button data-open-login class="bg-brand hover:bg-brand-dark text-white font-bold px-5 py-2.5 rounded-full shadow-soft transition-colors">Iniciar sesión</button>
      <button id="menuBtn" class="md:hidden p-2 rounded-lg text-brand-deep" aria-label="Abrir menú" aria-expanded="false" aria-controls="mobileMenu">
        <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
    </div>
  </nav>
  <div id="mobileMenu" class="hidden md:hidden border-t border-mint-100 bg-white px-5 py-3 text-base font-semibold">
    <a href="#inicio" class="block py-3">Inicio</a>
    <a href="#caracteristicas" class="block py-3">Características</a>
    <a href="#beneficios" class="block py-3">Beneficios</a>
  </div>
</header>

<main>
<!-- HERO -->
<section id="inicio" class="bg-mint-50">
  <div class="max-w-6xl mx-auto px-5 py-14 md:py-24 grid md:grid-cols-2 gap-12 items-center">
    <div>
      <h1 class="text-4xl sm:text-5xl font-extrabold leading-[1.1] text-brand-deep">Tu clínica veterinaria, en orden y bajo control</h1>
      <p class="mt-5 text-lg text-ink-soft max-w-lg leading-relaxed">Administra citas, expedientes de mascotas, y permisos de tu equipo desde un solo lugar. Menos papeleo, más tiempo para tus pacientes.</p>
      <div class="mt-8 flex flex-wrap gap-3">
        <button data-open-login class="bg-brand hover:bg-brand-dark text-white font-bold text-lg px-8 py-3.5 rounded-full shadow-soft transition-colors">Acceder al sistema</button>
        <a href="#caracteristicas" class="font-bold text-lg px-8 py-3.5 rounded-full border-2 border-brand text-brand-dark hover:bg-mint-100 transition-colors">Ver características</a>
      </div>
      <p class="mt-6 text-sm text-ink-soft">Para administradores, veterinarios y personal de recepción.</p>
    </div>

    <!-- Ilustración -->
    <div class="relative max-w-md mx-auto w-full">
      <div class="absolute -inset-4 bg-mint-200 rounded-[2.5rem] rotate-3"></div>
      <div class="relative bg-white rounded-[2rem] shadow-soft p-6">
        <div class="flex items-center gap-4">
          <div class="w-20 h-20 rounded-full bg-mint-100 grid place-items-center shrink-0">
            <svg viewBox="0 0 64 64" class="w-14 h-14" aria-hidden="true">
              <path d="M14 22c-5-2-8 6-6 12 1 3 4 4 7 2z" fill="#047857"/><path d="M50 22c5-2 8 6 6 12-1 3-4 4-7 2z" fill="#047857"/>
              <circle cx="32" cy="34" r="19" fill="#FDE7C2"/><circle cx="25" cy="31" r="2.4" fill="#1F2937"/><circle cx="39" cy="31" r="2.4" fill="#1F2937"/>
              <ellipse cx="32" cy="40" rx="5" ry="3.6" fill="#1F2937"/><path d="M32 43v3M28 46c2 2 6 2 8 0" stroke="#1F2937" stroke-width="2" fill="none" stroke-linecap="round"/>
            </svg>
          </div>
          <div>
            <p class="font-extrabold text-xl text-ink">Rocky</p>
            <p class="text-sm text-ink-soft">Golden Retriever · Macho castrado</p>
            <span class="inline-block mt-1 text-xs font-bold bg-mint-100 text-brand-dark rounded-full px-3 py-1">Vacunación al día</span>
          </div>
        </div>
        <div class="mt-5 grid grid-cols-3 gap-3 text-center">
          <div class="rounded-2xl bg-mint-50 py-3"><p class="text-xs text-ink-soft">Peso</p><p class="font-extrabold text-lg">28.5 kg</p></div>
          <div class="rounded-2xl bg-mint-50 py-3"><p class="text-xs text-ink-soft">Temp.</p><p class="font-extrabold text-lg">38.2 °C</p></div>
          <div class="rounded-2xl bg-mint-50 py-3"><p class="text-xs text-ink-soft">Citas</p><p class="font-extrabold text-lg">4</p></div>
        </div>
        <div class="mt-4 flex items-center gap-3 rounded-2xl border border-mint-200 p-3">
          <span class="w-10 h-10 rounded-xl bg-brand text-white grid place-items-center">
            <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 11h18"/></svg>
          </span>
          <div class="text-sm"><p class="font-bold">Próxima cita: desparasitación</p><p class="text-ink-soft">Programada con Dra. Sofía López</p></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CARACTERÍSTICAS -->
<section id="caracteristicas" class="max-w-6xl mx-auto px-5 py-16 md:py-24">
  <h2 class="text-3xl md:text-4xl font-extrabold text-brand-deep">Todo lo que tu clínica necesita</h2>
  <p class="mt-3 text-ink-soft max-w-xl">Herramientas sencillas para el trabajo diario del consultorio.</p>
  <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
    <article class="bg-white rounded-3xl p-6 shadow-soft border border-mint-100">
      <span class="w-12 h-12 rounded-2xl bg-mint-100 text-brand-dark grid place-items-center"><svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><rect x="3" y="5" width="18" height="16" rx="3"/><path d="M8 3v4M16 3v4M3 11h18"/></svg></span>
      <h3 class="mt-4 font-extrabold text-lg">Agenda de citas</h3>
      <p class="mt-2 text-sm text-ink-soft leading-relaxed">Programa, reprograma y consulta citas por veterinario y por mascota.</p>
    </article>
    <article class="bg-white rounded-3xl p-6 shadow-soft border border-mint-100">
      <span class="w-12 h-12 rounded-2xl bg-mint-100 text-brand-dark grid place-items-center"><svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M7 3h8l4 4v14H7z"/><path d="M11 12h4M13 10v4"/></svg></span>
      <h3 class="mt-4 font-extrabold text-lg">Expedientes clínicos</h3>
      <p class="mt-2 text-sm text-ink-soft leading-relaxed">Peso, temperatura, diagnóstico y tratamiento de cada visita en un historial claro.</p>
    </article>
    <article class="bg-white rounded-3xl p-6 shadow-soft border border-mint-100">
      <span class="w-12 h-12 rounded-2xl bg-mint-100 text-brand-dark grid place-items-center"><svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 8l9-5 9 5-9 5z"/><path d="M3 8v8l9 5 9-5V8"/></svg></span>
      <h3 class="mt-4 font-extrabold text-lg">Dueños y mascotas</h3>
      <p class="mt-2 text-sm text-ink-soft leading-relaxed">Registra a cada dueño con sus mascotas y consulta la ficha completa de cada una.</p>
    </article>
    <article class="bg-white rounded-3xl p-6 shadow-soft border border-mint-100">
      <span class="w-12 h-12 rounded-2xl bg-mint-100 text-brand-dark grid place-items-center"><svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span>
      <h3 class="mt-4 font-extrabold text-lg">Roles y permisos</h3>
      <p class="mt-2 text-sm text-ink-soft leading-relaxed">Cada persona ve y edita solo lo que le corresponde según su puesto.</p>
    </article>
  </div>
</section>

<!-- BENEFICIOS -->
<section id="beneficios" class="bg-brand-deep text-white">
  <div class="max-w-6xl mx-auto px-5 py-16 md:py-20 grid md:grid-cols-2 gap-10 items-center">
    <div>
      <h2 class="text-3xl md:text-4xl font-extrabold leading-tight">Menos tiempo en el escritorio, más tiempo con los pacientes</h2>
      <button data-open-login class="mt-8 bg-white text-brand-deep hover:bg-mint-100 font-bold px-8 py-3.5 rounded-full transition-colors">Iniciar sesión</button>
    </div>
    <ul class="space-y-4">
      <li class="flex gap-3"><span class="mt-1 w-6 h-6 rounded-full bg-brand grid place-items-center shrink-0"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span><p><strong>Información centralizada.</strong> Dueños, mascotas, citas e historiales conectados entre sí.</p></li>
      <li class="flex gap-3"><span class="mt-1 w-6 h-6 rounded-full bg-brand grid place-items-center shrink-0"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span><p><strong>Datos protegidos.</strong> Los permisos los aplica el servidor de base de datos, no solo la pantalla.</p></li>
      <li class="flex gap-3"><span class="mt-1 w-6 h-6 rounded-full bg-brand grid place-items-center shrink-0"><svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12l5 5 9-10"/></svg></span><p><strong>Alertas útiles.</strong> Detecta mascotas con fiebre o con peso por encima del promedio.</p></li>
    </ul>
  </div>
</section>
</main>

<footer class="bg-white border-t border-mint-100">
  <div class="max-w-6xl mx-auto px-5 py-8 text-sm text-ink-soft flex flex-col sm:flex-row justify-between gap-2">
    <p class="font-bold text-brand-deep">VetControl</p>
    <p>© 2026 VetControl. Gestión para clínicas veterinarias.</p>
  </div>
</footer>

<!-- MODAL LOGIN -->
<div id="loginModal" class="hidden fixed inset-0 z-50 bg-brand-deep/60 backdrop-blur-sm p-4 overflow-y-auto" role="dialog" aria-modal="true" aria-labelledby="loginTitle">
  <div class="min-h-full grid place-items-center">
    <div class="modal-card relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-7 sm:p-8">
      <button id="closeLogin" class="absolute top-4 right-4 p-2 rounded-full text-ink-soft hover:bg-mint-100" aria-label="Cerrar">
        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
      </button>
      <div class="w-12 h-12 rounded-2xl bg-brand grid place-items-center text-white">
        <svg viewBox="0 0 24 24" class="w-7 h-7" fill="currentColor" aria-hidden="true"><ellipse cx="5.5" cy="10" rx="2" ry="2.6"/><ellipse cx="9.5" cy="5.5" rx="2" ry="2.6"/><ellipse cx="14.5" cy="5.5" rx="2" ry="2.6"/><ellipse cx="18.5" cy="10" rx="2" ry="2.6"/><path d="M12 11c-3 0-6 3.2-6 6 0 1.8 1.4 3 3 3 1.2 0 2-.6 3-.6s1.8.6 3 .6c1.6 0 3-1.2 3-3 0-2.8-3-6-6-6z"/></svg>
      </div>
      <h2 id="loginTitle" class="mt-4 text-2xl font-extrabold text-brand-deep">Inicia sesión en VetControl</h2>
      <p class="mt-1 text-sm text-ink-soft">Elige tu perfil e ingresa tus credenciales.</p>

      <?php if (isset($_GET['error'])): ?>
  <div class="mb-4 text-sm font-semibold rounded-xl px-4 py-3 bg-red-50 text-red-700" role="alert">
    <?= $_GET['error'] === 'campos_vacios' ? 'Escribe tu usuario y tu contraseña.' : 'Usuario o contraseña incorrectos.' ?>
  </div>
<?php endif; ?>

      <form id="loginForm" action="login_process.php" method="POST" class="mt-5 space-y-4" novalidate>
        <div>
          <label for="user" class="block text-sm font-bold mb-1.5">Usuario</label>
          <input id="user" name="user" type="text" autocomplete="username" required placeholder="Ej. dr_carlos" class="w-full rounded-xl border border-gray-300 px-4 py-3 focus:border-brand focus:ring-2 focus:ring-brand/30 outline-none">
        </div>
        <div>
          <label for="pass" class="block text-sm font-bold mb-1.5">Contraseña</label>
          <div class="relative">
            <input id="pass" name="pass" type="password" autocomplete="current-password" required placeholder="Tu contraseña" class="w-full rounded-xl border border-gray-300 pl-4 pr-20 py-3 focus:border-brand focus:ring-2 focus:ring-brand/30 outline-none">
            <button type="button" id="togglePass" class="absolute right-2 top-1/2 -translate-y-1/2 text-sm font-bold text-brand-dark px-3 py-1.5 rounded-lg hover:bg-mint-100">Mostrar</button>
          </div>
        </div>
        <p id="formMsg" class="hidden text-sm font-semibold rounded-xl px-4 py-3" role="alert"></p>
        <button type="submit" class="w-full bg-brand hover:bg-brand-dark text-white font-bold text-lg py-3.5 rounded-full shadow-soft transition-colors">Iniciar sesión</button>
      </form>
      <p class="mt-4 text-center text-xs text-ink-soft">¿Olvidaste tu acceso? Contacta al administrador de tu clínica.</p>
    </div>
  </div>
</div>

<script>
  const $ = (s) => document.querySelector(s);
  const modal = $('#loginModal'), menu = $('#mobileMenu'), menuBtn = $('#menuBtn');
  const msg = $('#formMsg');
  let lastFocus = null;

  // Menú móvil
  menuBtn.addEventListener('click', () => {
    const open = menu.classList.toggle('hidden') === false;
    menuBtn.setAttribute('aria-expanded', open);
  });
  menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => { menu.classList.add('hidden'); menuBtn.setAttribute('aria-expanded', 'false'); }));

  // Modal de login
  function openLogin() {
    lastFocus = document.activeElement;
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
    setTimeout(() => $('#user').focus(), 50);
  }
  function closeLogin() {
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
    if (lastFocus) lastFocus.focus();
  }
  document.querySelectorAll('[data-open-login]').forEach(b => b.addEventListener('click', openLogin));
  $('#closeLogin').addEventListener('click', closeLogin);
  modal.addEventListener('mousedown', (e) => { if (e.target === modal || e.target === modal.firstElementChild) closeLogin(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeLogin(); });

  // Mostrar / ocultar contraseña
  $('#togglePass').addEventListener('click', (e) => {
    const p = $('#pass'), show = p.type === 'password';
    p.type = show ? 'text' : 'password';
    e.target.textContent = show ? 'Ocultar' : 'Mostrar';
  });

  // Envío real hacia login_process.php
  $('#loginForm').addEventListener('submit', (e) => {
    const user = $('#user').value.trim(), pass = $('#pass').value;
    if (!user || !pass) {
      e.preventDefault(); // Solo frena si está vacío
      msg.classList.remove('hidden');
      msg.className = 'text-sm font-semibold rounded-xl px-4 py-3 bg-red-50 text-red-700';
      msg.textContent = 'Escribe tu usuario y tu contraseña para continuar.';
    }
    // Si hay datos, deja que el formulario viaje de forma natural a login_process.php por POST
  });
  <?php if (isset($_GET['error'])): ?>openLogin();<?php endif; ?>
</script>
</body>
</html>
