<?php

$host = "db";
$user = "root";
$pass = "root";
$db   = "cadastro";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Erro na conexão: " . $conn->connect_error);
}

$sql = "CREATE TABLE IF NOT EXISTS pessoas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100),
    sobrenome VARCHAR(100),
    endereco VARCHAR(255)
)";

$conn->query($sql);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nome = $_POST['nome'];
    $sobrenome = $_POST['sobrenome'];
    $endereco = $_POST['endereco'];

    $sql = "INSERT INTO pessoas (nome, sobrenome, endereco)
            VALUES ('$nome', '$sobrenome', '$endereco')";

    if ($conn->query($sql) === TRUE) {
        $mensagem = "Cadastro realizado com sucesso!";
    } else {
        $mensagem = "Erro ao cadastrar!";
    }
}

$resultado = $conn->query("SELECT * FROM pessoas ORDER BY id DESC");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

<meta charset="UTF-8">

<title>Cadastro de Pessoas</title>

<style>

    *{
        margin:0;
        padding:0;
        box-sizing:border-box;
        font-family: Arial, Helvetica, sans-serif;
    }

    body{
        background: #f4f6f9;
        display:flex;
        justify-content:center;
        align-items:center;
        min-height:100vh;
        padding:30px;
    }

    .container{
        width:100%;
        max-width:900px;
        background:white;
        border-radius:12px;
        padding:30px;
        box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }

    h1{
        text-align:center;
        margin-bottom:25px;
        color:#333;
    }

    form{
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:20px;
        margin-bottom:30px;
    }

    .full{
        grid-column:1 / 3;
    }

    input{
        width:100%;
        padding:12px;
        border:1px solid #ccc;
        border-radius:8px;
        font-size:15px;
    }

    button{
        background:#2563eb;
        color:white;
        border:none;
        padding:14px;
        border-radius:8px;
        cursor:pointer;
        font-size:16px;
        transition:0.3s;
    }

    button:hover{
        background:#1d4ed8;
    }

    .mensagem{
        background:#dcfce7;
        color:#166534;
        padding:12px;
        border-radius:8px;
        margin-bottom:20px;
        text-align:center;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    table th{
        background:#2563eb;
        color:white;
        padding:12px;
    }

    table td{
        padding:12px;
        border-bottom:1px solid #ddd;
    }

    table tr:hover{
        background:#f1f5f9;
    }

</style>

</head>

<body>

<div class="container">

    <h1>Cadastro de Pessoas</h1>

    <?php if(isset($mensagem)) { ?>
        <div class="mensagem">
            <?php echo $mensagem; ?>
        </div>
    <?php } ?>

    <form method="POST">

        <div>
            <input type="text" name="nome" placeholder="Nome" required>
        </div>

        <div>
            <input type="text" name="sobrenome" placeholder="Sobrenome" required>
        </div>

        <div class="full">
            <input type="text" name="endereco" placeholder="Endereço" required>
        </div>

        <div class="full">
            <button type="submit">
                Cadastrar
            </button>
        </div>

    </form>

    <table>

        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Sobrenome</th>
                <th>Endereço</th>
            </tr>
        </thead>

        <tbody>

        <?php while($linha = $resultado->fetch_assoc()) { ?>

            <tr>
                <td><?php echo $linha['id']; ?></td>
                <td><?php echo $linha['nome']; ?></td>
                <td><?php echo $linha['sobrenome']; ?></td>
                <td><?php echo $linha['endereco']; ?></td>
            </tr>

        <?php } ?>

        </tbody>

    </table>

</div>

</body>
</html>
