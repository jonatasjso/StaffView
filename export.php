<?php
require_once 'db/config.php';

// Verificar se é uma requisição POST ou GET
if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['export'])) {

    // Filtros (opcional)
    $filtro = $_GET['filtro'] ?? 'all';

    // Construir query baseada no filtro
    $query = "SELECT efetivo, subdivisao, localizacao, servico, missao, ferias, recesso, aniversario, status FROM funcionarios";

    $params = [];
    $conditions = [];

    if ($filtro !== 'all') {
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

        if ($filtro === 'aniversario') {
            // Filtro complexo para aniversariantes
            $conditions[] = "MONTH(STR_TO_DATE(CONCAT('2000-', 
                CASE 
                    WHEN aniversario LIKE '%jan%' THEN '01'
                    WHEN aniversario LIKE '%fev%' THEN '02'
                    WHEN aniversario LIKE '%mar%' THEN '03'
                    WHEN aniversario LIKE '%abr%' THEN '04'
                    WHEN aniversario LIKE '%mai%' THEN '05'
                    WHEN aniversario LIKE '%jun%' THEN '06'
                    WHEN aniversario LIKE '%jul%' THEN '07'
                    WHEN aniversario LIKE '%ago%' THEN '08'
                    WHEN aniversario LIKE '%set%' THEN '09'
                    WHEN aniversario LIKE '%out%' THEN '10'
                    WHEN aniversario LIKE '%nov%' THEN '11'
                    WHEN aniversario LIKE '%dez%' THEN '12'
                END, '-', SUBSTRING_INDEX(aniversario, '/', 1)), '%Y-%m-%d')) = :mes";
            $params[':mes'] = $mesAtual;
        } elseif ($filtro === 'dt') {
            $conditions[] = "subdivisao LIKE :dt";
            $params[':dt'] = '%D.T%';
        } elseif ($filtro === 'mnt') {
            $conditions[] = "subdivisao LIKE :mnt";
            $params[':mnt'] = '%MNT%';
        }
    }

    if (!empty($conditions)) {
        $query .= " WHERE " . implode(" AND ", $conditions);
    }

    $query .= " ORDER BY efetivo";

    // Preparar e executar a query
    $stmt = $pdo->prepare($query);
    $stmt->execute($params);
    $funcionarios = $stmt->fetchAll();

    // Configurar headers para download
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=efetivo-etic-' . date('Y-m-d') . '.csv');

    // Criar output stream
    $output = fopen('php://output', 'w');

    // Adicionar BOM para UTF-8 (Excel)
    fwrite($output, "\xEF\xBB\xBF");

    // Cabeçalhos do CSV
    $headers = [
        'EFETIVO',
        'SUBDIVISÃO',
        'LOCALIZAÇÃO',
        'SERVIÇO',
        'MISSÃO',
        'FÉRIAS',
        'RECESSO',
        'ANIVERSÁRIO',
        'STATUS'
    ];

    fputcsv($output, $headers, ';');

    // Dados
    foreach ($funcionarios as $func) {
        $row = [
            $func['efetivo'],
            $func['subdivisao'],
            $func['localizacao'],
            $func['servico'],
            $func['missao'],
            $func['ferias'],
            $func['recesso'],
            $func['aniversario'],
            $func['status']
        ];
        fputcsv($output, $row, ';');
    }

    fclose($output);
    exit;
} else {
    // Se não for uma requisição de exportação, redirecionar para index
    header('Location: index.php');
    exit;
}
