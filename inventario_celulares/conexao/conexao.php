<?php
    
//     class Database{
//         private string $host;
//         private string $password;
//         private string $base;
//         private string $user;


//     public function __construct()  
//     {

//         $this->host;
//         $this->password;
//         $this->base;
//         $this->user;

//     }

//     public function connect()
//     {
//         $this->host = 'localhost';
//         $this->password = '';
//         $this->base = 'inventario-celulares';
//         $this->user = 'root';
//     }
     

    
// }

// $conexao = new PDO($host, $password, $base, $root);
    //conexão ao banco de dados celulares
    
    $user = "root";
    $password = "";
    $database = "inventario-celulares";
    $hostname = "localhost"; 
   
    // reporta erros se houver algum
    $reporta_erro = mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    // conexao ao banco de dados
    $conexao = new mysqli($hostname, $user, $password, $database) or die("ERRO na consulta");
?>