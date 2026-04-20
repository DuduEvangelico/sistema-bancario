-- CRUD ( Create, Read, Update, Delete)
-- Create: Cadastrar.

INSERT INTO tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
VALUES
('Lucas Moura', 'lucas@gmail.com', '123456', '2025-10-21');

INSERT INTO tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
VALUES
('Rogerio Ceni', 'rogerio@gmail.com', 'liverpool', '2025-10-21');

INSERT INTO tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
VALUES
('Gabriela Nogueira', 'gabi@gmail.com', '310109', '2025-10-21');

INSERT INTO tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
VALUES
('Eduardo Evangelista', 'dudu@gmail.com', '230809', '2025-10-21');

INSERT INTO tb_usuario
(nome_usuario, email_usuario, senha_usuario, data_cadastro)
VALUES
('Cristiano Ronaldo','papaicris@gmail.com', '123456', '2025-10-21');

-- CATEGORÍAS:

-- LUCAS MOURA
INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Futebol', 20);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUE
('Material Esportivo', 20);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Viagens', 20);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Aluguel', 20);

-- ROGERIO CENI
INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Futebol', 21);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUE
('Material Esportivo', 21);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Produtos Higiénicos', 21);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Casa', 21);

-- GABI
INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Produtos Higiénicos', 22);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Roupas', 22);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Viagens', 22);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Aluguel', 22);

-- EDU
INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Roupas', 23);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Viagens', 23);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Futebol', 23);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUE
('Material Esportivo', 23);

-- PAPAI CRIS
INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Futebol', 24);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUE
('Material Esportivo', 24);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Viagens', 24);

INSERT INTO tb_categoria
(nome_categoria, id_usuario)
VALUES
('Aluguel', 24);


-- EMPRESAS:

-- LUCAS MOURA
INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('São Paulo', '43 99999-9999', 'Morumbi', 20);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Tottenham', '43 99999-9999', 'Inglaterra', 20);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('PSG', '43 99999-9999', 'Paris', 20);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('CBF', '43 99999-9999', 'Brasilia', 20);

-- ROGERIO CENI
INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('flamengo', '43 99999-9999', 'Rio de Janeiro', 21);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Bahia', '43 99999-9999', 'Bahia', 21);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Cruzeiro', '43 99999-9999', 'minas Gerais', 21);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('São Paulo', '43 99999-9999', 'Morumbi', 21);

-- GABI 
INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Leo&Leo', '43 99999-9999', 'Shopping Norte', 22);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Riachuelo', '43 99999-9999', 'Shopping Boulevard', 22);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Americanas', '43 99999-9999', 'Centro de Londrina', 22);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Agita', '43 99999-9999', 'Centro de Londrina', 22);

-- EDU
INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Decatlon', '43 99999-9999', 'Shopping Catuai', 23);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Sesc', '43 99999-9999', 'Saul Elkind', 23);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Agita', '43 99999-9999', 'Centro de Londrina', 23);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Camelô', '43 99999-9999', 'Saul Elkind', 23);

-- PAPAI CRIS
INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Sporting', '43 99999-9999', 'Portugal', 24);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Manchester United', '43 99999-9999', 'Inglaterra', 24);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Real Madrid', '43 99999-9999', 'Espanha', 24);

INSERT INTO tb_empresa
(nome_empresa, telefone_empresa, endereco_empresa, id_usuario)
VALUES
('Juventus', '43 99999-9999', 'Italia', 24);


-- CONTAS:

-- LUCAS MOURA
INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('Sicredi', '1122', '112233', 2000.10, 20);

INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('NuBank', '1122', '112233', 1400.50, 20);

-- ROGERIO CENI
INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('Banco do Brasil', '1122', '112233', 2300.70, 21);

INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('Santander', '1122', '112233', 300.20, 21);

-- GABI
INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('C6Yellow', '1122', '112233', 100.70, 22);

INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('NuBank', '1122', '112233', 50.60, 22);

-- EDU
INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('C6Yellow', '1122', '112233', 70.70, 23);

INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('Caixa', '1122', '112233', 200.30, 23);

-- PAPAI CRIS
INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('Sicredi', '1122', '112233', 4200.70, 24);

INSERT INTO tb_conta
(banco_conta, agencia_conta, numero_conta, saldo_conta, id_usuario)
VALUES
('Santander', '1122', '112233', 6500.70, 24);


-- MOVIMENTO:

INSERT INTO tb_movimento
(tipo_movimento, data_movimento, valor_movimento, obs_movimento, id_empresa, id_conta, id_categoria, id_usuario)
VALUES
(1, '2023-09-24', 10000.20, NULL, 6, 5, 12, 16);