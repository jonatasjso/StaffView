<!-- 
* Informação de versão e autoria
*
* Criação:
* Autor: 3S Jônatas
* Versão inicial: 1.0
*
* Histórico de atualizações:
* Atualizado por: 3S Maclean
* Versão atual: 1.1
* Descrição da atualização: Atualização de versão e ajustes.
*
* @author 3S Jônatas
* @updatedBy 3S Maclean
* @version 1.1
 -->
<?php
require_once 'db/config.php';

// Buscar funcionários do banco de dados
$stmt = $pdo->query("SELECT * FROM funcionarios ORDER BY efetivo");
$funcionarios = $stmt->fetchAll();

// Calcular total de funcionários
$totalFuncionarios = count($funcionarios);

// Calcular aniversariantes do mês atual
$mesAtual = date('n');
$meses = [
    'jan' => 1,
    'fev' => 2,
    'mar' => 3,
    'abr' => 4,
    'mai' => 5,
    'jun' => 6,
    'jul' => 7,
    'ago' => 8,
    'set' => 9,
    'out' => 10,
    'nov' => 11,
    'dez' => 12
];

$aniversariantesMes = 0;
foreach ($funcionarios as $func) {
    if ($func['aniversario']) {
        list($dia, $mesAbrev) = explode('/', $func['aniversario']);
        $mesNumero = $meses[strtolower($mesAbrev)] ?? 0;
        if ($mesNumero == $mesAtual) {
            $aniversariantesMes++;
        }
    }
}

// Funções auxiliares
function formatarAniversario($dataStr)
{
    $mesesPortugues = [
        'jan' => 'janeiro',
        'fev' => 'fevereiro',
        'mar' => 'março',
        'abr' => 'abril',
        'mai' => 'maio',
        'jun' => 'junho',
        'jul' => 'julho',
        'ago' => 'agosto',
        'set' => 'setembro',
        'out' => 'outubro',
        'nov' => 'novembro',
        'dez' => 'dezembro'
    ];

    if (!$dataStr) return 'Não informado';
    list($dia, $mesAbrev) = explode('/', $dataStr);
    $mesCompleto = $mesesPortugues[strtolower($mesAbrev)] ?? $mesAbrev;
    return $dia . ' de ' . $mesCompleto;
}

function isAniversarianteMes($dataStr)
{
    global $mesAtual, $meses;

    if (!$dataStr) return false;
    list($dia, $mesAbrev) = explode('/', $dataStr);
    $mesNumero = $meses[strtolower($mesAbrev)] ?? 0;
    return $mesNumero == $mesAtual;
}

function extrairNome($efetivo)
{
    $partes = explode(' ', $efetivo);
    array_shift($partes); // Remove a patente
    return implode(' ', $partes);
}

function extrairPatente($efetivo)
{
    return explode(' ', $efetivo)[0];
}

// Filtragem (se houver parâmetro GET)
$filtro = $_GET['filtro'] ?? 'all';
$funcionariosFiltrados = $funcionarios;

