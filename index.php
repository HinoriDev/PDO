<?php
require_once 'classepessoa.php';
$p = new Pessoa("crudpdo", "localhost", "root", "1508");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cadastro pessoa</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <?php
  if (isset($_POST['nome'])) { // clicou no botão

    $nome = addslashes($_POST['nome']);
    $telefone = addslashes($_POST['telefone']);
    $email = addslashes($_POST['email']);

    if (!empty($nome) && !empty($telefone) && !empty($email)) {

      // editar
      if (isset($_GET['id_up']) && !empty($_GET['id_up'])) {

        $id_upd = addslashes($_GET['id_up']);
        $p->atualizarDados($id_upd, $nome, $telefone, $email);
        header("Location: index.php");
        exit;
      }
      // cadastrar
      else {

        if (!$p->cadastrarPessoa($nome, $telefone, $email)) {
          echo "Email já está cadastrado!";
        }
      }
    } else {
  ?>
      <div>
        <h4>Preencha todos os campos</h4>
      </div>
  <?php
    }
  }
  ?>
  <?php
  if (isset($_GET['id_up'])) //se a pessoa click no botao em editar
  {
    $id_update = addslashes($_GET['id_up']);
    $res = $p->buscarDadosPessoa($id_update);
  }
  ?>
  <section id="esquerda">
    <form method="POST">
      <h1>Cadastro de pessoa</h1>
      <label for="nome">Nome:</label>
      <input type="text" id="nome" name="nome" value="<?php if (isset($res)) {
                                                        echo $res['nome'];
                                                      } ?>">
      <label for="telefone">Telefone:</label>
      <input type="text" id="telefone" name="telefone" value="<?php if (isset($res)) {
                                                                echo $res['telefone'];
                                                              } ?>">
      <label for="email">Email:</label>
      <input type="text" id="email" name="email" value="<?php if (isset($res)) {
                                                          echo $res['email'];
                                                        } ?>">
      <input type="submit" value="<?php if (isset($res)) {
                                    echo "Atualizar";
                                  } else {
                                    echo "Cadastrar";
                                  } ?>">
    </form>
  </section>
  <section id="direita">
    <table>
      <tr id="titulo">
        <td>NOME</td>
        <td>TELEFONE</td>
        <td colspan="2">EMAIL</td>
      </tr>
      <?php
      $dados = $p->buscarDados();
      if (count($dados) > 0) { //se tem pessoas cadastradas no banco
        for ($i = 0; $i < count($dados); $i++) {
          echo "<tr>";
          foreach ($dados[$i] as $k => $v) {
            if ($k != "id") {
              echo "<td>" . $v . "</td>";
            }
          }
      ?><td>
            <a href="index.php?id_up=<?php echo $dados[$i]['id']; ?>">Editar</a>
            <a href="index.php?id=<?php echo $dados[$i]['id']; ?>">Excluir</a>
          </td>
        <?php
          echo "</tr>";
        }
      } else //o banco de dados estqa vazio 
      {
        ?>
        <div class="aviso">
          <h4>Ainda não há pessoas cadastradas!!!</h4>
        </div>
      <?php
      }
      ?>
    </table>
  </section>
</body>

</html>


<?php

if (isset($_GET['id'])) {
  $id_pessoa = addslashes($_GET['id']);
  $p->excluirPessoa($id_pessoa);
  header("location: index.php");
}

?>