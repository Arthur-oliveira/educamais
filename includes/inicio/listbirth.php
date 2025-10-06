<?php
require("birth.php");
$aniversariantes = aniversariante_name($pdo);

  foreach ($aniversariantes as $nome) {

    echo $nome['nome'] . "<br>";
    }



?>