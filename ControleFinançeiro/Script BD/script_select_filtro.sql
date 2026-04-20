-- Video aula 

SELECT nome_usuario, data_cadastro
  FROM tb_usuario
 WHERE nome_usuario LIKE '%o%';
 
SELECT nome_usuario, data_cadastro
  FROM tb_usuario
 WHERE data_cadastro BETWEEN '2019-01-15' AND '2025-12-20';
 
SELECT banco_conta, agencia_conta, saldo_conta
  FROM tb_conta
 WHERE id_usuario = 2;
 
 -- Exercício aula online
 
  SELECT * FROM tb_movimento WHERE tipo_movimento = 1;
  
  SELECT * FROM tb_movimento WHERE tipo_movimento = 2;
  
  SELECT nome_usuario 
  FROM tb_usuario 
  WHERE nome_usuario LIKE '%a%';
  
  SELECT nome_usuario
    FROM tb_usuario
   WHERE nome_usuario LIKE '%d%';
   
   SELECT nome_usuario
	 FROM tb_usuario
	WHERE nome_usuario LIKE '%b%';
    
    SELECT nome_usuario, data_cadastro
    FROM tb_usuario
    WHERE data_cadastro BETWEEN '2019-01-15' AND '2025-12-20';
    
    SELECT * FROM tb_movimento
             WHERE id_usuario = 1