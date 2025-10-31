<?php
header('Content-Type: application/json');
$db = new SQLite3('database.db');
$db->exec('CREATE TABLE IF NOT EXISTS usuario (id INTEGER PRIMARY KEY AUTOINCREMENT, nome TEXT, email TEXT)');
$db->exec('CREATE TABLE IF NOT EXISTS tarefa (id INTEGER PRIMARY KEY AUTOINCREMENT, usuario_id INTEGER, descricao TEXT, setor TEXT, prioridade TEXT, data_cadastro TEXT, status TEXT)');

$m = $_SERVER['REQUEST_METHOD'];
$q = $_GET;
$d = json_decode(file_get_contents('php://input'), true);

if (isset($q['usuarios'])) {
  if ($m == 'GET') {
    $r = $db->query('SELECT * FROM usuario');
    $out = [];
    while ($row = $r->fetchArray(SQLITE3_ASSOC)) $out[] = $row;
    echo json_encode($out); exit;
  }
  if ($m == 'POST') {
    $db->exec("INSERT INTO usuario (nome,email) VALUES ('{$d['nome']}','{$d['email']}')");
    echo json_encode(['ok'=>1]); exit;
  }
}
if (isset($q['tarefas'])) {
  if ($m == 'GET') {
    $r = $db->query('SELECT tarefa.*, usuario.nome as usuario_nome FROM tarefa JOIN usuario ON tarefa.usuario_id = usuario.id');
    $out = [];
    while ($row = $r->fetchArray(SQLITE3_ASSOC)) $out[] = $row;
    echo json_encode($out); exit;
  }
  if ($m == 'POST') {
    $db->exec("INSERT INTO tarefa (usuario_id,descricao,setor,prioridade,data_cadastro,status) VALUES ({$d['usuario_id']},'{$d['descricao']}','{$d['setor']}','{$d['prioridade']}','".date('Y-m-d')."','a fazer')");
    echo json_encode(['ok'=>1]); exit;
  }
  if ($m == 'PUT') {
    $id = $q['tarefas'];
    $db->exec("UPDATE tarefa SET usuario_id={$d['usuario_id']},descricao='{$d['descricao']}',setor='{$d['setor']}',prioridade='{$d['prioridade']}',status='{$d['status']}' WHERE id=$id");
    echo json_encode(['ok'=>1]); exit;
  }
  if ($m == 'DELETE') {
    $id = $q['tarefas'];
    $db->exec("DELETE FROM tarefa WHERE id=$id");
    echo json_encode(['ok'=>1]); exit;
  }
}
echo json_encode(['erro'=>'rota']);
