<?php include "conexao.php"; ?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta de Produtos</title>
    <style>
        body { font-family: Arial, sans-serif; background: #eef2f7; text-align: center; }
        h1 { color: #333; }
        table { margin: auto; border-collapse: collapse; width: 80%; background: white; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        th, td { padding: 12px; border: 1px solid #ddd; }
        th { background: #007BFF; color: white; }
        tr:nth-child(even) { background: #f2f2f2; }
        .btn-home { display: inline-block; margin-top: 20px; padding: 10px 20px; background: #007BFF; color: white; text-decoration: none; border-radius: 5px; }
        .btn-home:hover { background: #0056b3; }
    </style>
</head>
<body>
    <h1>Lista de Produtos</h1>
    <table>
        <tr>
            <th>Código</th>
            <th>Produto</th>
            <th>Data de Validade</th>
            <th>Preço</th>
        </tr>

        <?php
        $sql = "SELECT * FROM produtos";
        $stmt = $pdo->query($sql);

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . $row['codigo'] . "</td>";
            echo "<td>" . $row['produto'] . "</td>";
            echo "<td>" . $row['data_validade'] . "</td>";
            echo "<td>R$ " . number_format($row['preco'], 2, ',', '.') . "</td>";
            echo "</tr>";
        }
        ?>
    </table>
    <a class="btn-home" href="index.php">🏠 Voltar para Home</a>
</body>
</html>