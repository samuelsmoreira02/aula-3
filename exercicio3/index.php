<?php
require_once 'funcoes.php';

$base_url = "https://parallelum.com.br/fipe/api/v1/carros/marcas";

$marca_id  = $_GET['marca']  ?? null;
$modelo_id = $_GET['modelo'] ?? null;
$ano_id    = $_GET['ano']    ?? null;

if ($ano_id && $modelo_id && $marca_id) {
    $dados = consultarAPI(url: "$base_url/$marca_id/modelos/$modelo_id/anos/$ano_id");
    $titulo = "Preço Final FIPE";
} elseif ($modelo_id && $marca_id) {
    $dados = consultarAPI(url: "$base_url/$marca_id/modelos/$modelo_id/anos");
    $titulo = "Escolha o Ano";
} elseif ($marca_id) {
    $resultado = consultarAPI(url: "$base_url/$marca_id/modelos");
    $dados = $resultado['modelos'];
    $titulo = "Escolha o Modelo";
} else {
    $dados = consultarAPI(url: $base_url);
    $titulo = "Marcas de Carros";
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Consulta Tabela FIPE</title>
    <style>
        body { font-family: sans-serif; padding: 20px; line-height: 1.6; }
        .card { border: 1px solid #ddd; padding: 15px; border-radius: 8px; max-width: 500px; }
        a { color: #007bff; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <h1><?php echo $titulo; ?></h1>

    <div class="content">
        <?php if ($ano_id):?>
            <div class="card">
                <p><strong>Veículo:</strong> <?php echo $dados['Modelo']; ?></p>
                <p><strong>Marca:</strong> <?php echo $dados['Marca']; ?></p>
                <p><strong>Valor:</strong> <?php echo $dados['Valor']; ?></p>
                <p><strong>Combustível:</strong> <?php echo $dados['Combustivel']; ?></p>
            </div>
            <br><a href="index.php">← Voltar ao início</a>

        <?php else: ?>
            <ul>
                <?php foreach ($dados as $item): 
                    if ($modelo_id) $link = "index.php?marca=$marca_id&modelo=$modelo_id&ano=" . $item['codigo'];
                    elseif ($marca_id) $link = "index.php?marca=$marca_id&modelo=" . $item['codigo'];
                    else $link = "index.php?marca=" . $item['codigo'];
                ?>
                    <li><a href="<?php echo $link; ?>"><?php echo $item['nome']; ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php if ($marca_id) echo '<a href="index.php">← Voltar</a>'; ?>
        <?php endif; ?>
    </div>

</body>
</html>