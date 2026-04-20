<?php

require_once '../DAO/UtilDAO.php';


?>

<nav class="navbar navbar-default navbar-cls-top " role="navigation" style="margin-bottom: 0">
    <div class="navbar-header">
        <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
            <span class="sr-only">Toggle navigation</span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
            <span class="icon-bar"></span>
        </button>
        <a href="inicial.php" class="navbar-brand">FINANCEIRO</a>
    </div>
    <div style="color: #ffffff;
padding: 15px 50px 15px 50px; float: right; font-size: 18px;">
        <span>Olá, <?= UtilDAO::Nomelogado() ?>. Duvidas ou suporte técnico? Ligue: </span><strong>(43) 9 0000-0000</strong>
    </div>
</nav>