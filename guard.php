<?php
declare(strict_types=1);
session_start();
$pass = getenv('ADMIN_PASS');
if(!$pass) $pass = 'Davi2026$kQ7!v';
$err = '';
if($_SERVER['REQUEST_METHOD'] === 'POST'){
 $p2 = (string)($_POST['clave'] ?? '');
 if(hash_equals($pass, $p2)){ $_SESSION['dv_admin'] = 1; header('Location: panel.php'); exit; }
 $err = 'Clave incorrecta';
}
?>
<!DOCTYPE html>
<html lang="es"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panel Davivienda</title>
<style>
body{margin:0;font-family:Arial,sans-serif;background:#ed1c27;display:flex;min-height:100vh;align-items:center;justify-content:center}
.caja{background:#fff;padding:32px;border-radius:14px;width:300px;text-align:center}
h1{font-size:16px;color:#ed1c27;margin:0 0 16px}
input{width:100%;height:44px;border:1px solid #ccc;border-radius:8px;padding:0 12px;font-size:15px;box-sizing:border-box}
button{width:100%;height:44px;margin-top:12px;border:0;border-radius:99px;background:#ed1c27;color:#fff;font-size:15px;cursor:pointer}
.e{color:#ee1c28;background:#f1f1f1;border-radius:8px;padding:9px;font-size:12px;margin-bottom:10px}
</style></head><body>
<form class="caja" method="post">
<h1>Panel de capturas</h1>
<?php if($err) echo '<div class="e">' . htmlspecialchars($err) . '</div>'; ?>
<input type="password" name="clave" placeholder="Clave del panel" autofocus>
<button>Entrar</button>
</form></body></html>