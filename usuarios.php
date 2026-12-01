<?php
session_start();
if (!isset($_SESSION['usuario'], $_SESSION['password'])) { header("Location: index.php"); exit(); }
$usuario = $_SESSION['usuario'];
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));
$BD = 'railway';
$host = 'shortline.proxy.rlwy.net';
$puerto = 25335;

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// Conexión a Railway
try {
  $db = new PDO("mysql:host=$host;port=$puerto;dbname=$BD;charset=utf8mb4", $usuario, $_SESSION['password'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) { header("Location: index.php?error=credenciales_incorrectas"); exit(); }

// Solo entra quien tenga el rol de administrador (o root / ana_admin en Railway)
$esAdmin = in_array($usuario, ['root', 'ana_admin'], true);
if (!$esAdmin) {
  try {
    if ($db->query("SELECT CURRENT_ROLE()")->fetchColumn() === 'rol_admin') $esAdmin = true;
  } catch (PDOException $e) { }
}
if (!$esAdmin) { header("Location: panel.php"); exit(); }

$roles = ['rol_recepcion' => 'Recepción', 'rol_veterinario' => 'Veterinario', 'rol_consulta' => 'Consulta'];

// Crear o eliminar
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  try {
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) throw new Exception("La sesión del formulario expiró. Vuelve a intentarlo.");
    $accion = $_POST['accion'] ?? '';
    if ($accion === 'crear') {
      $db->prepare("CALL crear_usuario(?, ?, ?)")
         ->execute([trim($_POST['usuario'] ?? ''), $_POST['clave'] ?? '', $_POST['rol'] ?? '']);
      $_SESSION['flash'] = ['ok', 'Usuario creado correctamente.'];
    } elseif ($accion === 'eliminar') {
      $db->prepare("CALL eliminar_usuario(?)")->execute([$_POST['usuario'] ?? '']);
      $_SESSION['flash'] = ['ok', 'Usuario eliminado.'];
    }
  } catch (PDOException $e) {
    $c = $e->errorInfo[1] ?? 0;
    if ($c == 1396)     $msg = "Ese nombre de usuario ya existe.";
    elseif ($c == 1644) $msg = $e->errorInfo[2];            // mensajes de validación del procedimiento
    else                $msg = "No se pudo completar la operación: " . $e->getMessage();
    $_SESSION['flash'] = ['err', $msg];
  } catch (Exception $e) { $_SESSION['flash'] = ['err', $e->getMessage()]; }
  header("Location: usuarios.php"); exit();
}

// Datos para la pantalla
$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$st = $db->query("CALL listar_usuarios()");
$lista = $st->fetchAll(PDO::FETCH_ASSOC);
$st->closeCursor();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Usuarios | VetControl</title>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = { theme: { extend: {
  fontFamily: { sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
  colors: { brand: { DEFAULT: '#10B981', dark: '#047857', deep: '#064E3B' },
            mint: { 50: '#F0FDF7', 100: '#DCFCEB', 200: '#BBF7D8' }, ink: { DEFAULT: '#1F2937', soft: '#4B5563' } },
  boxShadow: { soft: '0 10px 30px -12px rgba(6,78,59,.18)' } } } }
</script>
</head>
<body class="font-sans text-ink bg-mint-50 antialiased min-h-screen">

<header class="bg-white border-b border-mint-100">
  <div class="max-w-5xl mx-auto px-5 h-16 flex items-center justify-between">
    <a href="panel.php" class="font-extrabold text-xl text-brand-deep">VetControl</a>
    <a href="panel.php" class="text-sm font-bold border-2 border-brand text-brand-dark hover:bg-mint-100 rounded-full px-4 py-1.5">Volver al panel</a>
  </div>
</header>

<main class="max-w-5xl mx-auto px-5 py-8">
  <h1 class="text-2xl md:text-3xl font-extrabold text-brand-deep">Usuarios del sistema</h1>
  <p class="text-sm text-ink-soft mt-1">Crea y elimina al personal de recepción, veterinaria y consulta.</p>

  <?php if ($flash): ?>
    <p class="mt-4 rounded-xl px-4 py-3 text-sm font-semibold <?= $flash[0] === 'ok' ? 'bg-mint-100 text-brand-deep' : 'bg-red-50 text-red-700' ?>" role="alert"><?= h($flash[1]) ?></p>
  <?php endif; ?>

  <!-- Formulario -->
  <form method="post" class="mt-6 bg-white rounded-3xl shadow-soft border border-mint-100 p-6 grid md:grid-cols-4 gap-4 items-end">
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
    <input type="hidden" name="accion" value="crear">
    <div>
      <label for="u" class="block text-sm font-bold mb-1.5">Usuario</label>
      <input id="u" name="usuario" required pattern="[A-Za-z0-9_]{3,32}" title="De 3 a 32 letras, números o guion bajo" placeholder="ej. dra_sofia" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 focus:border-brand focus:ring-2 focus:ring-brand/30 outline-none">
    </div>
    <div>
      <label for="c" class="block text-sm font-bold mb-1.5">Contraseña</label>
      <input id="c" name="clave" type="password" required minlength="8" placeholder="Mínimo 8 caracteres" class="w-full rounded-xl border border-gray-300 px-3 py-2.5 focus:border-brand focus:ring-2 focus:ring-brand/30 outline-none">
    </div>
    <div>
      <label for="r" class="block text-sm font-bold mb-1.5">Rol</label>
      <select id="r" name="rol" required class="w-full rounded-xl border border-gray-300 px-3 py-2.5 bg-white focus:border-brand focus:ring-2 focus:ring-brand/30 outline-none">
        <?php foreach ($roles as $valor => $etiqueta): ?>
          <option value="<?= h($valor) ?>"><?= h($etiqueta) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button class="bg-brand hover:bg-brand-dark text-white font-bold py-2.5 rounded-full shadow-soft">Crear usuario</button>
  </form>

  <!-- Lista -->
  <div class="mt-6 bg-white rounded-3xl shadow-soft border border-mint-100 overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-mint-100 text-brand-deep text-left">
        <tr><th class="px-4 py-3 font-bold">Usuario</th><th class="px-4 py-3 font-bold">Rol</th><th class="px-4 py-3 font-bold">Acciones</th></tr>
      </thead>
      <tbody class="divide-y divide-mint-100">
        <?php foreach ($lista as $f): ?>
        <tr class="hover:bg-mint-50">
          <td class="px-4 py-3 font-semibold"><?= h($f['usuario']) ?></td>
          <td class="px-4 py-3"><?= h($roles[$f['rol']] ?? ($f['rol'] === 'rol_admin' ? 'Administrador' : $f['rol'])) ?></td>
          <td class="px-4 py-3">
            <?php if ($f['rol'] !== 'rol_admin'): ?>
            <form method="post" class="inline" onsubmit="return confirm('¿Eliminar a <?= h($f['usuario']) ?>?')">
              <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">
              <input type="hidden" name="accion" value="eliminar">
              <input type="hidden" name="usuario" value="<?= h($f['usuario']) ?>">
              <button class="font-bold text-red-600 hover:underline">Eliminar</button>
            </form>
            <?php else: ?><span class="text-gray-400">—</span><?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</main>
</body>
</html>