<!DOCTYPE html>
<html lang="pt-br">
<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EducaMais - Gerenciamento Educacional</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body>
<!-- Inicio div Pai -->
<div class="flex">
    <!-- Barra do menu azul-->
    <div class="w-[210px] h-screen bg-[#1976D2]">
        
        <!-- logo  -->
        <div class="w-[210px] h-[95px]">
            <img src="./images/logo.png" alt="logo educamais">
        </div>
        <!-- Fim logo -->
        
        <!-- Inicio do Menu -->
        <div class="font-[Poppins] text-white text-lg px-12 py-15"  >
            <ul>
                <li class="font-bold">                
                    <a href="?page=inicio">Início</a>
                </li>
                <li class="font-bold py-2">                
                    <a href="">Cadastro</a>
                </li>                     
                <li class="px-3 pb-2">                
                    <a href="?page=alunos">Alunos</a>
                </li>
                <li class="px-3 pb-2">                
                    <a href="?page=professores">Professores</a>
                </li>
                <li class="px-3 pb-2">                
                    <a href="?page=turmas">Turmas</a>
                </li>            
            </ul>
        </div>        
        <!-- Fim do Menu -->

        

    </div>
    <!-- Fim da Barra do menu -->
    <div class="w-screen h-screen ">
        <?php
        $page = $_GET['page'];
        include __DIR__ . '/pages/' . $page . '.php';
        ?>

    </div>
</div>
<!-- Fim div pai -->
</body>
</html>