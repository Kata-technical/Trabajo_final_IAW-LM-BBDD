<?php
require_once 'config.php';


//esta funcion se encarga de conectar a la base de datos (IMPORTANTE)
function conectar($serv,$usu,$pwd,$bd){
	try{
		$conexion=new mysqli($serv,$usu,$pwd,$bd);
		mysqli_set_charset($conexion,'utf8');
		
	}catch(mysqli_sql_exception $e){
		$cod=$e->getCode();
		echo "Error $cod:".$e->getMessage();
		echo "<br/>";
		return false;
	}
	return $conexion;
}

?>