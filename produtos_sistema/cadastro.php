<?php include "conexao.php"; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cadastro de Produto</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f9f9f9; text-align: center; }
        h1 { color: #444; }
        form { background: white; padding: 20px; display: inline-block; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); text-align: left; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type=text], input[type=date], input[type=number] { padding: 8px; margin-top: 5px; width: 100%; border: 1px solid #ccc; border-radius: 5px; }
        input[type=submit] { margin-top: 15px; background: #28a745; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        input[type=submit]:hover { background: #218838; }
        .btn-home { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 5px; }
        .btn-home:hover { background: #0056b3; }
        .container { display: flex; justify-content: center; margin-top: 30px; }
    </style>
</head>
<body>
    <h1>Cadastrar Produto</h1>
    <div class="container">
        <form method="post">
            <label for="codigo">Código do Produto:</label>
            <input type="text" id="codigo" name="codigo" placeholder="Ex: P001" required>

            <label for="produto">Nome do Produto:</label>
            <input type="text" id="produto" name="produto" placeholder="Ex: Refrigerante Cola" required>

            <label for="data_validade">Data de Validade:</label>
            <input type="date" id="data_validade" name="data_validade" required>

            <label for="preco">Preço (R$):</label>
            <input type="number" id="preco" step="0.01" name="preco" placeholder="Ex: 5.50" required>

            <input type="submit" name="salvar" value="Cadastrar">
        </form>
    </div>
    <a class="btn-home" href="index.php"> Voltar para Home</a>

    <?php
    if (isset($_POST['salvar'])) {
        $codigo = $_POST['codigo'];
        $produto = $_POST['produto'];
        $data_validade = $_POST['data_validade'];
        $preco = $_POST['preco'];

        $sql = "INSERT INTO produtos (codigo, produto, data_validade, preco) 
                VALUES (:codigo, :produto, :data_validade, :preco)";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':codigo', $codigo);
        $stmt->bindParam(':produto', $produto);
        $stmt->bindParam(':data_validade', $data_validade);
        $stmt->bindParam(':preco', $preco);

        if ($stmt->execute()) {
            echo "<p style='color:green; text-align:center;'>✅ Produto cadastrado com sucesso!</p>";
        } else {
            echo "<p style='color:red; text-align:center;'>❌ Erro ao cadastrar produto.</p>";
        }
    }
    ?>
</body>
</html>