if ($filtro != 'all') {
    $funcionariosFiltrados = array_filter($funcionarios, function ($func) use ($filtro, $mesAtual, $meses) {
        $subdivisao = strtolower($func['subdivisao']);

        switch ($filtro) {
            case 'aniversario':
                if ($func['aniversario']) {
                    list($dia, $mesAbrev) = explode('/', $func['aniversario']);
                    $mesNumero = $meses[strtolower($mesAbrev)] ?? 0;
                    return $mesNumero == $mesAtual;
                }
                return false;
            case 'dt':
                return strpos($subdivisao, 'd.t') !== false;
            case 'mnt':
                return strpos($subdivisao, 'mnt') !== false;
            default:
                return true;
        }
    });

    $funcionariosFiltrados = array_values($funcionariosFiltrados);
}
?>
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard ETIC - Efetivo</title>
    <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="css/font-poppins.css">
    <link rel="stylesheet" href="css/main.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-left">
                <div class="logo">
                    <i class="fas"></i>
                    <h1>Efetivo <span>ETIC</span></h1>
                </div>
                <div class="current-date">
                    <i class="fas fa-calendar-alt"></i>
                    <span id="currentDate">
                        <?php
                        setlocale(LC_TIME, 'pt_BR', 'pt_BR.utf-8', 'portuguese');
                        date_default_timezone_set('America/Sao_Paulo');
                        echo strftime('%A, %d de %B de %Y - %H:%M');
                        ?>
                    </span>
                </div>
            </div>
            <div class="header-right">
                <div class="stats-card">
                    <i class="fas fa-users"></i>
                    <div>
                        <h3 id="totalFuncionarios"><?php echo $totalFuncionarios; ?></h3>
                        <p>Total Efetivo</p>
                    </div>
                </div>
                <div class="stats-card">
                    <i class="fas fa-birthday-cake"></i>
                    <div>
                        <h3 id="aniversariantesMes"><?php echo $aniversariantesMes; ?></h3>
                        <p>Aniversariantes</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="dashboard-content">
            <!-- Filtros -->
            <div class="filters-section">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" id="searchInput" placeholder="Pesquisar por nome, subdivisão...">
                </div>
                <div class="filter-buttons">
                    <a href="?filtro=all" class="filter-btn <?php echo $filtro == 'all' ? 'active' : ''; ?>">Todos</a>
                    <a href="?filtro=aniversario" class="filter-btn <?php echo $filtro == 'aniversario' ? 'active' : ''; ?>">Aniversariantes</a>
                    <a href="?filtro=dt" class="filter-btn <?php echo $filtro == 'dt' ? 'active' : ''; ?>">D.T</a>
                    <a href="?filtro=mnt" class="filter-btn <?php echo $filtro == 'mnt' ? 'active' : ''; ?>">MNT</a>
                </div>
            </div>

            <!-- Carrossel de Cards -->
            <div class="carousel-section">
                <div class="carousel-header">
                    <h2><i class="fas fa-id-card"></i> Cards do Efetivo - ETIC</h2>
                    <div class="carousel-controls">
                        <button class="carousel-btn" id="prevBtn" title="Anterior">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <button class="carousel-btn" id="nextBtn" title="Próximo">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                    </div>
                </div>

                <div class="carousel-container">
                    <div class="carousel-track" id="carouselTrack">
                        <?php foreach ($funcionarios as $func): ?>
                            <div class="employee-card <?php echo isAniversarianteMes($func['aniversario']) ? 'pulse-animation' : ''; ?>">
                                <div class="card-header">
                                    <div class="employee-name"><?php echo extrairNome($func['efetivo']); ?></div>
                                    <div class="employee-rank"><?php echo extrairPatente($func['efetivo']); ?></div>
                                </div>
                                <div class="card-details">
                                    <div class="detail-item">
                                        <i class="fas fa-building"></i>
                                        <span><?php echo htmlspecialchars($func['subdivisao']); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-map-marker-alt"></i>
                                        <span><?php echo htmlspecialchars($func['localizacao']); ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <i class="fas fa-tasks"></i>
                                        <span><?php echo htmlspecialchars($func['servico']); ?></span>
                                    </div>
                                    <?php if (isAniversarianteMes($func['aniversario'])): ?>
                                        <div class="aniversario-badge">
                                            <i class="fas fa-birthday-cake"></i>
                                            Aniversário: <?php echo formatarAniversario($func['aniversario']); ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Indicadores de página -->
                <div class="carousel-dots" id="carouselDots">
                    <!-- Os dots serão gerados dinamicamente pelo JavaScript -->
                </div>

                <!-- Controle de rotação automática -->
                <div class="auto-rotate-control">
                    <label>
                        <input type="checkbox" id="autoRotate" checked>
                        <span>Rotacionar automaticamente</span>
                    </label>
                </div>
            </div>

            <!-- Tabela Detalhada -->
            <div class="table-section">
                <div class="section-header">
                    <h2><i class="fas fa-table"></i> Efetivo Completo - ETIC</h2>
                    <button class="export-btn" onclick="exportarDados()">
                        <i class="fas fa-download"></i> Exportar
                    </button>
                </div>
                <div class="table-responsive">
                    <table class="data-table" id="dataTable">
                        <thead>
                            <tr>
                                <th>EFETIVO</th>
                                <th>SUBDIVISÃO</th>
                                <th>LOCALIZAÇÃO</th>
                                <th>SERVIÇO</th>
                                <th>MISSÃO</th>
                                <th>FÉRIAS</th>
                                <th>RECESSO</th>
                                <th>ANIVERSÁRIO</th>
                                <th>STATUS</th>
                                <th>AÇÕES</th>
                            </tr>
                        </thead>
                        <tbody id="tableBody">
                            <?php foreach ($funcionariosFiltrados as $func): ?>
                                <tr <?php echo isAniversarianteMes($func['aniversario']) ? 'class="mes-atual"' : ''; ?>>
                                    <td><strong><?php echo htmlspecialchars($func['efetivo']); ?></strong></td>
                                    <td><?php echo htmlspecialchars($func['subdivisao']); ?></td>
                                    <td><?php echo htmlspecialchars($func['localizacao']); ?></td>
                                    <td><?php echo htmlspecialchars($func['servico']); ?></td>
                                    <td><?php echo htmlspecialchars($func['missao']); ?></td>
                                    <td><?php echo htmlspecialchars($func['ferias']); ?></td>
                                    <td><?php echo htmlspecialchars($func['recesso']); ?></td>
                                    <td class="<?php echo isAniversarianteMes($func['aniversario']) ? 'table-aniversario' : ''; ?>">
                                        <?php echo htmlspecialchars($func['aniversario']); ?>
                                    </td>
                                    <td><span class="status-active"><?php echo htmlspecialchars($func['status']); ?></span></td>
                                    <td class="actions-cell">
                                        <a href="editar.php?id=<?php echo $func['id']; ?>" class="action-btn edit-btn">
                                            <i class="fas fa-edit"></i> Editar
                                        </a>
                                        <a href="excluir.php?id=<?php echo $func['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Tem certeza que deseja excluir?')">
                                            <i class="fas fa-trash"></i> Excluir
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
    <script src="js/main.js"></script>
</body>

</html>