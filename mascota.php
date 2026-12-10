<?php
session_start();
date_default_timezone_set('America/Mexico_City');
if (!isset($_SESSION['usuario'], $_SESSION['password'])) { header("Location: index.php"); exit(); }
$usuario = $_SESSION['usuario'];
$_SESSION['csrf'] = $_SESSION['csrf'] ?? bin2hex(random_bytes(16));

// Misma conexión que panel.php (se pueden definir como variables de entorno en Railway)
$BD     = getenv('DB_NAME') ?: 'railway';
$host   = getenv('DB_HOST') ?: 'shortline.proxy.rlwy.net';
$puerto = getenv('DB_PORT') ?: 25335;

function h($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function recorta($s, $n) { $s = trim((string)$s); return function_exists('mb_substr') ? mb_substr($s, 0, $n) : substr($s, 0, $n); }
function fmtFecha($v) {
  if (!preg_match('/^(\d{4})-(\d{2})-(\d{2}) (\d{2}):(\d{2})/', (string)$v, $m) || (int)$m[2] < 1) return (string)$v;
  $meses = ['ene','feb','mar','abr','may','jun','jul','ago','sep','oct','nov','dic'];
  $hh = (int)$m[4];
  return (int)$m[3] . ' ' . $meses[(int)$m[2] - 1] . ' ' . $m[1] . ', ' . ($hh % 12 ?: 12) . ':' . $m[5] . ' ' . ($hh >= 12 ? 'p. m.' : 'a. m.');
}
function edad($f) {
  if (!$f) return null;
  try {
    $i = (new DateTime($f))->diff(new DateTime('today'));
    if ($i->y >= 1) return $i->y . ($i->y == 1 ? ' año' : ' años');
    if ($i->m >= 1) return $i->m . ($i->m == 1 ? ' mes' : ' meses');
    return $i->d . ' días';
  } catch (Exception $e) { return null; }
}
function uno($db, $sql, $params) {
  try { $s = $db->prepare($sql); $s->execute($params); return $s->fetch(PDO::FETCH_ASSOC) ?: null; }
  catch (PDOException $e) { return null; }
}
function varias($db, $sql, $params) {
  try { $s = $db->prepare($sql); $s->execute($params); return $s->fetchAll(PDO::FETCH_ASSOC); }
  catch (PDOException $e) { return []; }
}
function mensajeError(PDOException $e) {
  $c = $e->errorInfo[1] ?? 0;
  if (in_array($c, [1142, 1143, 1044, 1370, 1045])) return "Tu perfil no tiene permiso para esta operación.";
  return "No se pudo completar la operación: " . $e->getMessage();
}
function ilustracion($especie) {
  switch (strtolower(trim((string)$especie))) {
    case 'perro':
      return '<svg viewBox="0 0 64 64" class="w-16 h-16" aria-hidden="true"><path d="M14 22c-5-2-8 6-6 12 1 3 4 4 7 2z" fill="#047857"/><path d="M50 22c5-2 8 6 6 12-1 3-4 4-7 2z" fill="#047857"/><circle cx="32" cy="34" r="19" fill="#FDE7C2"/><circle cx="25" cy="31" r="2.4" fill="#1F2937"/><circle cx="39" cy="31" r="2.4" fill="#1F2937"/><ellipse cx="32" cy="40" rx="5" ry="3.6" fill="#1F2937"/><path d="M32 43v3M28 46c2 2 6 2 8 0" stroke="#1F2937" stroke-width="2" fill="none" stroke-linecap="round"/></svg>';
    case 'gato':
      return '<svg viewBox="0 0 64 64" class="w-16 h-16" aria-hidden="true"><path d="M12 28L14 8l14 10z" fill="#F59E0B"/><path d="M52 28L50 8L36 18z" fill="#F59E0B"/><circle cx="32" cy="36" r="19" fill="#FCD9A0"/><circle cx="25" cy="33" r="2.4" fill="#1F2937"/><circle cx="39" cy="33" r="2.4" fill="#1F2937"/><path d="M30 39h4l-2 3z" fill="#EC4899"/><path d="M32 42c-1 3-4 3-5 2M32 42c1 3 4 3 5 2" stroke="#1F2937" stroke-width="1.8" fill="none" stroke-linecap="round"/><path d="M10 37h10M10 42l10-2M54 37H44M54 42l-10-2" stroke="#1F2937" stroke-width="1.5" stroke-linecap="round"/></svg>';
    case 'ave':
      return '<svg viewBox="0 0 64 64" class="w-16 h-16" aria-hidden="true"><ellipse cx="30" cy="36" rx="19" ry="16" fill="#60A5FA"/><circle cx="44" cy="26" r="11" fill="#60A5FA"/><path d="M53 25l9 3-9 4z" fill="#F59E0B"/><circle cx="46" cy="23" r="2.2" fill="#1F2937"/><path d="M12 36c6-8 16-8 22 0-6 8-16 8-22 0z" fill="#3B82F6"/><path d="M26 50v8M34 50v8" stroke="#F59E0B" stroke-width="3" stroke-linecap="round"/></svg>';
    default:
      return '<svg viewBox="0 0 24 24" class="w-12 h-12 text-brand-dark" fill="currentColor" aria-hidden="true"><ellipse cx="5.5" cy="10" rx="2" ry="2.6"/><ellipse cx="9.5" cy="5.5" rx="2" ry="2.6"/><ellipse cx="14.5" cy="5.5" rx="2" ry="2.6"/><ellipse cx="18.5" cy="10" rx="2" ry="2.6"/><path d="M12 11c-3 0-6 3.2-6 6 0 1.8 1.4 3 3 3 1.2 0 2-.6 3-.6s1.8.6 3 .6c1.6 0 3-1.2 3-3 0-2.8-3-6-6-6z"/></svg>';
  }
}

/* ---------- Conexión con SU usuario ---------- */
try {
  $db = new PDO("mysql:host={$host};port={$puerto};dbname={$BD};charset=utf8mb4", $usuario, $_SESSION['password'],
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) { session_destroy(); header("Location: index.php?error=credenciales_incorrectas"); exit(); }

/* ---------- Rol (misma lógica que panel.php) ---------- */
$rolesValidos = ['rol_admin', 'rol_recepcion', 'rol_veterinario', 'rol_consulta'];
$rolBD = '';
try {
  $crudo = (string)$db->query("SELECT CURRENT_ROLE()")->fetchColumn();
  foreach (explode(',', $crudo) as $r) {
    $r = trim(preg_replace('/@.*$/', '', trim($r)), " `'\"");
    if (in_array($r, $rolesValidos, true)) { $rolBD = $r; break; }
  }
} catch (PDOException $e) { $rolBD = ''; }
if ($rolBD === '') {
  $porUsuario = ['root' => 'rol_admin', 'ana_admin' => 'rol_admin', 'laura_recepcion' => 'rol_recepcion',
                 'dr_carlos' => 'rol_veterinario', 'anette_consulta' => 'rol_consulta'];
  $rolBD = $porUsuario[$usuario] ?? '';
}
// Recepción ve el aviso en la tarjeta, pero no la ficha clínica
$puedeVer = in_array($rolBD, ['rol_admin', 'rol_veterinario', 'rol_consulta'], true);
$puedeEscribir = in_array($rolBD, ['rol_admin', 'rol_veterinario'], true);
if (!$puedeVer) { header("Location: panel.php"); exit(); }

/* ---------- Mascota ---------- */
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$m = uno($db, "SELECT m.*, d.nombre AS dueno, d.telefono AS dueno_tel, UNIX_TIMESTAMP(f.actualizado) AS foto_v
               FROM mascota m LEFT JOIN `dueño` d ON d.IdDueño = m.IdDueño
               LEFT JOIN mascota_foto f ON f.IdMascota = m.IdMascota WHERE m.IdMascota = ?", [$id])
  ?: uno($db, "SELECT m.*, d.nombre AS dueno, d.telefono AS dueno_tel
               FROM mascota m LEFT JOIN `dueño` d ON d.IdDueño = m.IdDueño WHERE m.IdMascota = ?", [$id]);
if (!$m) { header("Location: panel.php?t=mascota"); exit(); }
$enClinica = (($m['estatus'] ?? 'Alta') === 'En clínica');

$TIPOS = ['Vacuna', 'Desparasitación', 'Tratamiento', 'Baño y estética', 'Cirugía', 'Otro'];

/* ---------- Acciones ---------- */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $tabDestino = 'estado';
  try {
    if (!$puedeEscribir) throw new Exception("Tu perfil no tiene permiso para esta operación.");
    if (!hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) throw new Exception("La sesión del formulario expiró. Vuelve a intentarlo.");
    $accion = $_POST['accion'] ?? '';
    $ahora = date('Y-m-d H:i:s');

    if ($accion === 'toma') {
      if (!$enClinica) throw new Exception("La mascota no está en clínica. Ingrésala primero.");
      $peso = str_replace(',', '.', trim($_POST['peso'] ?? ''));
      $temp = str_replace(',', '.', trim($_POST['temperatura'] ?? ''));
      if ($peso === '' && $temp === '') throw new Exception("Escribe al menos el peso o la temperatura.");
      if ($peso !== '' && (!is_numeric($peso) || $peso <= 0 || $peso > 999)) throw new Exception("El peso no es válido.");
      if ($temp !== '' && (!is_numeric($temp) || $temp < 20 || $temp > 50)) throw new Exception("La temperatura no es válida.");
      $db->prepare("INSERT INTO toma_seguimiento (IdMascota, fecha_hora, peso_kg, temperatura_c, observaciones, registrado_por) VALUES (?,?,?,?,?,?)")
         ->execute([$id, $ahora, $peso === '' ? null : round((float)$peso, 2), $temp === '' ? null : round((float)$temp, 1),
                    recorta($_POST['observaciones'] ?? '', 300) ?: null, $usuario]);
      $_SESSION['flash'] = ['ok', 'Toma registrada.'];

    } elseif ($accion === 'ingresar' || $accion === 'alta') {
      $nuevo = ($accion === 'ingresar') ? 'En clínica' : 'Alta';
      if ($enClinica === ($accion === 'ingresar')) throw new Exception($accion === 'ingresar' ? "La mascota ya está en clínica." : "La mascota no está en clínica.");
      $db->beginTransaction();
      $db->prepare("UPDATE mascota SET estatus = ? WHERE IdMascota = ?")->execute([$nuevo, $id]);
      $db->prepare("INSERT INTO kardex_evento (IdMascota, fecha_hora, tipo, notas, registrado_por) VALUES (?,?,?,?,?)")
         ->execute([$id, $ahora, $accion === 'ingresar' ? 'Ingreso a clínica' : 'Alta médica', recorta($_POST['notas'] ?? '', 300) ?: null, $usuario]);
      $db->commit();
      $_SESSION['flash'] = ['ok', $accion === 'ingresar' ? 'Mascota ingresada a la clínica.' : 'Alta registrada.'];

    } elseif ($accion === 'evento') {
      $tabDestino = 'kardex';
      $tipo = $_POST['tipo'] ?? '';
      if (!in_array($tipo, $TIPOS, true)) throw new Exception("Elige un tipo de evento.");
      $notas = recorta($_POST['notas'] ?? '', 300);
      if ($tipo === 'Otro' && $notas === '') throw new Exception("Describe el evento en las notas.");
      $f = $_POST['fecha'] ?? '';
      $fecha = preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $f) ? str_replace('T', ' ', $f) . ':00' : $ahora;
      $db->prepare("INSERT INTO kardex_evento (IdMascota, fecha_hora, tipo, notas, registrado_por) VALUES (?,?,?,?,?)")
         ->execute([$id, $fecha, $tipo, $notas ?: null, $usuario]);
      $_SESSION['flash'] = ['ok', 'Evento agregado al kárdex.'];
    }
  } catch (PDOException $e) { if ($db->inTransaction()) $db->rollBack(); $_SESSION['flash'] = ['err', mensajeError($e)]; }
  catch (Exception $e)      { if ($db->inTransaction()) $db->rollBack(); $_SESSION['flash'] = ['err', $e->getMessage()]; }
  header("Location: mascota.php?id=$id&tab=$tabDestino"); exit();
}

$flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$tab = (($_GET['tab'] ?? '') === 'kardex') ? 'kardex' : 'estado';

/* ---------- Datos de la pantalla ---------- */
// Último valor: se toma de las tomas de seguimiento o de las consultas del historial, lo que sea más reciente
$ultTemp = uno($db, "SELECT v, f FROM (
    SELECT temperatura_c AS v, fecha_hora AS f FROM toma_seguimiento WHERE IdMascota = ? AND temperatura_c IS NOT NULL
    UNION ALL
    SELECT temperatura_c, fecha_atencion FROM historial_tratamiento WHERE IdMascota = ? AND temperatura_c IS NOT NULL
  ) t ORDER BY f DESC LIMIT 1", [$id, $id]);
$ultPeso = uno($db, "SELECT v, f FROM (
    SELECT peso_kg AS v, fecha_hora AS f FROM toma_seguimiento WHERE IdMascota = ? AND peso_kg IS NOT NULL
    UNION ALL
    SELECT peso_kg, fecha_atencion FROM historial_tratamiento WHERE IdMascota = ? AND peso_kg IS NOT NULL
  ) t ORDER BY f DESC LIMIT 1", [$id, $id]);
$rango = uno($db, "SELECT temp_min, temp_max FROM temperatura_referencia WHERE especie = ?", [$m['especie']]);
function estadoTemp($v, $rango) {
  if (!$rango || $v === null) return null;
  $v = (float)$v;
  if ($v > (float)$rango['temp_max']) return ['Fiebre', '#FEE2E2', '#B91C1C'];
  if ($v < (float)$rango['temp_min']) return ['Hipotermia', '#DBEAFE', '#1E40AF'];
  return ['Dentro del rango', '#DCFCEB', '#047857'];
}
function insignia($e) {
  return $e ? ' <span class="rounded-full px-2.5 py-0.5 text-xs font-bold" style="background:' . $e[1] . ';color:' . $e[2] . '">' . $e[0] . '</span>' : '';
}
$tomas = varias($db, "SELECT * FROM toma_seguimiento WHERE IdMascota = ? ORDER BY fecha_hora DESC, IdToma DESC LIMIT 10", [$id]);
$desde = $enClinica ? uno($db, "SELECT fecha_hora FROM kardex_evento WHERE IdMascota = ? AND tipo = 'Ingreso a clínica' ORDER BY fecha_hora DESC, IdEvento DESC LIMIT 1", [$id]) : null;

$linea = [];
if ($tab === 'kardex') {
  // Eventos del kárdex + consultas del historial (solo lectura)
  $linea = varias($db, "SELECT fecha_hora AS f, tipo, notas AS detalle, registrado_por AS quien FROM kardex_evento WHERE IdMascota = ?
      UNION ALL
      SELECT fecha_atencion, 'Consulta', CONCAT('Diagnóstico: ', diagnostico_observaciones, '. Tratamiento: ', tratamiento), NULL FROM historial_tratamiento WHERE IdMascota = ?
      ORDER BY f DESC LIMIT 200", [$id, $id]);
  if (!$linea) $linea = varias($db, "SELECT fecha_hora AS f, tipo, notas AS detalle, registrado_por AS quien FROM kardex_evento WHERE IdMascota = ? ORDER BY fecha_hora DESC, IdEvento DESC LIMIT 200", [$id]);
}
$colorTipo = ['Vacuna' => ['#DCFCEB', '#047857'], 'Desparasitación' => ['#DBEAFE', '#1E40AF'], 'Tratamiento' => ['#EDE9FE', '#5B21B6'],
              'Baño y estética' => ['#FCE7F3', '#9D174D'], 'Cirugía' => ['#FEE2E2', '#991B1B'], 'Ingreso a clínica' => ['#FEF3C7', '#92400E'],
              'Alta médica' => ['#D1FAE5', '#065F46'], 'Consulta' => ['#CFFAFE', '#155E75'], 'Otro' => ['#E5E7EB', '#374151']];
$info = array_filter([$m['especie'], $m['raza']]);
$info2 = array_filter([$m['sexo'], edad($m['fecha_nacimiento'] ?? null), $m['color']]);
$campo = 'w-full rounded-xl border border-gray-300 px-3 py-2.5 focus:border-brand focus:ring-2 focus:ring-brand/30 outline-none';
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= h($m['nombre']) ?> | VetControl</title>
<link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.tailwindcss.com/3.4.17"></script>
<script>
tailwind.config = { theme: { extend: {
  fontFamily: { sans: ['Figtree', 'ui-sans-serif', 'system-ui', 'sans-serif'] },
  colors: { brand: { DEFAULT: '#10B981', dark: '#047857', deep: '#064E3B' },
            mint: { 50: '#F0FDF7', 100: '#DCFCEB', 200: '#BBF7D8' }, ink: { DEFAULT: '#1F2937', soft: '#4B5563' } },
  boxShadow: { soft: '0 10px 30px -12px rgba(6,78,59,.18)' } } } }
</script>
<style>:focus-visible{outline:3px solid #047857;outline-offset:2px}</style>
</head>
<body class="font-sans text-ink bg-mint-50 antialiased min-h-screen">

<header class="bg-white border-b border-mint-100">
  <div class="max-w-4xl mx-auto px-5 h-16 flex items-center justify-between">
    <a href="panel.php" class="font-extrabold text-xl text-brand-deep">VetControl</a>
    <a href="panel.php?t=mascota" class="text-sm font-bold border-2 border-brand text-brand-dark hover:bg-mint-100 rounded-full px-4 py-1.5">Volver a mascotas</a>
  </div>
</header>

<main class="max-w-4xl mx-auto px-5 py-8">
  <section class="bg-white rounded-3xl shadow-soft border border-mint-100 p-6 flex flex-wrap items-center gap-5">
    <div class="shrink-0 text-center">
      <div class="w-24 h-24 rounded-full bg-mint-100 grid place-items-center overflow-hidden mx-auto">
        <?php if (!empty($m['foto_v'])): ?>
          <img src="foto.php?id=<?= $id ?>&v=<?= (int)$m['foto_v'] ?>" alt="Foto de <?= h($m['nombre']) ?>" class="w-full h-full object-cover">
        <?php else: ?><?= ilustracion($m['especie']) ?><?php endif; ?>
      </div>
      <?php if ($puedeEscribir): ?>
        <label class="mt-2 inline-block text-xs font-bold text-brand-dark hover:underline cursor-pointer">Cambiar foto<input type="file" accept="image/*" class="sr-only" data-foto="<?= $id ?>"></label>
        <?php if (!empty($m['foto_v'])): ?><button type="button" id="quitarFoto" class="block mx-auto text-xs font-bold text-red-600 hover:underline">Quitar foto</button><?php endif; ?>
      <?php endif; ?>
    </div>
    <div class="min-w-0 flex-1">
      <h1 class="text-2xl md:text-3xl font-extrabold text-brand-deep"><?= h($m['nombre']) ?></h1>
      <p class="text-sm text-ink-soft"><?= h(implode(' · ', $info)) ?></p>
      <p class="text-sm text-ink-soft"><?= h(implode(' · ', $info2)) ?></p>
      <p class="text-sm text-ink-soft">Dueño: <?= h($m['dueno'] ?? '—') ?><?= !empty($m['dueno_tel']) ? ' · ' . h($m['dueno_tel']) : '' ?></p>
    </div>
    <?php if ($enClinica): ?><span class="text-sm font-bold bg-amber-100 text-amber-800 rounded-full px-4 py-1.5">● En clínica</span><?php endif; ?>
  </section>

  <div class="mt-6 flex gap-2 text-sm font-bold">
    <a href="?id=<?= $id ?>&tab=estado" class="px-5 py-2 rounded-full <?= $tab === 'estado' ? 'bg-brand text-white shadow-soft' : 'border-2 border-brand text-brand-dark hover:bg-mint-100' ?>">Hospitalización</a>
    <a href="?id=<?= $id ?>&tab=kardex" class="px-5 py-2 rounded-full <?= $tab === 'kardex' ? 'bg-brand text-white shadow-soft' : 'border-2 border-brand text-brand-dark hover:bg-mint-100' ?>">Kárdex</a>
  </div>

  <?php if ($flash): ?>
    <p class="mt-4 rounded-xl px-4 py-3 text-sm font-semibold <?= $flash[0] === 'ok' ? 'bg-mint-100 text-brand-deep' : 'bg-red-50 text-red-700' ?>" role="alert"><?= h($flash[1]) ?></p>
  <?php endif; ?>

<?php if ($tab === 'estado'): ?>
  <!-- Estado -->
  <section class="mt-5 bg-white rounded-3xl shadow-soft border border-mint-100 p-6">
    <?php if ($enClinica): ?>
      <p class="font-extrabold text-lg text-amber-800">En clínica<?= $desde ? ' desde el ' . h(fmtFecha($desde['fecha_hora'])) : '' ?></p>
      <?php if ($puedeEscribir): ?>
      <form method="post" class="mt-4 flex flex-wrap items-end gap-3" onsubmit="return confirm('¿Dar de alta a <?= h($m['nombre']) ?>?')">
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="accion" value="alta">
        <div class="flex-1 min-w-[12rem]"><label for="n1" class="block text-sm font-bold mb-1.5">Nota del alta (opcional)</label>
          <input id="n1" name="notas" maxlength="300" class="<?= $campo ?>" placeholder="Ej. Evolución favorable"></div>
        <button class="bg-brand hover:bg-brand-dark text-white font-bold px-6 py-2.5 rounded-full shadow-soft">Dar de alta</button>
      </form>
      <?php endif; ?>
    <?php else: ?>
      <p class="font-extrabold text-lg text-brand-deep">Sin hospitalización</p>
      <p class="text-sm text-ink-soft mt-1">Esta mascota no está internada en este momento.</p>
      <?php if ($puedeEscribir): ?>
      <form method="post" class="mt-4 flex flex-wrap items-end gap-3">
        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="accion" value="ingresar">
        <div class="flex-1 min-w-[12rem]"><label for="n2" class="block text-sm font-bold mb-1.5">Motivo del ingreso (opcional)</label>
          <input id="n2" name="notas" maxlength="300" class="<?= $campo ?>" placeholder="Ej. Observación por vómito"></div>
        <button class="bg-amber-500 hover:bg-amber-600 text-white font-bold px-6 py-2.5 rounded-full shadow-soft">Ingresar a clínica</button>
      </form>
      <?php endif; ?>
    <?php endif; ?>
  </section>

  <!-- Últimos signos vitales -->
  <div class="mt-5 grid sm:grid-cols-2 gap-5">
    <div class="bg-white rounded-3xl shadow-soft border border-mint-100 p-6">
      <p class="text-sm font-bold text-ink-soft">Última temperatura registrada</p>
      <p class="mt-1 text-3xl font-extrabold"><?= $ultTemp ? number_format((float)$ultTemp['v'], 1) . ' °C' : '—' ?></p>
      <p class="text-xs text-ink-soft mt-1"><?= $ultTemp ? h(fmtFecha($ultTemp['f'])) : 'Sin registros' ?><?= $ultTemp ? insignia(estadoTemp($ultTemp['v'], $rango)) : '' ?></p>
<?php if ($rango): ?><p class="text-xs text-ink-soft mt-1">Rango normal para <?= h($m['especie']) ?>: <?= h(number_format((float)$rango['temp_min'], 1)) ?> a <?= h(number_format((float)$rango['temp_max'], 1)) ?> °C</p><?php endif; ?>
    </div>
    <div class="bg-white rounded-3xl shadow-soft border border-mint-100 p-6">
      <p class="text-sm font-bold text-ink-soft">Último peso registrado</p>
      <p class="mt-1 text-3xl font-extrabold"><?= $ultPeso ? number_format((float)$ultPeso['v'], 2) . ' kg' : '—' ?></p>
      <p class="text-xs text-ink-soft mt-1"><?= $ultPeso ? h(fmtFecha($ultPeso['f'])) : 'Sin registros' ?></p>
    </div>
  </div>

  <?php if ($puedeEscribir && $enClinica): ?>
  <form method="post" class="mt-5 bg-white rounded-3xl shadow-soft border border-mint-100 p-6">
    <h2 class="font-extrabold text-lg text-brand-deep">Registrar toma</h2>
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="accion" value="toma">
    <div class="mt-4 grid sm:grid-cols-3 gap-4">
      <div><label for="t1" class="block text-sm font-bold mb-1.5">Temperatura (°C)</label><input id="t1" name="temperatura" type="number" step="0.1" min="20" max="50" class="<?= $campo ?>" placeholder="38.5"></div>
      <div><label for="t2" class="block text-sm font-bold mb-1.5">Peso (kg)</label><input id="t2" name="peso" type="number" step="0.01" min="0" class="<?= $campo ?>" placeholder="12.50"></div>
      <div><label for="t3" class="block text-sm font-bold mb-1.5">Observaciones</label><input id="t3" name="observaciones" maxlength="300" class="<?= $campo ?>"></div>
    </div>
    <button class="mt-4 bg-brand hover:bg-brand-dark text-white font-bold px-6 py-2.5 rounded-full shadow-soft">Guardar toma</button>
  </form>
  <?php endif; ?>

  <!-- Tomas recientes -->
  <div class="mt-5 bg-white rounded-3xl shadow-soft border border-mint-100 overflow-x-auto">
    <table class="w-full text-sm">
      <thead class="bg-mint-100 text-brand-deep text-left"><tr>
        <th class="px-4 py-3 font-bold">Fecha</th><th class="px-4 py-3 font-bold">Temperatura</th><th class="px-4 py-3 font-bold">Peso</th><th class="px-4 py-3 font-bold">Observaciones</th><th class="px-4 py-3 font-bold">Registró</th>
      </tr></thead>
      <tbody class="divide-y divide-mint-100">
        <?php foreach ($tomas as $t): ?>
        <tr class="hover:bg-mint-50">
          <td class="px-4 py-3 whitespace-nowrap"><?= h(fmtFecha($t['fecha_hora'])) ?></td>
          <td class="px-4 py-3"><?= $t['temperatura_c'] !== null ? h(number_format((float)$t['temperatura_c'], 1)) . ' °C' . insignia(estadoTemp($t['temperatura_c'], $rango)) : '—' ?></td>
          <td class="px-4 py-3"><?= $t['peso_kg'] !== null ? h(number_format((float)$t['peso_kg'], 2)) . ' kg' : '—' ?></td>
          <td class="px-4 py-3"><?= h($t['observaciones'] ?? '') ?></td>
          <td class="px-4 py-3 text-ink-soft"><?= h($t['registrado_por']) ?></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$tomas): ?><tr><td class="px-4 py-8 text-center text-ink-soft" colspan="5">Aún no hay tomas de seguimiento.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>

<?php else: ?>
  <!-- Kárdex -->
  <?php if ($puedeEscribir): ?>
  <form method="post" class="mt-5 bg-white rounded-3xl shadow-soft border border-mint-100 p-6">
    <h2 class="font-extrabold text-lg text-brand-deep">Agregar al kárdex</h2>
    <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="accion" value="evento">
    <div class="mt-4 grid sm:grid-cols-3 gap-4">
      <div><label for="k1" class="block text-sm font-bold mb-1.5">Tipo</label>
        <select id="k1" name="tipo" required class="<?= $campo ?> bg-white"><option value="">Elige un tipo…</option>
          <?php foreach ($TIPOS as $t): ?><option value="<?= h($t) ?>"><?= h($t) ?></option><?php endforeach; ?></select></div>
      <div><label for="k2" class="block text-sm font-bold mb-1.5">Fecha y hora</label>
        <input id="k2" name="fecha" type="datetime-local" value="<?= date('Y-m-d\TH:i') ?>" class="<?= $campo ?>"></div>
      <div><label for="k3" class="block text-sm font-bold mb-1.5">Notas</label><input id="k3" name="notas" maxlength="300" class="<?= $campo ?>" placeholder="Ej. Vacuna antirrábica"></div>
    </div>
    <button class="mt-4 bg-brand hover:bg-brand-dark text-white font-bold px-6 py-2.5 rounded-full shadow-soft">Agregar evento</button>
  </form>
  <?php endif; ?>

  <ul class="mt-6 space-y-3">
    <?php foreach ($linea as $e): $c = $colorTipo[$e['tipo']] ?? $colorTipo['Otro']; ?>
    <li class="flex gap-4">
      <span class="mt-5 w-3 h-3 rounded-full shrink-0" style="background:<?= $c[1] ?>"></span>
      <div class="flex-1 bg-white rounded-2xl border border-mint-100 shadow-soft p-4">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <span class="rounded-full px-3 py-1 text-xs font-bold" style="background:<?= $c[0] ?>;color:<?= $c[1] ?>"><?= h($e['tipo']) ?></span>
          <span class="text-xs text-ink-soft"><?= h(fmtFecha($e['f'])) ?></span>
        </div>
        <?php if (!empty($e['detalle'])): ?><p class="mt-2 text-sm"><?= h($e['detalle']) ?></p><?php endif; ?>
        <?php if (!empty($e['quien'])): ?><p class="mt-1 text-xs text-ink-soft">Registró: <?= h($e['quien']) ?></p><?php endif; ?>
      </div>
    </li>
    <?php endforeach; ?>
    <?php if (!$linea): ?><li class="text-sm text-ink-soft bg-white rounded-2xl border border-mint-100 p-4">Aún no hay eventos en el kárdex de esta mascota.</li><?php endif; ?>
  </ul>
<?php endif; ?>
</main>
<script>
const CSRF = <?= json_encode($_SESSION['csrf']) ?>;
async function subirFoto(id, archivo) {
  const img = await new Promise((ok, no) => { const i = new Image(); i.onload = () => ok(i); i.onerror = () => no(new Error('No se pudo leer la imagen. Prueba con una foto JPG o PNG.')); i.src = URL.createObjectURL(archivo); });
  const L = Math.min(img.width, img.height), S = 320, c = document.createElement('canvas'); c.width = c.height = S;
  c.getContext('2d').drawImage(img, (img.width - L) / 2, (img.height - L) / 2, L, L, 0, 0, S, S);
  const blob = await new Promise(r => c.toBlob(r, 'image/jpeg', 0.85));
  const fd = new FormData(); fd.append('csrf', CSRF); fd.append('id', id); fd.append('accion', 'subir'); fd.append('foto', blob, 'foto.jpg');
  const j = await (await fetch('foto.php', { method: 'POST', body: fd })).json();
  if (!j.ok) throw new Error(j.error || 'No se pudo subir la foto.');
}
document.querySelectorAll('[data-foto]').forEach(inp => inp.addEventListener('change', async () => {
  const f = inp.files[0]; if (!f) return;
  try { await subirFoto(inp.dataset.foto, f); location.reload(); }
  catch (e) { alert(e.message || 'No se pudo subir la foto.'); inp.value = ''; }
}));
document.getElementById('quitarFoto')?.addEventListener('click', async () => {
  if (!confirm('¿Quitar la foto de esta mascota?')) return;
  const fd = new FormData(); fd.append('csrf', CSRF); fd.append('id', <?= $id ?>); fd.append('accion', 'quitar');
  const j = await (await fetch('foto.php', { method: 'POST', body: fd })).json();
  if (j.ok) location.reload(); else alert(j.error || 'No se pudo quitar la foto.');
});
</script>
</body>
</html>
