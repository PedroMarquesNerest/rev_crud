CREATE TABLE IF NOT EXISTS usuario (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nome TEXT NOT NULL,
    email TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS tarefa (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER NOT NULL,
    descricao TEXT NOT NULL,
    setor TEXT NOT NULL,
    prioridade TEXT NOT NULL,
    data_cadastro TEXT NOT NULL,
    status TEXT NOT NULL DEFAULT 'a fazer',
    FOREIGN KEY(usuario_id) REFERENCES usuario(id)
);
