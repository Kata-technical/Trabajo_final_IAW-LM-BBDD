<?php
session_start();
require_once 'comun.php';
require_once 'encriptar.php';


$conexion = conectar($serv, $usu, $pwd, $bd);
if ($conexion->connect_error) {
    echo("pues no se pudo conectar a la base de datos");
}

if (isset($_POST['email']) && isset($_POST['passwrd'])) {
    $email = $_POST['email'];
    $password = $_POST['passwrd'];

    $sql = "SELECT cod_usuario, passwrd FROM usuarios WHERE email = '$email'";
    $resultado = $conexion->query($sql);
    
    if ($resultado && $resultado->num_rows > 0) { // Verifica si el usuario existe, 
        //el num_rows es el número de filas devueltas por la consulta
        $usuario = $resultado->fetch_assoc(); // Obtiene la fila asociativa del resultado, 
        //te permite almacenar valores asociados a claves específicas, en lugar de índices 
        //numéricos como en los arrays tradicionales
        
        if (correcto_blowfish($usuario['passwrd'], $password)) {
            // esto de aqui abajo limpia la sesion de invitado (por si acaso)
            unset($_SESSION['invitado']);

            $_SESSION['cod_usuario'] = $usuario['cod_usuario'];
            $_SESSION['email'] = $email;
            header("Location: ../html/home.php");
            exit();
        }
    }
    
    header("Location: ../html/index.html");
    exit();
}

?>