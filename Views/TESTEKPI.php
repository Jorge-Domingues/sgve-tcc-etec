<?php
include('../Config/validar.php');
exigirPermissaoMinima('nivel 2');
include('../Config/DB_CONFIG.php');
date_default_timezone_set('America/Sao_Paulo');




// ── Endpoint JSON para o fetch do gráfico ──────────────────────────────────
// IMPORTANTE: include do menu fica ABAIXO deste bloco para não poluir o JSON
if (isset($_GET['data'])) {
    header('Content-Type: application/json');
    $data = $_GET['data'];
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $data)) { echo json_encode([]); exit; }

    $sql = "SELECT
                h.hora,
                COUNT(o.sensor_id) AS vagas
            FROM (
                SELECT 0 AS hora UNION SELECT 1 UNION SELECT 2 UNION SELECT 3
                UNION SELECT 4 UNION SELECT 5 UNION SELECT 6 UNION SELECT 7
                UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11
                UNION SELECT 12 UNION SELECT 13 UNION SELECT 14 UNION SELECT 15
                UNION SELECT 16 UNION SELECT 17 UNION SELECT 18 UNION SELECT 19
                UNION SELECT 20 UNION SELECT 21 UNION SELECT 22 UNION SELECT 23
            ) AS h
            LEFT JOIN historico_ocupacao o
                ON DATE(o.inicio_ocupacao) <= ?
               AND DATE(o.fim_ocupacao)   >= ?
               AND HOUR(o.inicio_ocupacao) <= h.hora
               AND HOUR(o.fim_ocupacao)   >= h.hora
            GROUP BY h.hora
            ORDER BY h.hora ASC";

    $stmt = $con->prepare($sql);
    $stmt->bind_param('ss', $data, $data);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = [];
    while ($row = $result->fetch_assoc()) {
        $rows[] = ['hora' => str_pad($row['hora'], 2, '0', STR_PAD_LEFT) . 'h', 'vagas' => (int)$row['vagas']];
    }
    echo json_encode($rows);
    exit;
}

// Só inclui o menu quando não é uma requisição JSON
include_once('Partials/menu.php');

// ── KPIs PHP ───────────────────────────────────────────────────────────────
$totalSensores  = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS n FROM sensores"))['n'] ?? 0;
$vagasOcupadas  = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS n FROM sensores WHERE Status = 1"))['n'] ?? 0;
$vagasLivres    = $totalSensores - $vagasOcupadas;
$taxaOcupacao   = $totalSensores > 0 ? round(($vagasOcupadas / $totalSensores) * 100) : 0;

$rowMedia       = mysqli_fetch_assoc(mysqli_query($con, "SELECT ROUND(AVG(TIMESTAMPDIFF(MINUTE, inicio_ocupacao, fim_ocupacao))) AS media FROM historico_ocupacao"));
$mediaMinutos   = $rowMedia['media'] ?? 0;
$mediaFormatada = ($mediaMinutos >= 60)
    ? floor($mediaMinutos / 60) . 'h ' . ($mediaMinutos % 60) . 'min'
    : $mediaMinutos . ' min';

$hoje           = date('Y-m-d');
$rowTop         = mysqli_fetch_assoc(mysqli_query($con, "SELECT sensor_id, COUNT(*) AS usos FROM historico_ocupacao WHERE DATE(inicio_ocupacao) = '$hoje' GROUP BY sensor_id ORDER BY usos DESC LIMIT 1"));
$topSensor      = $rowTop ? 'Sensor ' . $rowTop['sensor_id'] : '—';
$topSensorUsos  = $rowTop['usos'] ?? 0;

$rowUsos        = mysqli_fetch_assoc(mysqli_query($con, "SELECT COUNT(*) AS n FROM historico_ocupacao WHERE DATE(inicio_ocupacao) = '$hoje'"));
$usosHoje       = $rowUsos['n'] ?? 0;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Métricas · KPI</title>
    <link rel="stylesheet" href="../Assets/CSS/style.css">
</head>
<body class="kpi-page">

