  
<?php

require("./includes/inicio/card.php");
$totalizadores = preenche_tela_inicial($pdo);
$total_turmas = $totalizadores["total_turmas"];
$alunos_ativos = $totalizadores["alunos_ativos"];
$alunos_inativos = $totalizadores["alunos_inativos"];
$total_professores = $totalizadores["total_professores"];

?>

<div class="w-full h-[211px] bg-[#DBDADA] ">
    <div class="flex gap-2 justify-between pt-13 mx-5" >
        <!-- Consulta de turmas -->
        <div class="w-[151px] py-6 h-[95px] rounded-lg bg-[#85E0A3] justify-items-center font-[Poppins] text-white ">
        <p class=" font-bold ">
            Turmas
        </p>        
    
    <svg xmlns="http://www.w3.org/2000/svg" class="fill-white " width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-graduation-cap-icon lucide-graduation-cap"><path d="M21.42 10.922a1 1 0 0 0-.019-1.838L12.83 5.18a2 2 0 0 0-1.66 0L2.6 9.08a1 1 0 0 0 0 1.832l8.57 3.908a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
      
        </div>
          <!-- Total de alunos ativos -->
        <div class="w-[209px] h-[95px] rounded-lg bg-[#2196F3] justify-items-center font-[Poppins] text-white">
            <p>
                Total de alunos ativos            
            </p>
            <p class="py-5 font-bold">
                <?php
                echo $alunos_ativos;   
                ?>
            </p>
        </div>
            <!--Total de alunos inativos  -->
        <div class="w-[209px] h-[95px] rounded-lg bg-[#BF6C38] justify-items-center font-[Poppins] text-white">
            <p>
                Total de alunos inativos           
            </p>
            <p class="py-5 font-bold">
                <?php
                echo $alunos_inativos;   
                ?>
            </p>
        </div>
            <!-- Total de turmas -->
        <div class="w-[209px] h-[95px] rounded-lg bg-[#2196F3] justify-items-center font-[Poppins] text-white">
            <p>
                Total de turmas             
            </p>
            <p class="py-5 font-bold">
                <?php
                echo $total_turmas;   
                ?>
            </p>
        </div>
            <!-- Total de professores -->
        <div class="w-[209px] h-[95px] rounded-lg bg-[#2196F3] justify-items-center font-[Poppins] text-white">
            <p>
                Total de professores           
            </p>
            <p class="py-5 font-bold">
                <?php
                echo $total_professores;   
                ?>
            </p>
        </div>
        
    </div>
</div>
<!-- Grafico Pizza inicio -->
<div class="flex w-full" style="height: 600px;">
    
    <div class="bg-white w-[610px] py-9 px-13 font-[Poppins] text-lg flex flex-col"> 
        
        <div class="flex items-center gap-3">

            <div class="h-[15px] w-[15px] bg-[#85E0A3] rounded-full">

            </div>
            <p>
                Alunos alocados corretamente
            </p>  
        </div> 
                
        <div class="flex items-center gap-3">
            <div class="h-[15px] w-[15px] bg-[#D66C59] rounded-full">

            </div>
        
            <p class="py-5">
                Alunos em distorção de turma
            </p>
        </div>
    </div>
    <!-- Fim Grafico Pizza -->
<?php
require("./includes/inicio/birth.php");
$aniversariantes = preenche_data_aniversario($pdo);
$aniver = $aniversariantes['total_aniversariantes'];

?>
    <!-- Bloco vermelho -->
    <div class="flex-1" > 
        <div class="h-[370px] w-full">
            <?php
    
                include __DIR__ . '/extra/calendario.php';
            ?>
            

        </div>
        <div class="font-[Poppins] text-center py-10 text-3xl font-semibold">
            Aniversariantes do dia
        </div>
        <div class="h-[50px] w-full text-center text-2xl">
             <?php
                echo $aniver;   
                ?>
                
        </div>
        <div class="h-[50px] w-full" >

        <svg class="fill-[#17A1FA] mx-auto mt-2 " xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-cake-icon lucide-cake"><path d="M20 21v-8a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8"/><path d="M4 16s.5-1 2-1 2.5 2 4 2 2.5-2 4-2 2.5 2 4 2 2-1 2-1"/><path d="M2 21h20"/><path d="M7 8v3"/><path d="M12 8v3"/><path d="M17 8v3"/><path d="M7 4h.01"/><path d="M12 4h.01"/><path d="M17 4h.01"/></svg>
            <p class="text-center font-[Poppins]">
                Click aqui para ver
            </p>
            

        </div>


        

    </div>
</div>



 



