-- CRUD ( Create, Read, Update, Delete)
-- Delete: Excluir.

-- Esse comando de de excluir TODO o banco de dados!
DROP DATABASE db_exemplo;

-- Esse comando excluir uma ou várias tabelas do banco de dados!
DROP TABLE tb_exemplo;

DELETE FROM tb_usuario WHERE id_usuario = 1;

DELETE FROM tb_categoria WHERE id_categoria = 1;

DELETE FROM tb_movimento WHERE id_movimento IN (1, 2, 3, 4);