<div class="page-wrapper">
<!-- Page Header -->
<div class="page-header">
    <div>
        <h1><img src="/Assets/icons/bootstrap-icons-1.13.1/bar-chart-line-fill.svg" style="filter: brightness(0) invert(1); width: 22px; vertical-align: middle; margin-right: 8px;">Métricas · KPI</h1>
        <p>Monitoramento de ocupação do estacionamento</p>
    </div>
    <div class="date-wrapper">
        <img src="/Assets/icons/bootstrap-icons-1.13.1/calendar-event.svg" style="filter: brightness(0) invert(1); width: 18px; vertical-align: middle; margin-right: 5px;">
        <input type="date" id="dataSelecionada" value="<?= date('Y-m-d') ?>">
    </div>
</div>

<!-- KPI Row 1 -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.85)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="3"/>
                <path d="M9 17V7h4a3 3 0 0 1 0 6H9"/>
            </svg>
        </div>
        <div class="kpi-value"><?= $totalSensores ?></div>
        <div class="kpi-label">Total de Vagas</div>
    </div>
    <div class="kpi-card accent-red">
        <div class="kpi-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#f87171" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <line x1="9" y1="9" x2="15" y2="15"/>
                <line x1="15" y1="9" x2="9" y2="15"/>
            </svg>
        </div>
        <div class="kpi-value"><?= $vagasOcupadas ?></div>
        <div class="kpi-label">Vagas Ocupadas</div>
    </div>
    <div class="kpi-card accent-green">
        <div class="kpi-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/>
                <polyline points="9 12 11 14 15 10"/>
            </svg>
        </div>
        <div class="kpi-value"><?= $vagasLivres ?></div>
        <div class="kpi-label">Vagas Livres</div>
    </div>
    <div class="kpi-card accent-yellow">
        <div class="kpi-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#facc15" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="18" y1="20" x2="18" y2="10"/>
                <line x1="12" y1="20" x2="12" y2="4"/>
                <line x1="6"  y1="20" x2="6"  y2="14"/>
                <line x1="2"  y1="20" x2="22" y2="20"/>
            </svg>
        </div>
        <div class="kpi-value"><?= $taxaOcupacao ?>%</div>
        <div class="kpi-label">Taxa de Ocupação</div>
    </div>
</div>

<!-- KPI Row 2 -->
<div class="kpi-grid">
    <div class="kpi-card accent-cyan">
        <div class="kpi-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#22d3ee" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="13" r="8"/>
                <polyline points="12 9 12 13 15 13"/>
                <line x1="9" y1="2" x2="15" y2="2"/>
            </svg>
        </div>
        <div class="kpi-value sm"><?= $mediaFormatada ?></div>
        <div class="kpi-label">Tempo Médio de Ocupação</div>
    </div>
    <div class="kpi-card accent-gold">
        <div class="kpi-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fb923c" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M8 21h8M12 17v4"/>
                <path d="M17 3h3a1 1 0 0 1 1 1v1a4 4 0 0 1-4 4h-.5"/>
                <path d="M7 3H4a1 1 0 0 0-1 1v1a4 4 0 0 0 4 4h.5"/>
                <path d="M7 3h10v7a5 5 0 0 1-10 0V3z"/>
            </svg>
        </div>
        <div class="kpi-value sm"><?= $topSensor ?></div>
        <div class="kpi-label">Mais Usado Hoje · <?= $topSensorUsos ?> vez<?= $topSensorUsos != 1 ? 'es' : '' ?></div>
    </div>
    <div class="kpi-card accent-blue">
        <div class="kpi-icon-wrap">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#818cf8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="1 4 1 10 7 10"/>
                <polyline points="23 20 23 14 17 14"/>
                <path d="M20.49 9A9 9 0 0 0 5.64 5.64L1 10M23 14l-4.64 4.36A9 9 0 0 1 3.51 15"/>
            </svg>
        </div>
        <div class="kpi-value"><?= $usosHoje ?></div>
        <div class="kpi-label">Rotatividade Hoje</div>
    </div>
</div>

