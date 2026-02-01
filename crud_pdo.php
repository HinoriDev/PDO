<?php
//Conexão com o banco de dados
try {

  $pdo = new PDO('mysql:dbname=crudpdo;host=localhost', "root", "1508");
} catch (Exception $e) {
  echo "Erro com  banco de dados: " . $e->getMessage();
} catch (Exception $e) {
  echo "Erro generico: " . $e->getMessage();
}
//Criar dados
//1° forma:
// $res = $pdo->prepare("INSERT INTO pessoa (nome, telefone, email) VALUES (:n, :t, :e)");

// $res->bindValue(":n", "Ryllary"); //BindValue aceita valores diretos
// $res->bindValue(":t", "11111111");
// $res->bindValue(":e", "teste2@gmail.com");
// $res->execute();
// $res->bindparam(":n", "Miriam"); //bindparam so aceita variaveis

//2° forma:
// $pdo->query("INSERT INTO pessoa (nome, telefone, email) VALUES ('Felipe', '222222222', 'teste3@gmail.com')");

//DELETE dados e UPDATE de dados

// $cmd = $pdo->prepare("DELETE FROM pessoa WHERE id = :id");
// $id = 3;
// $cmd->bindValue(":id", $id);
// $cmd->execute();
//ou
//$cmd = $pdo->query("DELETE FROM pessoa WHERE id = 4");

// $cmd = $pdo->prepare("UPDATE pessoa SET email = :e WHERE id = :id");
// $cmd->bindValue(":e", "teste4@gmail.com");
// $cmd->bindValue(":id", 6);
// $cmd->execute();
//ou
//$cmd = $pdo->query("UPDATE pessoa SET email = 'teste15@gmail.com' WHERE id = 5");

//SELECT dados
$cmd = $pdo->prepare("SELECT * FROM pessoa WHERE id = :id");
$cmd->bindValue(":id", 9);
$cmd->execute();
//$cmd->fetchAll(PDO::FETCH_ASSOC); //fetchAll traz todos os resultados em forma de array associativo
$resultado = $cmd->fetch(PDO::FETCH_ASSOC); //fetch traz apenas o primeiro resultado em forma de array associativo

foreach ($resultado as $key => $value) {
  echo $key . ": " . $value . "<br>";
}
// echo "<pre>";
// print_r($resultado);
// echo "</pre>";