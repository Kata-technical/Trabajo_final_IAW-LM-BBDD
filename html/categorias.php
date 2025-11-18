<?php
require_once("../php/comun.php");
session_start();

// Verifica si es invitado al principio
$es_invitado = (isset($_SESSION['invitado']) && $_SESSION['invitado'] === true);

$conexion = conectar($serv, $usu, $pwd, $bd);
$categoria = $_GET['categoria'];


$email_usuario = ""; // Inicializamos como string vacío para el invitado

if (isset($_SESSION['email'])) {
    $email_usuario = $_SESSION['email'];
}


function buscar_productos($conexion, $categoria) {
    $sql = "SELECT * FROM productos WHERE categoria = '$categoria' AND email_comprador IS NULL;";

    try {
        $datos = $conexion->query($sql);
        return $datos;
    } catch(mysqli_sql_exception $e) {
        $cod = $e->getCode();
        echo "Error $cod: " . $e->getMessage();
        return false;
    }
}



// Esta funcion genera el HTML para mostrar los productos obteniendolo de la variable datos
function mostrar_productos($datos) {
    $html = '<div class="productos-container">';
    $tupla = $datos->fetch_assoc(); // va leyendo las respuesta sql y va sacando las tuplas linea a linea
    if (!$datos || $datos->num_rows == 0) { // Si no hay productos o la consulta falló
        $html .= "<p style='color:red'>No hay productos disponibles en esta categoría.</p>";
    } else {
        while($tupla) {
            $html .= '<div class="producto">';
            $html .= '<img src="'.$tupla['imagen'].'" alt="'.$tupla['nombre'].'">';
            $html .= '<div class="producto-info">';
            $html .= '<h3>'.strtoupper($tupla['nombre']).'</h3>';
            $html .= '<p class="precio">'.number_format($tupla['precio'], 2).' €</p>'; // Formato número con 2 decimales, para que se ven tambien los centimos claro
            $html .= '<p class="descripcion">'.$tupla['descripcion'].'</p>';
            $html .= '<form action="../php/comprar.php" method="post">';
            $html .= '<input type="hidden" name="cod_producto" value="'.$tupla['cod_producto'].'">';
            $html .= '<button type="submit" class="comprar-btn">Comprar</button>';
            $html .= '</form>';
            $html .= '</div></div>';
            $tupla = $datos->fetch_assoc();
        }
    }
    
    $html .= '</div>';
    return $html;
}
// y en $html se genera el html para mostrar los productos

    $datos = buscar_productos($conexion, $categoria);
    $html = mostrar_productos($datos);

?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cine, Libros y Música - Katafy</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">
    <style>

       

    </style>
</head>
<body>
    <header class="header-container">
        <div class="logo-container">
            <img src="../imagenes/logo.png" width="50px" height="50px" alt="Logo Katafy">
            <h1 class="logo">Katafy 🤑🙏</h1>
        </div>
        <div class="header-center">
            <?php echo "Estas en la categoria $categoria"
            ?>
        </div>
        <div>
            <a href="home.php" class="boton">Inicio</a>
            <a href="perfil.php" class="boton">Perfil</a>
            <a href="../php/logout.php" class="boton">Cerrar sesión</a>
        </div>
    </header>
    <main class="main-container">
        <section class="productos-section">
            <h2 class="section-title">PRODUCTOS EN VENTA DE ESTA CATEGORIA</h2>
            <?php echo $html; ?>
        </section>
    </main>

    <footer class="footer" >
        <p>&copy; 2025 Katafy. Todos los derechos reservados.</p>
        <p>Desarrollado por d.catalá</p>
    </footer>
</body>
</html>