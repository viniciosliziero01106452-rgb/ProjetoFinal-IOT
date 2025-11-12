<?php
$conexao = mysqli_connect( 'paparella.com.br', 'paparell_trem', '@Senai2025','paparell_trem');
if (!$conexao) {
    die('Não foi possível conectar: ' . mysqli_connect_error());
}else{
 "Conexão bem sucedida\n";
}
?>