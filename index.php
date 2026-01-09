<?php

function calcularOrcamento($largura, $altura, $material, $vidro, $montagem = false, $distancia = 0) {
   
    if ($largura < 0.5 || $largura > 3) {
        return "Largura inválida. Deve estar entre 50cm e 3 metros.";
    }
    if ($altura < 0.3 || $altura > 2) {
        return "Altura inválida. Deve estar entre 30cm e 2 metros.";
    }

  
    $preco_material = [
        'madeira' => 30,
        'aluminio' => 40,
        'pvc' => 50
    ];

    $preco_vidro = [
        'simples' => 20,
        'duplo' => 30
    ];

    $preco_montagem = 25;
    $preco_deslocacao = 5;
    $iva = 0.23;

    $area = $largura * $altura;
    $perimetro = 2 * ($largura + $altura);

    if (!isset($preco_material[$material]) || !isset($preco_vidro[$vidro])) {
        return "Escolha inválida.";
    }

    $valor_material = $perimetro * $preco_material[$material];
    $valor_vidro = $area * $preco_vidro[$vidro];
    $valor_montagem = $montagem ? $preco_montagem : 0;
    $valor_deslocacao = $distancia * $preco_deslocacao;

    $subtotal = $valor_material + $valor_vidro + $valor_montagem + $valor_deslocacao;
    $total = $subtotal * (1 + $iva);

    return [
        'valor_material' => round($valor_material, 2),
        'valor_vidro' => round($valor_vidro, 2),
        'valor_montagem' => round($valor_montagem, 2),
        'valor_deslocacao' => round($valor_deslocacao, 2),
        'subtotal' => round($subtotal, 2),
        'total_com_iva' => round($total, 2)
    ];
}

$resultado = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $largura = floatval($_POST['largura']);
    $altura = floatval($_POST['altura']);
    $material = $_POST['material'];
    $vidro = $_POST['vidro'];
    $montagem = isset($_POST['montagem']);
    $distancia = floatval($_POST['distancia']);

    $resultado = calcularOrcamento($largura, $altura, $material, $vidro, $montagem, $distancia);
}
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title>Lets Do It 6</title>
    <link rel="stylesheet" href="estilo.css">
</head>
<body>
    <div class="container">
        <h1>Orçamento Online - Janelas XPTO</h1>
        <form method="post" action="">
            <label>Largura (m):
                <input type="number" step="0.01" name="largura" required>
            </label>

            <label>Altura (m):
                <input type="number" step="0.01" name="altura" required>
            </label>

            <label>Material:
                <select name="material" required>
                    <option value="madeira">Madeira</option>
                    <option value="aluminio">Alumínio</option>
                    <option value="pvc">PVC</option>
                </select>
            </label>

            <label>Vidro:
                <select name="vidro" required>
                    <option value="simples">Simples</option>
                    <option value="duplo">Duplo</option>
                </select>
            </label>

            <label>
                <input type="checkbox" name="montagem"> Montagem
            </label>

            <label>Distância da entrega (km):
                <input type="number" step="1" name="distancia" value="0">
            </label>

            <button type="submit">Calcular Orçamento</button>
        </form>

        <?php if ($resultado): ?>
            <div class="resultado">
                <?php if (is_string($resultado)): ?>
                    <p class="erro"><?= $resultado ?></p>
                <?php else: ?>
                    <h2>Resumo do Orçamento:</h2>
                    <ul>
                        <li>Material: €<?= $resultado['valor_material'] ?></li>
                        <li>Vidro: €<?= $resultado['valor_vidro'] ?></li>
                        <li>Montagem: €<?= $resultado['valor_montagem'] ?></li>
                        <li>Deslocação: €<?= $resultado['valor_deslocacao'] ?></li>
                        <li>Subtotal: €<?= $resultado['subtotal'] ?></li>
                        <li>Total com IVA (23%): €<?= $resultado['total_com_iva'] ?></li>
                    </ul>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
