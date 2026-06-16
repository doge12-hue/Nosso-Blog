<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST["nome"];
    $email = $_POST["email"];
    $mensagem = $_POST["mensagem"];

    $texto = "=========================\n";
    $texto .= "Nome: $nome\n";
    $texto .= "Email: $email\n";
    $texto .= "Mensagem: $mensagem\n";
    $texto .= "Data: " . date("d/m/Y H:i:s") . "\n";
    $texto .= "=========================\n\n";

    file_put_contents(
        "mensagens.txt",
        $texto,
        FILE_APPEND
    );

    echo "
    <h2>Mensagem enviada com sucesso!</h2>
    <a href='contato.php'>Voltar</a>
    ";
}
?>