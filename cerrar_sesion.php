<?php
session_start();
session_unset();
session_destroy();
header("Location: index.html"); //redirigir a la página principal.
exit();
?>