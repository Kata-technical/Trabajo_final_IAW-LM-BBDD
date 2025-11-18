<?php
session_start(); 
require_once("comun.php");
// Verificar si es un invitado (redirigir si lo es)
if (isset($_SESSION['invitado']) && $_SESSION['invitado'] == true) {
    header("Location: ../html/invitado_no.html");
    exit();
}

if(isset($_POST['cod_producto'])) {
    $conexion = conectar($serv, $usu, $pwd, $bd);
    $cod_producto = $_POST['cod_producto'];
    $email_comprador = $_SESSION['email']; 

    //Verifica si el producto pertenece al usuario actual
    $sql_verificar = "SELECT email_propietario FROM productos WHERE cod_producto = '$cod_producto'";
    $resultado = $conexion->query($sql_verificar);
    
    if ($resultado && $resultado->num_rows > 0) {
        $producto = $resultado->fetch_assoc();
        
        // Si el propietario es el mismo que el comprador
        if ($producto['email_propietario'] == $email_comprador) {
            header("Location: ../html/error_compra.html"); // Redirige a página de error
            $conexion->close();
            exit();
        }
    }

    //Marcar producto como vendido
    $sql_actu = "UPDATE productos SET email_comprador = '$email_comprador' 
                  WHERE cod_producto = '$cod_producto'";
    $conexion->query($sql_actu);
    
    // Genera el código de compra
    function generar_cod_compra($conexion) {
        $sql2 = "SELECT MAX(cod_compra) AS maximo_cod_compra FROM compras";
        $resultado = $conexion->query($sql2);
        
        if($resultado && $tupla = $resultado->fetch_assoc()) {
            return (int)$tupla['maximo_cod_compra'] + 1;
        }
        return 1; 
    }
    
    $cod_compra = generar_cod_compra($conexion);
    $fecha_actual = date('Y-m-d');
    
    // 4. Insertar la compra en la tabla compras
    $sql_insert = "INSERT INTO compras (cod_compra, fecha_compra, email_comprador, cod_producto) 
                  VALUES ('$cod_compra', '$fecha_actual', '$email_comprador', '$cod_producto')";
    $conexion->query($sql_insert);
    
    $conexion->close();
    
    // Redirigir a página de éxito
    header("Location: ../html/compra_exitosa.html");
    exit();
}
?>