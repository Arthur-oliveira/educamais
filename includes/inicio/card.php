<?php
    require(dirname(__DIR__,2) . "/config/config.php");

function preenche_tela_inicial($pdo){
    $query = "SELECT 
                (SELECT COUNT(*)  FROM turmas) AS total_turmas,
                (SELECT COUNT(*) FROM alunos WHERE STATUS=1) AS alunos_ativos,
                (SELECT COUNT(*) FROM alunos WHERE STATUS=0) AS alunos_inativos,
                (SELECT COUNT(*) FROM professores WHERE STATUS=1) AS total_professores
             ";
    $stmt = $pdo->prepare($query);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_ASSOC);
    
 

}


?>