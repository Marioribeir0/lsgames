<?php

    $dbHost = 'Localhost:3307';
    $dbUsername = 'LSAdmin';
    $dbPassword = '';
    $dbName = 'lsgames'; 
    
    $conexao = new mysqli($dbHost,$dbUsername,$dbPassword,$dbName);

    // if($conexao->connect_errno)
    // {
    //     echo "Erro";
    // }
    // else
    // {
    //     echo "Conexão efetuada com sucesso";
    // }

?>