<?php
// Sirve y guarda las fotos de las mascotas (se guardan en la base de datos: mascota_foto)
session_start();
if (!isset($_SESSION['usuario'], $_SESSION['password'])) { http_response_code(403); exit(); }
$usuario = $_SESSION['usuario'];
$clave   = $_SESSION['password'];
$csrf    = $_SESSION['csrf'] ?? '';
session_write_close();   // no bloquear otras peticiones mientras se cargan varias fotos

$BD     = getenv('DB_NAME') ?: 'railway';
$host   = getenv('DB_HOST') ?: 'shortline.proxy.rlwy.net';
$puerto = getenv('DB_PORT') ?: 25335;

function responder($ok, $error = null) {
  header('Content-Type: application/json; charset=utf-8');
  echo json_encode(['ok' => $ok, 'error' => $error]);
  exit();
}

try {
  $db = new PDO("mysql:host={$host};port={$puerto};dbname={$BD};charset=utf8mb4", $usuario, $clave,
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) { http_response_code(500); exit(); }

$id = (int)($_POST['id'] ?? $_GET['id'] ?? 0);

/* ---------- Ver la foto ---------- */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  try {
    $st = $db->prepare("SELECT tipo_mime, datos FROM mascota_foto WHERE IdMascota = ?");
    $st->execute([$id]);
    $f = $st->fetch(PDO::FETCH_ASSOC);
  } catch (PDOException $e) { $f = false; }
  if (!$f) { http_response_code(404); exit(); }
  header('Content-Type: ' . $f['tipo_mime']);
  header('X-Content-Type-Options: nosniff');
  header('Cache-Control: private, max-age=604800');   // la dirección lleva ?v=..., así que se renueva sola al cambiar la foto
  header('Content-Length: ' . strlen($f['datos']));
  echo $f['datos'];
  exit();
}

/* ---------- Subir o quitar ---------- */
if (!hash_equals($csrf, $_POST['csrf'] ?? '')) responder(false, 'La sesión expiró. Recarga la página e inténtalo de nuevo.');
if ($id < 1) responder(false, 'Mascota no válida.');

try {
  if (($_POST['accion'] ?? 'subir') === 'quitar') {
    $db->prepare("DELETE FROM mascota_foto WHERE IdMascota = ?")->execute([$id]);
    responder(true);
  }
  $f = $_FILES['foto'] ?? null;
  if (!$f || $f['error'] !== UPLOAD_ERR_OK) responder(false, 'No se recibió la imagen.');
  if ($f['size'] > 1000000) responder(false, 'La imagen es demasiado grande.');
  $bin = file_get_contents($f['tmp_name']);
  $info = @getimagesizefromstring($bin);
  if (!$info || $info[2] !== IMAGETYPE_JPEG) responder(false, 'Formato no válido. Usa una foto JPG o PNG.');

  $db->beginTransaction();
  $db->prepare("DELETE FROM mascota_foto WHERE IdMascota = ?")->execute([$id]);
  $st = $db->prepare("INSERT INTO mascota_foto (IdMascota, tipo_mime, datos) VALUES (?, 'image/jpeg', ?)");
  $st->bindValue(1, $id, PDO::PARAM_INT);
  $st->bindValue(2, $bin, PDO::PARAM_LOB);
  $st->execute();
  $db->commit();
  responder(true);
} catch (PDOException $e) {
  if ($db->inTransaction()) $db->rollBack();
  $c = $e->errorInfo[1] ?? 0;
  responder(false, in_array($c, [1142, 1143, 1044, 1370]) ? 'Tu perfil no tiene permiso para cambiar fotos.' : 'No se pudo guardar la foto.');
}
