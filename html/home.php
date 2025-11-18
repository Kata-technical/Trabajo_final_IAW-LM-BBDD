<?php
require_once("../php/comun.php");
session_start();

// Verifica si es un invitado y asignarle el email
if (isset($_GET['invitado']) && $_GET['invitado'] == 1) {
    $_SESSION['invitado'] = true;
    $_SESSION['email'] = 'invitado@katafy.com';
    // Limpiar cualquier sesion de el usuario que este en la bbdd
    unset($_SESSION['cod_usuario']);
} else if (!isset($_SESSION['email'])) {
    header("Location: index.html");
    exit();
}

$conexion = conectar($serv, $usu, $pwd, $bd);
//aqui pues busca las categorias realizando una consulta a la base de datos
function buscar_categorias($conexion) {
    $sql = "SELECT upper(nombre),cod_categoria FROM categorias;";
    try {
        $datos = $conexion->query($sql);
        return $datos;
    } catch(mysqli_sql_exception $e) {
        $cod = $e->getCode();
        echo "Error $cod: ".$e->getMessage();
        return false;
    }
}

// Recibe los datos de respuesta de la bbdd y muestra las categorias disponibles en la base de datos y las imprime en html
function mostrar_categorias($datos) {
    $html = '<div class="categorias-container">';
    
    if($datos->num_rows == 0) { // Si no hay categorias, muestra un mensaje. Los 2 iguales es para comparar el valor y el tipo
        $html .= "<p class='no-categorias'>No hay categorias disponibles.</p>";
    } else {
        while($tupla = $datos->fetch_array()) {
            $html .= '<div class="categoria">';
            $html .= '<a href="categorias.php?categoria='.$tupla['cod_categoria'].'">'.$tupla[0].'<a>';
            $html .= '<form action="categorias.php" method="get">';
            $html .= '<input type="hidden" name="categoria" value="'.$tupla[0].'">';
            $html .= '</form>';
            $html .= '</div>';
        }
    }
    $html .= '</div>';
    return $html;
}

$datos = buscar_categorias($conexion);
$html = mostrar_categorias($datos);

?>

<!DOCTYPE php>
<php lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katafy 🤑🙏 - HOME</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../css/style.css">

<body>
    <header class="header-container">
        <div class="logo-container">
            <img src="../imagenes/logo.png" width="50px" height="50px" alt="Logo Katafy">
            <h1 class="logo">Katafy</h1>
        </div>
        <div class="header-center">
            Bienvenido a Katafy!
        </div>
        <div class="botones-container">
            <a href="perfil.php" class="boton">Perfil</a>
            <a href="../php/logout.php" class="boton">Cerrar sesión</a>
        </div>
    </header>

    <main class="main-container">
        <section class="productos-section"><br>
            <h2 class="section-title">CATEGORIAS</h2>
            <?php echo $html; ?>
        </section><hr>
        <h2 class="section-title">¿Tienes alguna pregunta para nosotros o sugerirnos algo?</h2>
        <p>¡No dudes en ponerte en contacto con nosotros!</p>
        <p>Numero de contacto: +34 612 934 092</p>
        <p>Correo electrónico: 
            <a href="mailto:katafy@x.com" style="color: orange;">soporte@katafy.com</a>
        </p>
        <hr>
        <h2 class="section-title">¿Quieres saber más sobre nosotros?</h2>
        <p>Aquí tienes nuestras redes sociales:</p>
        <div class="social-icons">
            <a href="https://www.instagram.com/" target="_blank" aria-label="Instagram">
                <i class="fab fa-instagram"></i>
            </a>
            <a href="https://www.facebook.com/" target="_blank" aria-label="Facebook">
                <i class="fab fa-facebook"></i>
            </a>
            <a href="https://twitter.com" target="_blank" aria-label="Twitter">
                <i class="fab fa-twitter"></i>
            </a>
            <a href="https://www.youtube.com/watch?v=dMXJHw2z8s4&list=PLh72esyNp9jtzbToL5XCOOfSj5yomouOR" alt="Cortesia de Lucas" target="_blank" aria-label="YouTube">
                <i class="fab fa-youtube"></i>
            </a>
        </div>
    </main>

    <footer class="footer">
        <p>&copy; 2025 Katafy. Todos los derechos reservados.</p>
        <p>Desarrollado por d.catalá</p>
    </footer>
</body>