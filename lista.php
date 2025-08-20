<?php

$usuarios = json_decode(file_get_contents('usuarios.json'), true);

if ($usuarios && count($usuarios) > 0) {
    echo "<h2>Usuários Cadastrados</h2>";
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Matrícula</th>
                <th>Função</th>
            </tr>";

    
    foreach ($usuarios as $index => $usuario) {
        echo "<tr>
                <td>" . ($index + 1) . "</td>
                <td>" . htmlspecialchars($usuario['nome']) . "</td>
                <td>" . htmlspecialchars($usuario['matricula']) . "</td>
                <td>" . htmlspecialchars($usuario['funcao']) . "</td>
              </tr>";
    }

    echo "</table>";
} else {
    echo "<p>Nenhum usuário cadastrado.</p>";
}
?>
