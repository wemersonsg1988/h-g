<?php

include("funcoes.php");
include("classes/class.image.php");

$servidor_mysql = 'localhost';	// MySQL HOST
$usuario_mysql  = 'root';			// MySQL Login
$senha_mysql    = 'root';				// MySQL Senha
$db_mysql       = 'l2e';				// L2JDB

$con = mysql_connect($servidor_mysql, $usuario_mysql, $senha_mysql);
$de_select = mysql_select_db($db_mysql, $con);

//Configuraçoes sistema:
$configs['nome_servidor'] = 'Good VS Evil: Hi5';
$configs['titulo_site'] = 'Good VS Evil: Hi5';


/*
SMTP:
*/

$configs['phpmailer']['servidor'] = 'l2hundredsuport@gmail.com';
$configs['phpmailer']['usuario']  = 'l2hundredsuport@gmail.com';
$configs['phpmailer']['senha']    = 'fenix300';
$configs['registro']['enviar_email'] = TRUE;

/*
REGISTRO
*/
$register_user = '1';


?>