<?php

echo "<h1>Mensagens Recebidas</h1>";

if (file_exists("mensagens.txt")) {

    echo "<pre>";
    echo htmlspecialchars(
        file_get_contents("mensagens.txt")
    );
    echo "</pre>";

} else {

    echo "Nenhuma mensagem recebida.";

}

?>