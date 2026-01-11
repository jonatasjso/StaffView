<?php
// config.php
session_start();

// Configurações do banco de dados
define('DB_HOST', 'localhost');
define('DB_NAME', 'db_etic_contratos');
define('DB_USER', 'root');  // Altere conforme seu ambiente
define('DB_PASS', 'Makuxi@23ka');      // Altere conforme seu ambiente

// Timezone
date_default_timezone_set('America/Sao_Paulo');

// Conexão PDO com tratamento de erros
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // Em produção, você pode querer logar o erro em vez de exibir
    error_log("Erro de conexão: " . $e->getMessage());
    die("Erro na conexão com o banco de dados. Por favor, tente novamente mais tarde.");
}

// Função de segurança para sanitizar inputs
function sanitize($data)
{
    return htmlspecialchars(strip_tags(trim($data)), ENT_QUOTES, 'UTF-8');
}

// Função para redirecionar com mensagem
function redirectWithMessage($url, $type, $message)
{
    $_SESSION['flash_message'] = [
        'type' => $type,
        'text' => $message
    ];
    header("Location: $url");
    exit();
}

// Verificar se há mensagem flash
function getFlashMessage()
{
    if (isset($_SESSION['flash_message'])) {
        $message = $_SESSION['flash_message'];
        unset($_SESSION['flash_message']);
        return $message;
    }
    return null;
}
