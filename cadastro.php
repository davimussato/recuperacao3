<?php
// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Pega os dados do formulário
    $nome = $_POST['nome'];
    $matricula = $_POST['matricula'];
    $funcao = $_POST['funcao'];

    // Cria um array com os dados
    $novo_usuario = array(
        'nome' => $nome,
        'matricula' => $matricula,
        'funcao' => $funcao
    );

    // Lê os dados existentes no arquivo JSON
    $usuarios = json_decode(file_get_contents('usuarios.json'), true);

    // Se não houver dados ainda, cria um array vazio
    if (!$usuarios) {
        $usuarios = [];
    }

    
    $usuarios[] = $novo_usuario;

    
    file_put_contents('usuarios.json', json_encode($usuarios, JSON_PRETTY_PRINT));

    echo "<p>Usuário cadastrado com sucesso!</p>";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Usuário</title>
</head>
<body>
    <h2>Cadastro de Usuário</h2>
    <form method="POST" action="">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="matricula">Matrícula:</label>
        <input type="text" id="matricula" name="matricula" required><br><br>

        <label for="funcao">Função:</label>
        <input type="text" id="funcao" name="funcao" required><br><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
