<?php

include_once('conexao.php'); // Inclui a conexão

?>

<?php

$senha = $_POST['loginPassword'];
$usuario = $_POST['loginEmail'];

if (filter_var($usuario, FILTER_VALIDATE_EMAIL)) {
    $sql = "SELECT * FROM usuarios WHERE Email = '" . mysqli_real_escape_string($conn, $usuario) . "' LIMIT 1";
} else {
    // caso contrário, tratamos como CPF
    $sql = "SELECT * FROM usuarios WHERE CPF = '" . mysqli_real_escape_string($conn, $usuario) . "' LIMIT 1";
}

$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) > 0) {
    $usuario = mysqli_fetch_assoc($result);


    if ($senha === $usuario['Senha'])
    {
        
        $id = $usuario['ID'];

        header("Location: index.php?id=$id");
        exit();
    }
    else
    {
        echo "Senha incorreta.";
    }
}
else
{
    echo "Usuário não encontrado.";
}

// Fechar conexão
mysqli_close($conn);

?>