<!-- Chart -->
<div class="chart-panel">
    <div class="chart-panel-header">
        <div>
            <h2>Ocupação por Hora</h2>
            <span>Vagas ocupadas ao longo do dia selecionado</span>
        </div>
        <div class="legend-item"><div class="dot"></div> Vagas ocupadas</div>
    </div>
    <div class="chart-wrap">
        <div id="loader"><div class="spinner"></div> Carregando dados…</div>
        <div id="nodata">
            <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="rgba(240,255,255,0.4)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" style="margin-bottom:6px">
                <path d="M22 16.92V19a2 2 0 0 1-2.18 2A19.79 19.79 0 0 1 3 5.18 2 2 0 0 1 5 3h2.09a2 2 0 0 1 2 1.72c.13.96.37 1.9.72 2.81a2 2 0 0 1-.45 2.11L8.91 10a16 16 0 0 0 5.09 5.09l.36-.45a2 2 0 0 1 2.11-.45c.9.35 1.85.59 2.81.72A2 2 0 0 1 21 17z"/>
                <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
            Nenhum dado para esta data
        </div>
        <canvas id="graficoOcupacao"></canvas>
    </div>
</div>

<!-- Status -->
<div class="status-bar">
    <div class="status-dot"></div>
    Atualizado em <?= date('d/m/Y \à\s H:i') ?>
</div>

<script src="../Assets/JS/chart.js"></script>
<script>
let chart;

function carregarGrafico(data) {
    const canvas = document.getElementById('graficoOcupacao');
    const loader = document.getElementById('loader');
    const nodata = document.getElementById('nodata');

    loader.style.display  = 'flex';
    nodata.style.display  = 'none';
    canvas.style.display  = 'none';
    if (chart) { chart.destroy(); chart = null; }

    fetch(`TESTEKPI.php?data=${data}`)
        .then(r => r.json())
        .then(dados => {
            loader.style.display = 'none';

            const temDados = dados.some(d => d.vagas > 0);
            if (!temDados) { nodata.style.display = 'flex'; return; }

            canvas.style.display = 'block';

            const horas = dados.map(d => d.hora);
            const vagas = dados.map(d => d.vagas);
            const maxY  = Math.max(...vagas, 1);
            const ctx   = canvas.getContext('2d');

            const grad = ctx.createLinearGradient(0, 0, 0, 290);
            grad.addColorStop(0,  'rgba(255,255,255,0.30)');
            grad.addColorStop(1,  'rgba(255,255,255,0.02)');

            chart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: horas,
                    datasets: [{
                        label: 'Vagas ocupadas',
                        data: vagas,
                        borderColor: 'rgba(255,255,255,0.85)',
                        pointBackgroundColor: '#fff',
                        pointBorderColor: 'rgba(42,123,155,0.8)',
                        pointBorderWidth: 2,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        backgroundColor: grad,
                        borderWidth: 2,
                        tension: 0.4,
                        fill: true
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: { duration: 700, easing: 'easeInOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(30,60,90,0.85)',
                            borderColor: 'rgba(255,255,255,0.2)',
                            borderWidth: 1,
                            titleColor: '#ffffff',
                            bodyColor: 'rgba(240,255,255,0.75)',
                            padding: 12,
                            cornerRadius: 10,
                            callbacks: {
                                label: ctx => ` ${ctx.parsed.y} vagas ocupadas`
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { color: 'rgba(255,255,255,0.06)', drawBorder: false },
                            ticks: { color: 'rgba(240,255,255,0.6)', font: { family: 'Inter', size: 11 } }
                        },
                        y: {
                            beginAtZero: true,
                            max: maxY + 1,
                            grid: { color: 'rgba(255,255,255,0.07)', drawBorder: false },
                            ticks: {
                                color: 'rgba(240,255,255,0.6)',
                                font: { family: 'Inter', size: 11 },
                                precision: 0, stepSize: 1
                            }
                        }
                    }
                }
            });
        })
        .catch(() => {
            loader.style.display = 'none';
            nodata.style.display = 'flex';
        });
}

const inputData = document.getElementById('dataSelecionada');
carregarGrafico(inputData.value);
inputData.addEventListener('change', () => carregarGrafico(inputData.value));
</script>
</div><!-- /.page-wrapper -->
</body>
</html>
