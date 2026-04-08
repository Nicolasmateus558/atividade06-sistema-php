<?php
session_start();
session_unset();    // Remove todas as variáveis de sessão
session_destroy();  // Destrói a sessão no servidor
header("Location: index.php"); // Manda pro login "limpo"
exit;
?>