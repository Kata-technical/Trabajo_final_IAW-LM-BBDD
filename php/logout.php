<?php
if(session_status() === PHP_SESSION_ACTIVE) { //ESTO me lo puso la profe elena porque le pedi ayuda con las sesiones por un problema funcional que tenia, lo que hace es que si esta activa la sesion se destruya
    session_unset();
    session_destroy();
}


header("Location: ../html/index.html");
exit();
?>