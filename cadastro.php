<?php

include_once('conexao.php'); // Inclui a conexão

?>

<?php

    // Pegando os dados do formulário
    $cpf = $_POST['cpf'];
    $nome = $_POST['name'];
    $email = $_POST['email'];
    $tel = $_POST['phone'];
    $senha = $_POST['password'];
    $datanasc = $_POST['DataNasc'];
    $endereco = $_POST['Endereco'];
    $complemento = $_POST['Complemento'];
    $estado = $_POST['Estado'];
    $cidade = $_POST['Cidade'];

    // Criando a consulta SQL para inserir no banco
    $sql = "INSERT INTO usuarios (CPF, Nome, Email, Telefone, Senha, DataNasc, Endereco, Complemento, Estado, Cidade) VALUES ('$cpf', '$nome', '$email', '$tel', '$senha', '$datanasc', '$endereco', '$complemento', '$estado', '$cidade')";

    // Executando a consulta e verificando se foi bem-sucedida
    if ($conn -> query($sql) === TRUE) {

    $id = $conn->insert_id;

    // Redireciona para a página principal com o ID
    header("Location: index.php?id=$id");
    exit;
    } 
    else
    {
        echo "Erro: " . $sql . "<br>" . $conn -> error;
    }

    // Fechando a conexão com o banco
    $conn->close();
?>