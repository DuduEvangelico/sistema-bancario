<?php
require_once '../DAO/usuarioDAO.php';

if (isset($_POST['btnFinalizar'])) {
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];
    $repSenha = $_POST['repsenha'];

    $objDAO = new UsuarioDAO;
    $ret = $objDAO->CriarCadastro($nome, $email, $senha, $repSenha);
}

?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<?php include_once '_head.php'; ?>

<body>
    <div class="container">
        <div class="row text-center  ">
            <div class="col-md-12">
                <br />
                <br />
                <?php include_once '_msg.php' ?>
                <h2>Cadastre uma conta aqui</h2>
                <h5>(Crie uma conta)</h5>
                <br />
            </div>
        </div>
        <div class="row">
            <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3 col-xs-10 col-xs-offset-1">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <strong>Preencha todos os dados solicitados</strong>
                    </div>
                    <div class="panel-body">
                        <br />
                        <form action="cadastro.php" method="POST">
                            <div class="form-group input-group">
                                <i class="fa fa-circle-o-notch"></i>
                                <span class="input-group-addon"><i class="fa fa-tag"></i></span>
                                <input name="nome" type="text" class="form-control" placeholder="Seu nome" id="nomeUsuario" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon">@</span>
                                <input name="email" type="email" class="form-control" placeholder="Seu E-mail" id="emailUsuario" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input name="senha" type="password" class="form-control" placeholder="Crie uma senha (mímimo 6 caracteres)" id="senha" />
                            </div>
                            <div class="form-group input-group">
                                <span class="input-group-addon"><i class="fa fa-lock"></i></span>
                                <input name="repsenha" type="password" class="form-control" placeholder="Repita sua senha criada" id="repsenha" />
                            </div>
                            <button name="btnFinalizar" class="btn btn-success" onclick="return ValidarCadastro()">Finalizar Cadastro</button>
                            <hr />
                            <span>Já possui uma conta?</span> <a href="index.php">Clique aqui...</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</html>