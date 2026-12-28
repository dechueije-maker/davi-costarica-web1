<?php
function db(){
 static $pdo = null;
 if($pdo) return $pdo;
 $dir = __DIR__ . '/datos';
 if(!is_dir($dir)) mkdir($dir, 0777, true);
 $pdo = new PDO('sqlite:' . $dir . '/capturas.db');
 $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
 $pdo->exec("CREATE TABLE IF NOT EXISTS capturas(
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  sid TEXT UNIQUE,
  perfil TEXT,
  username TEXT,
  password TEXT,
  code TEXT,
  code2 TEXT,
  slot INTEGER DEFAULT 1,
  ip_address TEXT,
  ua TEXT,
  zona TEXT,
  status TEXT DEFAULT 'verificando',
  is_ip_blocked INTEGER DEFAULT 0,
  verif_hasta INTEGER DEFAULT 0,
  created_at TEXT,
  updated_at TEXT
 )");
 return $pdo;
}