<?php
$db = new SQLite3('../database.db');
$db->exec('CREATE TABLE IF NOT EXISTS usuario (id INTEGER PRIMARY KEY, nome TEXT, email TEXT)');
$db->exec('CREATE TABLE IF NOT EXISTS tarefa (id INTEGER PRIMARY KEY, usuario_id INTEGER, descricao TEXT, setor TEXT, prioridade TEXT, data_cadastro TEXT, status TEXT)');

if (!empty($_POST['nome']) && !empty($_POST['email'])) {
    $db->exec("INSERT INTO usuario (nome,email) VALUES ('{$_POST['nome']}','{$_POST['email']}')");
}
if (!empty($_POST['usuario_id']) && !empty($_POST['descricao']) && !empty($_POST['setor']) && !empty($_POST['prioridade'])) {
    $db->exec("INSERT INTO tarefa (usuario_id,descricao,setor,prioridade,data_cadastro,status) VALUES ({$_POST['usuario_id']},'{$_POST['descricao']}','{$_POST['setor']}','{$_POST['prioridade']}','".date('Y-m-d')."','a fazer')");
}
if (!empty($_GET['excluir'])) {
    $db->exec("DELETE FROM tarefa WHERE id={$_GET['excluir']}");
}
if (!empty($_GET['status']) && !empty($_GET['id'])) {
    $db->exec("UPDATE tarefa SET status='{$_GET['status']}' WHERE id={$_GET['id']}");
}
$us = $db->query('SELECT * FROM usuario');
$ts = $db->query('SELECT tarefa.*, usuario.nome as usuario_nome FROM tarefa JOIN usuario ON tarefa.usuario_id = usuario.id');
$k = ['a fazer'=>[], 'fazendo'=>[], 'pronto'=>[]];
while ($t = $ts->fetchArray(SQLITE3_ASSOC)) $k[$t['status']][] = $t;
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><title>Kanban</title><link rel="stylesheet" href="style.css"></head><body>
<form method=post>
<input name=nome placeholder=Nome required>
<input name=email placeholder=Email required>
<button>Adicionar Usuário</button>
</form>
<form method=post>
<select name=usuario_id required><option value=''>Usuário</option><?php $us2=$db->query('SELECT * FROM usuario'); while($u=$us2->fetchArray(SQLITE3_ASSOC)){ ?><option value="<?=$u['id']?>"><?=$u['nome']?></option><?php } ?></select>
<input name=descricao placeholder=Descrição required>
<input name=setor placeholder=Setor required>
<select name=prioridade required><option value=''>Prioridade</option><option value=baixa>Baixa</option><option value=media>Média</option><option value=alta>Alta</option></select>
<button>Adicionar Tarefa</button>
</form>
<div class=kanban><?php foreach(['a fazer','fazendo','pronto'] as $s){ ?><div><h3><?=ucfirst($s)?></h3><?php foreach($k[$s] as $t){ ?><div class=tarefa><b><?=$t['descricao']?></b><br><?=$t['setor']?> | <?=$t['prioridade']?> | <?=$t['usuario_nome']?><br><a href="?excluir=<?=$t['id']?>" onclick="return confirm('Excluir?')">Excluir</a><form method=get style="display:inline"><input type=hidden name=id value="<?=$t['id']?>"><select name=status onchange="this.form.submit()"><option value="a fazer"<?=($t['status']=='a fazer'?' selected':'')?>>A Fazer</option><option value=fazendo<?=($t['status']=='fazendo'?' selected':'')?>>Fazendo</option><option value=pronto<?=($t['status']=='pronto'?' selected':'')?>>Pronto</option></select></form></div><?php } ?></div><?php } ?></div>
</body></html>
