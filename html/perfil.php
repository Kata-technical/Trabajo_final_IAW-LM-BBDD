<?php
require_once("../php/comun.php");
session_start();

if (isset($_SESSION['invitado']) && $_SESSION['invitado'] == true) {
    header("Location: invitado_no.html");
    exit();
}



$email = $_SESSION['email'];

echo $email;

// Esta función realiza la consulta a la base de datos para buscar los productos del usuario
function buscar_productos_usuario($conexion,$email) {
    $sql = "SELECT * FROM productos WHERE email_propietario = '$email';";
    try {
        $datos = $conexion->query($sql);
        return $datos;
    } catch(mysqli_sql_exception $e) {
        $cod = $e->getCode();
        echo "Error $cod: ".$e->getMessage();
        return false;
    }
}
// Esta función genera el HTML para mostrar los productos que tiene el usuario
function mostrar_productos_usuario($datos) {
    $html = '<div class="productos-container">';
    
    if($datos->num_rows == 0) { // Si no hay productos, muestra un mensaje, el num_rows es el número de filas devueltas por la consulta,
        // si es 0 significa que no hay productos
        $html .= "<p class='no-productos'>Aun no has subido ningun producto.</p>";
    } else {
        while($tupla = $datos->fetch_assoc()) { // Fetch_assoc devuelve un array asociativo con los resultados de la consulta
            $html .= '<div class="producto">';
            $html .= '<img src="'.$tupla['imagen'].'" alt="'.$tupla['nombre'].'">';
            $html .= '<div class="producto-info">';
            $html .= '<h3>'.$tupla['nombre'].'</h3>';
            $html .= '<p class="precio">'.number_format($tupla['precio'], 2).' €</p>'; //que sea formato numero con 2 decimales
            $html .= '<p class="descripcion">'.$tupla['descripcion'].'</p>';
                if($tupla['email_comprador'] != null) { //si ya lo compraron
                    $html .= "<p style='color:green'>Este producto ha sido comprado.</p>";
                }
            $html .= '</div></div>';
        }
    }
    //si lo han comprado que muestre que esta comprado

    $html .= '</div>';
    return $html;
}
// aqui basicamente establece una conexion a la base de datos y en $datos guarda el resultado de la consulta
// y en $html se genera el html para mostrar los productos
$conexion = conectar($serv, $usu, $pwd, $bd);
if($conexion) {
    $datos = buscar_productos_usuario($conexion,$email);
    $html = mostrar_productos_usuario($datos);
    $conexion->close();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katafy - Tu perfil de Katafy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header class="header-container">
        <div class="logo-container">
            <img src="../imagenes/logo.png" width="50px" height="50px" alt="Logo Katafy">
            <h1 class="logo">Katafy</h1>
        </div>
        <div class="header-center">
            Este es tu perfil de Katafy
        </div>
        <div>
            <a href="home.php" class="boton">Inicio</a>
            <a href="../php/logout.php" class="boton">Cerrar sesión</a>
        </div>
    </header>

    <main class="main-container">
            <h2>Vender nuevo producto</h2><br>
        <a href="publicar.php" class="boton">Publicar nuevo producto</a><br><hr><br>

    
        <h1>Mis productos en venta</h1>
        
        <div class="productos-container">
            <?php
            // Aquí se muestra el HTML generado por la función mostrar_productos_usuario
            echo $html;
            ?>
        </div>
</main>
    
    <footer class="footer">
        <p>&copy; 2025 Katafy. Todos los derechos reservados.</p>
        <p>Desarrollado por d.catalá</p>
    </footer>
</body>
</html>