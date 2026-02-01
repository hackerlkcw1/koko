<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('max_execution_time', 120);

if (!isset($_SESSION['xtream_url'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Não autenticado']);
    exit;
}

$baseUrl = $_SESSION['xtream_url'];
$username = $_SESSION['xtream_username'];
$password = $_SESSION['xtream_password'];

function xtreamRequest($url) {
    // Cache simples em sessão
    $cacheKey = md5($url);
    if (isset($_SESSION['cache'][$cacheKey]) && 
        time() - $_SESSION['cache'][$cacheKey]['time'] < 300) { // 5 minutos
        return $_SESSION['cache'][$cacheKey]['data'];
    }
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 90);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 30);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, array(
        'User-Agent: Mozilla/5.0',
        'Accept: application/json',
        'Connection: keep-alive'
    ));
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200 && $response) {
        $decoded = json_decode($response, true);
        if (json_last_error() === JSON_ERROR_NONE) {
            // Salvar no cache
            if (!isset($_SESSION['cache'])) $_SESSION['cache'] = array();
            $_SESSION['cache'][$cacheKey] = array(
                'time' => time(),
                'data' => $decoded
            );
            return $decoded;
        }
    }
    
    return null;
}

$section = isset($_GET['section']) ? $_GET['section'] : '';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: public, max-age=300');

switch ($section) {
    case 'live':
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_live_streams';
        $data = xtreamRequest($url);
        echo json_encode($data ?: []);
        break;
        
    case 'movies':
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_vod_streams';
        $data = xtreamRequest($url);
        echo json_encode($data ?: []);
        break;
        
    case 'series':
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_series';
        $data = xtreamRequest($url);
        echo json_encode($data ?: []);
        break;
        
    case 'serie_info':
        // Informações da série
        if (!isset($_GET['serie_id'])) {
            echo json_encode(['error' => 'ID da série não fornecido']);
            exit;
        }
        
        $serieId = intval($_GET['serie_id']);
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_series_info&series_id=' . $serieId;
        $data = xtreamRequest($url);
        
        echo json_encode($data ?: ['error' => 'Série não encontrada']);
        break;
        
    case 'live_categories':
        // Categorias de canais ao vivo
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_live_categories';
        $data = xtreamRequest($url);
        
        echo json_encode($data ?: []);
        break;
        
    case 'vod_categories':
        // Categorias de filmes
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_vod_categories';
        $data = xtreamRequest($url);
        
        echo json_encode($data ?: []);
        break;
        
    case 'series_categories':
        // Categorias de séries
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_series_categories';
        $data = xtreamRequest($url);
        
        echo json_encode($data ?: []);
        break;
        
    case 'epg':
        // EPG para canal ao vivo
        if (!isset($_GET['stream_id'])) {
            echo json_encode(['error' => 'ID do stream não fornecido']);
            exit;
        }
        
        $streamId = intval($_GET['stream_id']);
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_simple_data_table&stream_id=' . $streamId;
        $data = xtreamRequest($url);
        
        echo json_encode($data ?: []);
        break;
        
    case 'vod_info':
        // Informações do filme
        if (!isset($_GET['vod_id'])) {
            echo json_encode(['error' => 'ID do filme não fornecido']);
            exit;
        }
        
        $vodId = intval($_GET['vod_id']);
        $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . 
               '&password=' . urlencode($password) . '&action=get_vod_info&vod_id=' . $vodId;
        $data = xtreamRequest($url);
        
        echo json_encode($data ?: ['error' => 'Filme não encontrado']);
        break;
        
    default:
        http_response_code(400);
        echo json_encode(['error' => 'Seção inválida']);
        break;
}
