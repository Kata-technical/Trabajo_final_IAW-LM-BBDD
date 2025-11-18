<?php

session_start();
$email = $_SESSION['email'];
require_once 'comun.php'; // Archivo de configuración con las credenciales de la base de datos

// Esta función se encarga de insertar un nuevo producto en la base de datos
function introducir_producto($conexion,$cod_producto,$nombre,$precio,$descripcion,$imagen,$categoria,$email) {
    $sql = "INSERT INTO productos (cod_producto, nombre, precio, descripcion, imagen, categoria, email_propietario) 
            VALUES ('$cod_producto', '$nombre', '$precio', '$descripcion', '../imagenes/$imagen','$categoria','$email')";
    
    try {
        $ok = $conexion->query($sql);            
        return $ok;
    } catch(mysqli_sql_exception $e) {
        $cod = $e->getCode();
        echo "SQL: $sql<br/>";
        echo "Error $cod: ".$e->getMessage();
        echo "<br/>";
        return false;
    }
}

function almacenar_fichero($carpeta='.',$nombre=''){
		if($nombre==''){// si no se ha especificado el nombre del fichero se coge el que tenía en el origen.
			$nombre=$_FILES['imagen']['name'];
		}
		$nombre=$carpeta."/$nombre";
		if(!file_exists($carpeta)){//si no existe la carpeta destino se crea
			if(!mkdir($carpeta)){// si se produce un error al crear la carpeta destino se muestra el error.
				echo "<br/>Error al crear la carpeta destino<br/>";
				return false;
			}
		}
		// si no hay ningún problema se mueve el fichero desde la carpeta temporal a la carpeta destino
		$ok=move_uploaded_file($_FILES['imagen']['tmp_name'],$nombre);		
		return $ok;
	}

// Generar un ID de producto único
function generar_cod_producto($conexion) {
    $sql = "SELECT MAX(cod_producto) AS maximo_cod FROM productos";
    $resultado = $conexion->query($sql); // Ejecutar la consulta
    // Comprobar si la consulta se ejecutó correctamente
    
    if ($resultado && $tupla = $resultado->fetch_assoc()) {
        $cod_producto = $tupla['maximo_cod'];
        if ($cod_producto !== null) {// Si hay un código de producto existente
            return (int)$cod_producto + 1;
        }
    }
    return 1;
}


$conexion = conectar($serv, $usu, $pwd, $bd);
if($conexion){
    // PRIMERO generamos el ID de producto
    $cod_producto = generar_cod_producto($conexion);
    $ok=almacenar_fichero('../imagenes');
    if($ok){
        $imagen=$_FILES['imagen']['name'];

    // Luego procesamos el registro
        $ok = introducir_producto(
            $conexion,
            $cod_producto,
            $_POST['nombre'],
            $_POST['precio'],
            $_POST['descripcion'],
            $imagen,
            $_POST['categoria'],
            $email
        );
    }
    
    if($ok){
        echo "<br>El producto se ha registrado correctamente";
        header('Location: ../html/venta_exitosa.html');
    }
    else{
        echo "<br>Error al registrar el producto";
    }
    $conexion->close();
}
?>