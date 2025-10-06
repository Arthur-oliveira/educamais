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

function aniversariante_name($pdo){

    $query ="SELECT
    alunos.nome 
    FROM
    alunos
    WHERE
    MONTH(alunos.data_nascimento) = MONTH(CURDATE())
    AND DAY(alunos.data_nascimento) = DAY(CURDATE())
    AND STATUS=0
    ORDER BY alunos.nome 
";

    $stmt = $pdo->prepare($query);
    $stmt->execute();

  

    return $stmt->fetchAll(PDO::FETCH_ASSOC);




    
}









?>





