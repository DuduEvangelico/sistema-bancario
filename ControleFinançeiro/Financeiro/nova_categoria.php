<?php
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/categoriaDAO.php';

if (isset($_POST['btnSalvar'])) {
    $nome = $_POST['nome'];

    $objdao = new CategoriaDAO();
    $ret = $objdao->CadastrarCategoria($nome);
}
?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include_once '_head.php'; ?>

<body>
    <div id="wrapper">
        <?php
        include_once '_topo.php';
        include_once '_menu.php';
        ?>
        <div id="page-wrapper">
            <div id="page-inner">
                <div class="row">
                    <div class="col-md-12">
                        <h2>Cadastrar uma nova Categoria Financeira</h2>
                        <h5>Aqui você pode CADASTRAR todas as suas Categorias Financeiras</h5>
                        <?php include_once '_msg.php' ?>
                    </div>
                </div>
                <hr />
                <form action="nova_categoria.php" method="POST">
                    <div class="form-group">
                        <label>Digite o nome da categoria financeira:</label>
                        <input maxlength="35" type="text" class="form-control" name="nome" id="nome" placeholder="Digite o nome da categoria financeira aqui..." />
                    </div>
                    <button class="btn btn-success" onclick="return ValidarCategoria()" name="btnSalvar">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>