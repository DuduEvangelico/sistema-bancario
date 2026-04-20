SELECT nome_usuario, email_usuario
FROM tb_usuario;

-- Video aula 
     SELECT nome_usuario, nome_categoria, email_usuario
	   FROM tb_categoria
 INNER JOIN tb_usuario
         ON tb_categoria.id_usuario = tb_usuario.id_usuario;
         
     SELECT nome_usuario, nome_empresa
	   FROM tb_empresa
 INNER JOIN tb_usuario
         ON tb_empresa.id_usuario = tb_usuario.id_usuario;
         
	 SELECT banco_conta, 
            agencia_conta, 
            numero_conta,
            saldo_conta,
            nome_usuario
	   FROM tb_conta
 INNER JOIN tb_usuario
         ON tb_conta.id_usuario = tb_usuario.id_usuario;
         
    SELECT tb_movimento.id_usuario,
		   tipo_movimento, 
		   date_format(data_movimento, "%d/%m/%Y") as data_movimento, 
           valor_movimento, 
           nome_categoria,
		   nome_empresa, 
           nome_usuario,
           banco_conta,
           obs_movimento
      FROM tb_movimento
INNER JOIN tb_categoria
        ON tb_categoria.id_categoria = tb_movimento.id_categoria
INNER JOIN tb_empresa
        ON tb_empresa.id_empresa = tb_movimento.id_empresa
INNER JOIN tb_usuario
        ON tb_usuario.id_usuario = tb_movimento.id_usuario
INNER JOIN tb_conta
        ON tb_conta.id_conta = tb_movimento.id_conta
	 WHERE tb_movimento.obs_movimento IS NOT NULL;
     
SELECT sum(valor_movimento) as total
  FROM tb_movimento
 WHERE tipo_movimento = 1
   AND id_usuario = 1;

-- Exercício aula online

     SELECT nome_usuario, nome_categoria
      FROM tb_usuario
INNER JOIN tb_categoria
        ON tb_usuario.id_usuario = tb_categoria.id_categoria;
        
	SELECT nome_usuario, 
           email_usuario, 
           banco_conta, 
           saldo_conta, 
           numero_conta
	  FROM tb_usuario
INNER JOIN tb_conta
        ON tb_usuario.id_usuario = tb_conta.id_conta;
        
	SELECT nome_categoria, 
           nome_empresa, 
           nome_usuario, 
           data_movimento, 
           valor_movimento, 
           tipo_movimento
	  FROM tb_movimento
INNER JOIN tb_categoria
        ON tb_movimento.id_categoria = tb_categoria.id_categoria
INNER JOIN tb_empresa
        ON tb_empresa.id_empresa = tb_movimento.id_empresa
INNER JOIN tb_usuario
        ON tb_usuario.id_usuario = tb_movimento.id_usuario;
        
    SELECT nome_usuario, 
		   email_usuario, 
           senha_usuario,
           data_cadastro,
           nome_categoria,
           nome_empresa, 
           telefone_empresa,
           endereco_empresa,
           banco_conta,
           agencia_conta,
           numero_conta,
           saldo_conta,
           tipo_movimento,
           data_movimento,
           valor_movimento,
           obs_movimento
 	  FROM tb_usuario
INNER JOIN tb_empresa
		ON tb_empresa.id_usuario = tb_usuario.id_usuario
INNER JOIN tb_categoria
		ON tb_categoria.id_usuario = tb_usuario.id_usuario
INNER JOIN tb_conta
        ON tb_conta.id_usuario = tb_usuario.id_usuario
INNER JOIN tb_movimento
        ON tb_movimento.id_usuario = tb_usuario.id_usuario;
           
           
           
        