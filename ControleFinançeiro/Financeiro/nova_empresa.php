<?php
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/EmpresaDAO.php';

if (isset($_POST['btnCadastrar'])) {
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $endereco = $_POST['endereco'];

    $objdao = new EmpresaDAO();
    $ret = $objdao->CadastrarEmpresa($nome, $telefone, $endereco);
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
                        <form action="nova_empresa.php" method="POST">
                            <h2>Cadastrar uma nova Empresa</h2>
                            <h5>Aqui você pode CADASTRAR todas as suas Empresas</h5>
                            <?php include_once '_msg.php' ?>
                    </div>
                </div>
                <hr />
                <form action="nova_empresa.php" method="POST">
                    <div class="form-group">
                        <label>Digite o nome da empresa:</label>
                        <input maxlength="50" type="text" class="form-control" placeholder="Digite o nome da empresa aqui..." name="nome" id="nomeEmp" value="<?= isset($nome) ? $nome : '' ?>" />
                    </div>
                    <div class="form-group">
                        <label>Digite o Telefone (WhatsApp):</label>
                        <input maxlength="11" type="NUMBER" class="form-control" placeholder="Digite o telefone (WhatsApp) aqui..." name="telefone" id="telefone" value="<?= isset($telefone) ? $telefone : '' ?>" />
                    </div>
                    <div class="form-group">
                        <label>Digite o Endereço completo:</label>
                        <input maxlength="100" type="text" class="form-control" placeholder="Digite o enderelo completo aqui..." name="endereco" id="endereco" value="<?= isset($endereco) ? $endereco : '' ?>" />
                        <br>
                    </div>
                    <button type="submit" name="btnCadastrar" class="btn btn-success" onclick="return ValidarEmpresa()">Cadastrar</button>
                </form>
            </div>
        </div>
</body>

</html>