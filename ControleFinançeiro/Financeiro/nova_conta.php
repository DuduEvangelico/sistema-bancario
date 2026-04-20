<?php
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/ContaDAO.php';

if (isset($_POST['btnSalvar'])) {
    $banco = trim($_POST['banco']);
    $agencia = trim($_POST['agencia']);
    $numero = trim($_POST['numero']);
    $saldo = trim($_POST['saldo']);

    $objDAO = new ContaDAO();
    $ret = $objDAO->CadastrarConta($banco, $agencia, $numero, $saldo);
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
                        <h2>Cadastrar uma nova Conta Bancária</h2>
                        <h5>Aqui você pode CADASTRAR todas as suas Contas Bancárias</h5>
                        <?php include_once '_msg.php'; ?>
                    </div>
                </div>
                <hr />
                <form action="nova_conta.php" method="POST">
                    <div class="form-group">
                        <label>Digite o nome do banco:</label>
                        <input maxlength="20" type="text" class="form-control" placeholder="Digite o nome do banco aqui..." name="banco" id="banco" <?= isset($banco) ? $banco : '' ?> />
                    </div>
                    <div class="form-group">
                        <label>Digite o número da agência:</label>
                        <input maxlength="8" type="number" class="form-control" placeholder="Digite o número da agência aqui..." name="agencia" id="agencia" <?= isset($agencia) ? $agencia : '' ?> />
                    </div>
                    <div class="form-group">
                        <label>Digite o número da conta:</label>
                        <input maxlength="12" type="text" class="form-control" placeholder="Digite o número da conta aqui..." name="numero" id="numero" <?= isset($numero) ? $numero : '' ?> />
                    </div>
                    <div class="form-group">
                        <label>Digite o saldo (R$):</label>
                        <input type="text" class="form-control" placeholder="Digite o saldo (R$) aqui..." name="saldo" id="saldo" <?= isset($saldo) ? $saldo : '' ?> />
                    </div>
                    <button type="submit" onclick="return ValidarConta()" class="btn btn-success" name="btnSalvar">Cadastrar</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>