<?php
require_once '../DAO/UtilDAO.php';
UtilDAO::VerificarLogado();
require_once '../DAO/usuarioDAO.php';

$objdao = new UsuarioDAO();

if (isset($_POST['btnSalvar'])) {
  $nome = $_POST['nome'];
  $email = $_POST['email'];
  $senha = trim($_POST['senha']);


  $ret = $objdao->GravarMeusDados($nome, $email, $senha);
}

$dados = $objdao->CarregarMeusDados();
//echo '<pre>';
//print_r($dados);
//echo '</pre>';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<?php include_once '_head.php'; ?>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Meus Dados</title>
  <style>
    /* CSS3: posicionamento do ícone e estilo */
    .password-wrapper {
      position: relative;
      display: inline-block;
      width: 100%;
    }

    .password-wrapper input[type="password"],
    .password-wrapper input[type="text"] {
      padding-right: 3rem;
      /* espaço para o botão/ícone */
      box-sizing: border-box;
      width: 100%;
    }

    .toggle-password {
      position: absolute;
      right: 0.5rem;
      top: 50%;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      padding: .25rem;
      margin: 0;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      line-height: 0;
    }

    .toggle-password:focus {
      outline: 2px solid #66afe9;
      border-radius: 4px;
    }

    /* Ajuste do tamanho do SVG */
    .toggle-password svg {
      width: 1.35rem;
      height: 1.35rem;
    }
  </style>
</head>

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
            <?php include_once '_msg.php' ?>
            <h2>Alterar dados de cadastro</h2>
            <h5>Aqui você pode ALTERAR seus dados cadastrais</h5>

          </div>
        </div>
        <hr />
        <form action="meus_dados.php" method="POST" novalidate>
          <div class="col-md-4">
            <div class="form-group">
              <label for="nome">Digite seu nome:</label>
              <input maxlength="50" type="text" class="form-control" placeholder="Digite seu nome aqui..." name="nome" id="nome" value="<?= $dados[0]['nome_usuario'] ?>" />
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <label for="email">Digite seu E-mail:</label>
              <input maxlength="50" type="email" class="form-control" placeholder="Digite seu E-mail aqui..." name="email" id="email" value="<?= $dados[0]['email_usuario'] ?>" />
            </div>
          </div>

          <div class="col-md-4">
            <div class="form-group">
              <label for="senha">Digite sua senha:</label>

              <!-- Envolvendo o campo senha com wrapper para posicionar o ícone -->
              <div class="password-wrapper">
                <!-- Não popular o campo senha via value por segurança -->
                <input
                  maxlength="12"
                  type="password"
                  class="form-control"
                  placeholder="Digite sua senha aqui..."
                  name="senha"
                  id="senha"
                  autocomplete="new-password"
                  aria-describedby="toggleSenhaLabel" />

                <!-- Botão que alterna mostrar/ocultar - acessível -->
                <button
                  type="button"
                  class="toggle-password"
                  id="toggleSenha"
                  aria-label="Mostrar senha"
                  aria-pressed="false">
                  <!-- SVG olho (padrão: olho fechado invisível por CSS/JS conforme estado) -->
                  <svg id="icon-eye" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <!-- olho aberto -->
                    <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                  <svg id="icon-eye-off" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" style="display:none;">
                    <!-- olho com traço (fechado) -->
                    <path d="M17.94 17.94A10.97 10.97 0 0 1 12 19c-7 0-11-7-11-7 .92-1.63 2.2-3.15 3.75-4.43" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M3 3l18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M9.53 9.53A3.5 3.5 0 0 0 12 15.5c1.48 0 2.74-.95 3.24-2.24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                  </svg>
                </button>
              </div>
            </div>
          </div>

          <div style="text-align: center; clear: both; padding-top: 1rem;">
            <button type="submit" onclick="return ValidarMeusDados()" class="btn btn-success" name="btnSalvar">Salvar</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    // JavaScript: alterna entre tipo password/text e troca do ícone
    (function() {
      document.addEventListener('DOMContentLoaded', function() {
        var toggleBtn = document.getElementById('toggleSenha');
        var senhaInput = document.getElementById('senha');
        var iconEye = document.getElementById('icon-eye');
        var iconEyeOff = document.getElementById('icon-eye-off');

        if (!toggleBtn || !senhaInput) return;

        toggleBtn.addEventListener('click', function() {
          var isPassword = senhaInput.type === 'password';

          if (isPassword) {
            senhaInput.type = 'text';
            toggleBtn.setAttribute('aria-label', 'Ocultar senha');
            toggleBtn.setAttribute('aria-pressed', 'true');
            // mostrar ícone "eye-off", ocultar "eye"
            if (iconEye) iconEye.style.display = 'none';
            if (iconEyeOff) iconEyeOff.style.display = 'inline';
          } else {
            senhaInput.type = 'password';
            toggleBtn.setAttribute('aria-label', 'Mostrar senha');
            toggleBtn.setAttribute('aria-pressed', 'false');
            if (iconEye) iconEye.style.display = 'inline';
            if (iconEyeOff) iconEyeOff.style.display = 'none';
          }
          // mantém foco no input (bom para UX)
          senhaInput.focus();
          // reposiciona o cursor no final
          if (senhaInput.setSelectionRange) {
            var len = senhaInput.value.length * 2;
            senhaInput.setSelectionRange(len, len);
          } else {
            // fallback
            senhaInput.value = senhaInput.value;
          }
        });

        // Permitir alternar também com a tecla Enter/Space quando o botão estiver focado
        toggleBtn.addEventListener('keydown', function(e) {
          if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            toggleBtn.click();
          }
        });
      });
    })();
  </script>
</body>

</html>