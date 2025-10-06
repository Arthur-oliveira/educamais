<?php
    require(dirname(__DIR__,2) . "/config/config.php");

    function preenche_data_aniversario($pdo){
    
        $query ="SELECT
        COUNT(*) AS total_aniversariantes
        FROM
        alunos
        WHERE
        MONTH(alunos.data_nascimento) = MONTH(CURDATE())
        AND DAY(alunos.data_nascimento) = DAY(CURDATE())
        AND STATUS=0
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    
 

}
?>




