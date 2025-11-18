<?php
require_once 'comun.php'; // Archivo de configuración con las credenciales de la base de datos
require_once 'encriptar.php'; // Archivo que contiene la función de encriptación



// esta funcion se encarga de insertar un nuevo usuario en la base de datos
function introducir_c($conexion, $cod_usuario, $passwrd, $nombre, $apellidos, $email, $fecha_nac, $telefono, $direccion, $ciudad, $provincia, $cp) {
	$sql = "INSERT INTO Usuarios (cod_usuario, passwrd, nombre, apellidos, email, fecha_nac, telefono, direccion, ciudad, provincia, cp) 
			VALUES ('$cod_usuario', '$passwrd', '$nombre', '$apellidos', '$email', '$fecha_nac', $telefono, '$direccion', '$ciudad', '$provincia', $cp)";
	
	try {
		$ok = $conexion->query($sql);            
		return $ok;
	} catch(mysqli_sql_exception $e) {
		$cod = $e->getCode();
		echo "$sql<br/>";
		echo "Error $cod: ".$e->getMessage();
		echo "<br/>";
		return false;
	}
}

// Generar un ID de usuario único
function generar_cod_usuario($conexion) {
    $sql2 = "SELECT MAX(cod_usuario) AS maximo_cod FROM usuarios";
    $resultado = $conexion->query($sql2);
    
    if($resultado && $tupla = $resultado->fetch_assoc()) {
        return (int)$tupla['maximo_cod'] + 1;
    }
    return 1; 
    
}


$conexion = conectar($serv, $usu, $pwd, $bd);
if($conexion){
    // PRIMERO generamos el ID de usuario
    $cod_usuario = generar_cod_usuario($conexion);
    
    // Luego procesamos el registro
    $clave = encript_blowfish($_POST['passwrd']);

    
    $ok = introducir_c(
        $conexion,
        $cod_usuario,
        $clave,
        $_POST['nombre'],
        $_POST['apellidos'],
        $_POST['email'],
        $_POST['fecha_nac'],
        $_POST['telefono'],
        $_POST['direccion'],
        $_POST['ciudad'],
        $_POST['provincia'],
        $_POST['cp']
    );
    
    if($ok){
        echo "<br>Se ha registrado correctamente";
        header('Location: ../html/index.html');
    }
    else{
        echo "<br>Error al registrar";
    }
    $conexion->close();
}



?>