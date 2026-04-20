<?php

require_once 'UtilDAO.php';
require_once 'ConexaoDAO.php';

class CategoriaDAO extends Conexao
{
  public function CadastrarCategoria($nomeCtg)
  {
    if (empty($nomeCtg)) {
      return 0;
    } else {
      // 1 passo: criar uma variável que receberá o obj da conexão
      $conexao = parent::retornarConexao();

      //2 passo: criar uma variável que receberá o texto de comando SQL que deverá ser executado no BD
      $comando_sql = 'INSERT INTO tb_categoria
                (nome_categoria, id_usuario)
                VALUES (?, ?);';

      //3 passo: criar um obj que será config, e levado no BD para ser executado
      $sql = new PDOStatement();

      //4 passo: colocar dentro do obj $sql a conexão preparada para executar o comando_sql
      $sql = $conexao->prepare($comando_sql);

      //5 passo: verificar se no comando_sql eu tenho ? para ser configurado. se tiver, configurar os bindValues
      $sql->bindValue(1, $nomeCtg);
      $sql->bindValue(2, UtilDAO::UsuarioLogado());

      try {

        //6 passo: executar no BD
        $sql->execute();

        return 1;
      } catch (Exception $ex) {
        echo $ex->getMessage();
        return -1;
      }
    }
  }

  public function ConsultarCategoria()
  {

    $conexao = parent::retornarConexao();

    $comando_sql = 'SELECT id_categoria,
                         nome_categoria
                   FROM  tb_categoria
                  WHERE  id_usuario = ?
                ORDER BY nome_categoria ASC;';

    $sql = new PDOStatement();

    $sql = $conexao->prepare($comando_sql);

    $sql->bindValue(1, UtilDAO::UsuarioLogado());

    $sql->setFetchMode(PDO::FETCH_ASSOC);

    $sql->execute();

    return $sql->fetchAll();
  }

  public function DetalharCategoria($idCategoria)
  {
    $conexao = parent::retornarConexao();
    $comando_sql = 'SELECT id_categoria,
                          nome_categoria
                     FROM tb_categoria
                    WHERE id_categoria = ?
                      AND id_usuario = ?';

    $sql = new PDOStatement();
    $sql = $conexao->prepare($comando_sql);
    $sql->bindValue(1, $idCategoria);
    $sql->bindValue(2, UtilDAO::UsuarioLogado());

    $sql->setFetchMode(PDO::FETCH_ASSOC);

    $sql->execute();

    return $sql->fetchAll();
  }

  public function AlterarCategoria($nomeCtg, $idCategoria)
  {
    if (trim($nomeCtg) == '' || $idCategoria == '') {
      return 0;
    }

    $conexao = parent::retornarConexao();
    $comando_sql = 'UPDATE tb_categoria
                       SET nome_categoria = ?
                     WHERE id_categoria = ?
                       AND id_usuario = ?';

    $sql = new PDOStatement();
    $sql = $conexao->prepare($comando_sql);

    $sql->bindValue(1, $nomeCtg);
    $sql->bindValue(2, $idCategoria);
    $sql->bindValue(3, UtilDAO::UsuarioLogado());

    try {

      $sql->execute();
      return 1;
    } catch (Exception $ex) {
      echo $ex->getMessage();
      return -1;
    }
  }

  public function ExcluirCategoria($idCategoria)
  {
    if ($idCategoria == '') {
      return 0;
    } else {
      $conexao = parent::retornarConexao();

      $comando_sql = 'DELETE FROM tb_categoria 
                            WHERE id_categoria = ? 
                              AND id_usuario = ?';

      $sql = new PDOStatement();

      $sql = $conexao->prepare($comando_sql);

      $sql->bindValue(1, $idCategoria);
      $sql->bindValue(2, UtilDAO::UsuarioLogado());

      try {
        $sql->execute();
        return 1;
      } catch (Exception $ex) {
        echo $ex->getMessage();
        return -4;
      }
    }
  }
}
