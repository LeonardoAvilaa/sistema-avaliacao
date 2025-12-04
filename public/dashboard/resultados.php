<?php
require_once __DIR__ . '/../../src/auth.php';
require_once __DIR__ . '/../../src/dispositivos.php';
require_once __DIR__ . '/../../src/resultados.php';
require_once __DIR__ . '/../../src/funcoes.php';

// garante que o usuário está autenticado
verifica_login();

// Filtro
$id_dispositivo = isset($_GET['dispositivo']) ? intval($_GET['dispositivo']) : null;

// Dados vindos da camada de lógica
$dispositivos = listar_dispositivos_ativos();
$medias = buscar_medias_por_pergunta($id_dispositivo);
$feedbacks = buscar_feedbacks($id_dispositivo);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Resultados - Painel Administrativo</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
<div class="container">
    <h1>Resultados das Avaliações</h1>
    <a href="dashboard.php">⬅ Voltar</a>
    <hr>

    <form method="GET" style="margin-bottom: 20px;">
        <label>Filtrar por dispositivo:</label>
        <select name="dispositivo" onchange="this.form.submit()">
            <option value="">Todos</option>
            <?php foreach ($dispositivos as $d): ?>
                <option value="<?= $d['id_dispositivo'] ?>" <?= ($id_dispositivo == $d['id_dispositivo']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($d['nome']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </form>

    <div class="chart-container">
        <canvas id="graficoMedias"></canvas>
    </div>

    <div class="feedbacks">
        <h2>Últimos Feedbacks</h2>
        <?php if (count($feedbacks) > 0): ?>
            <?php foreach ($feedbacks as $fb): ?>
                <p>
                    <strong><?= date('d/m/Y H:i', strtotime($fb['data_hora'])) ?></strong><br>
                    <?= htmlspecialchars($fb['feedback']) ?>
                </p>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Nenhum feedback registrado ainda.</p>
        <?php endif; ?>
    </div>
</div>

<script>
const ctx = document.getElementById('graficoMedias');


const dados = {
    labels: <?= json_encode(array_column($medias, 'texto')) ?>,
    datasets: [{
        label: 'Média das notas',
        data: <?= json_encode(array_column($medias, 'media')) ?>,
        borderWidth: 1,
        backgroundColor: '#b888ffa9',
        borderColor: '#bc8fffff'
    }]
};

new Chart(ctx, {
    type: 'bar',
    data: dados,
    options: {
        responsive: true,
        scales: { 
            y: { beginAtZero: true, 
                max: 10, 
                grid: { 
                    color: 'rgba(182, 182, 182, 1)'},
                ticks:{ stepSize: 1} 
                }
        },
    }
});

Chart.defaults.color = '#ffffffff';
Chart.defaults

</script>
</body>
</html>
