<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

function xtreamRequest($baseUrl, $username, $password, $endpoint) {
    $url = rtrim($baseUrl, '/') . '/player_api.php?username=' . urlencode($username) . '&password=' . urlencode($password) . $endpoint;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_TIMEOUT, 30);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    if ($httpCode == 200 && $response) return json_decode($response, true);
    return false;
}

if (isset($_POST['login'])) {
    $url = $_POST['url'];
    $username = $_POST['username'];
    $password = $_POST['password'];
    $auth = xtreamRequest($url, $username, $password, '');
    if ($auth && isset($auth['user_info'])) {
        $_SESSION['xtream_url'] = $url;
        $_SESSION['xtream_username'] = $username;
        $_SESSION['xtream_password'] = $password;
        $_SESSION['user_info'] = $auth['user_info'];
        $_SESSION['server_info'] = $auth['server_info'];
        header('Location: index.php');
        exit;
    } else {
        $error = "Erro ao conectar. Verifique suas credenciais.";
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: index.php');
    exit;
}

$isLoggedIn = isset($_SESSION['xtream_url']);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>KauanFlix</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
:root { --bg-dark: #0a0e1a; --bg-card: #1a1f35; --bg-sidebar: #141829; --primary: #00d9ff; --text: #fff; }
body { font-family: 'Roboto', sans-serif; background: var(--bg-dark); color: var(--text); }
.login-container { min-height: 100vh; display: flex; align-items: center; justify-content: center; }
.login-box { background: var(--bg-card); border-radius: 20px; padding: 50px; max-width: 450px; width: 100%; }
.login-logo h1 { font-size: 2rem; background: linear-gradient(135deg, var(--primary), #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; text-align: center; margin-bottom: 40px; }
.form-group { margin-bottom: 20px; }
.form-group label { display: block; margin-bottom: 8px; color: #8892b0; }
.form-group input { width: 100%; padding: 14px; background: var(--bg-dark); border: none; border-radius: 10px; color: var(--text); }
.btn-login { width: 100%; padding: 16px; background: linear-gradient(135deg, var(--primary), #0066ff); border: none; border-radius: 10px; color: var(--text); font-weight: 600; cursor: pointer; }
.error-message { background: rgba(255,0,110,0.1); border: 1px solid #ff006e; color: #ff006e; padding: 12px; border-radius: 8px; margin-bottom: 20px; }
.header { background: var(--bg-card); padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 100; }
.header-left { display: flex; align-items: center; gap: 30px; }
.logo { font-size: 1.8rem; font-weight: 700; background: linear-gradient(135deg, var(--primary), #8b5cf6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
.header-nav { display: flex; gap: 15px; }
.nav-btn { padding: 10px 20px; background: var(--bg-dark); border: none; border-radius: 8px; color: var(--text); cursor: pointer; font-weight: 500; transition: 0.3s; }
.nav-btn:hover { background: var(--primary); }
.nav-btn.active { background: var(--primary); }
.search-box input { width: 300px; padding: 10px 16px; background: var(--bg-dark); border: none; border-radius: 8px; color: var(--text); }
.user-info { display: flex; align-items: center; gap: 15px; }
.expiration-badge { padding: 8px 16px; background: linear-gradient(135deg, rgba(255,107,53,0.2), rgba(255,0,110,0.2)); border: 1px solid rgba(255,107,53,0.5); border-radius: 20px; font-size: 0.85rem; display: flex; align-items: center; gap: 8px; font-weight: 500; }
.expiration-badge i { color: #ff6b35; }
.expiration-badge.warning { background: linear-gradient(135deg, rgba(255,193,7,0.2), rgba(255,152,0,0.2)); border-color: rgba(255,193,7,0.5); }
.expiration-badge.warning i { color: #ffc107; }
.expiration-badge.expired { background: linear-gradient(135deg, rgba(244,67,54,0.2), rgba(255,0,0,0.2)); border-color: rgba(244,67,54,0.5); }
.expiration-badge.expired i { color: #f44336; }
.user-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), #8b5cf6); display: flex; align-items: center; justify-content: center; font-weight: 700; }
.btn-logout { padding: 8px 16px; background: var(--bg-dark); border: none; border-radius: 6px; color: var(--text); cursor: pointer; }
.content-wrapper { display: flex; }
.sidebar { width: 300px; background: var(--bg-sidebar); position: fixed; left: -300px; top: 70px; bottom: 0; transition: left 0.3s; z-index: 90; display: flex; flex-direction: column; }
.sidebar.active { left: 0; }
#categoriesList { flex: 1; overflow-y: auto; }
.sidebar-header { padding: 15px 20px; display: flex; flex-direction: column; gap: 10px; border-bottom: 1px solid rgba(255,255,255,0.05); }
.sidebar-footer { padding: 20px; border-top: 1px solid rgba(255,255,255,0.05); background: var(--bg-dark); }
.account-info { margin-bottom: 15px; padding: 12px; background: var(--bg-card); border-radius: 8px; }
.account-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; font-size: 0.85rem; }
.account-row:last-child { margin-bottom: 0; }
.account-label { color: var(--text-secondary); }
.account-value { color: var(--text); font-weight: 500; }
.sidebar-top { display: flex; justify-content: space-between; align-items: center; }
.sidebar-actions { display: flex; gap: 8px; }
.btn-sidebar-action { background: var(--bg-dark); border: none; color: var(--text); padding: 8px 12px; border-radius: 6px; cursor: pointer; font-size: 0.85rem; transition: 0.2s; display: flex; align-items: center; gap: 5px; }
.btn-sidebar-action:hover { background: var(--primary); }
.btn-close { background: none; border: none; color: var(--text); font-size: 1.5rem; cursor: pointer; padding: 5px; }
.category-search { padding: 15px; }
.category-search input { width: 100%; padding: 10px; background: var(--bg-dark); border: none; border-radius: 6px; color: var(--text); }
.category-item { padding: 14px 20px; cursor: pointer; transition: 0.2s; border-left: 3px solid transparent; }
.category-item:hover { background: rgba(0,217,255,0.1); border-left-color: var(--primary); }
.category-item.active { background: rgba(0,217,255,0.15); border-left-color: var(--primary); color: var(--primary); }
.main-content { flex: 1; padding: 30px; margin-left: 0; transition: margin-left 0.3s; }
.main-content.sidebar-open { margin-left: 300px; }
.home-cards { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; max-width: 1200px; }
.continue-watching { margin-bottom: 40px; max-width: 1200px; }
.continue-watching h2 { font-size: 1.5rem; margin-bottom: 20px; color: var(--text); }
.continue-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }
.continue-card { background: var(--bg-card); border-radius: 12px; overflow: hidden; cursor: pointer; transition: transform 0.3s; display: flex; gap: 15px; padding: 15px; }
.continue-card:hover { transform: translateY(-5px); box-shadow: 0 10px 30px rgba(0,217,255,0.2); }
.continue-thumb { width: 120px; height: 180px; background: var(--bg-dark); border-radius: 8px; flex-shrink: 0; display: flex; align-items: center; justify-content: center; overflow: hidden; }
.continue-thumb img { width: 100%; height: 100%; object-fit: cover; }
.continue-thumb i { font-size: 2.5rem; color: var(--primary); opacity: 0.3; }
.continue-info { flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
.continue-title { font-size: 1rem; font-weight: 600; margin-bottom: 5px; }
.continue-episode { font-size: 0.85rem; color: var(--text-secondary); margin-bottom: 10px; }
.continue-progress { width: 100%; height: 4px; background: rgba(255,255,255,0.1); border-radius: 2px; overflow: hidden; margin-top: 10px; }
.continue-progress-bar { height: 100%; background: var(--primary); transition: width 0.3s; }
.continue-time { font-size: 0.75rem; color: var(--text-secondary); margin-top: 5px; }
.btn-clear-history { background: var(--bg-dark); border: none; color: var(--text-secondary); padding: 8px 16px; border-radius: 6px; cursor: pointer; font-size: 0.85rem; margin-left: auto; transition: 0.2s; }
.btn-clear-history:hover { background: rgba(255,0,110,0.2); color: #ff006e; }
.big-card { aspect-ratio: 16/10; border-radius: 20px; padding: 40px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: transform 0.3s; }
.big-card:hover { transform: translateY(-8px); }
.card-live { background: linear-gradient(135deg, #00d9ff, #0066ff); }
.card-movies { background: linear-gradient(135deg, #ff6b35, #ff006e); }
.card-series { background: linear-gradient(135deg, #8b5cf6, #d946ef); }
.big-card i { font-size: 5rem; margin-bottom: 20px; }
.big-card h2 { font-size: 2rem; font-weight: 700; letter-spacing: 2px; }
.content-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 20px; }
.content-card { background: var(--bg-card); border-radius: 12px; overflow: hidden; cursor: pointer; transition: transform 0.3s; }
.content-card:hover { transform: translateY(-5px); }
.content-card-image { width: 100%; aspect-ratio: 2/3; background: var(--bg-dark); display: flex; align-items: center; justify-content: center; }
.content-card-image img { width: 100%; height: 100%; object-fit: cover; }
.content-card-image i { font-size: 3rem; color: var(--primary); opacity: 0.3; }
.content-card-info { padding: 12px; }
.content-card-title { font-size: 0.9rem; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
.loading { text-align: center; padding: 80px 20px; }
.spinner { width: 60px; height: 60px; border: 4px solid rgba(0,217,255,0.1); border-top-color: var(--primary); border-radius: 50%; animation: spin 0.8s linear infinite; margin: 0 auto 20px; }
@keyframes spin { to { transform: rotate(360deg); } }
.modal { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.95); z-index: 1000; overflow-y: auto; }
.modal.active { display: flex; align-items: center; justify-content: center; padding: 20px; }
.modal-content { background: var(--bg-card); border-radius: 20px; max-width: 900px; width: 100%; max-height: 85vh; display: flex; flex-direction: column; position: relative; }
.modal-close { position: absolute; top: 20px; right: 20px; width: 40px; height: 40px; border-radius: 50%; background: rgba(255,0,110,0.2); border: none; color: #ff006e; font-size: 1.5rem; cursor: pointer; z-index: 10; }
.modal-body { padding: 40px; overflow-y: auto; max-height: calc(85vh - 80px); }
.modal-body::-webkit-scrollbar { width: 8px; }
.modal-body::-webkit-scrollbar-track { background: var(--bg-dark); border-radius: 4px; }
.modal-body::-webkit-scrollbar-thumb { background: var(--primary); border-radius: 4px; }
.modal-body::-webkit-scrollbar-thumb:hover { background: #00a3cc; }
.serie-header { display: flex; gap: 30px; margin-bottom: 30px; }
.serie-poster { width: 200px; }
.serie-poster img { width: 100%; border-radius: 12px; }
.season-header { padding: 15px 20px; background: var(--bg-dark); border-radius: 10px; cursor: pointer; display: flex; justify-content: space-between; margin-bottom: 10px; align-items: center; transition: all 0.2s; }
.season-header:hover { background: rgba(0,217,255,0.1); }
.season-header h3 { font-size: 1rem; font-weight: 600; display: flex; align-items: center; gap: 10px; }
.season-badge { background: var(--primary); color: var(--bg-dark); padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; font-weight: 600; }
.season-arrow { transition: transform 0.3s; color: var(--text-secondary); }
.episodes-list { display: none; padding: 5px 0 15px 0; }
.episodes-list.active { display: block; }
.episode-item { padding: 12px 20px; background: var(--bg-sidebar); border-radius: 8px; margin: 8px 0; cursor: pointer; display: flex; justify-content: space-between; }
.episode-item:hover { background: rgba(0,217,255,0.1); }
.video-container video { width: 100%; max-height: 70vh; }
.overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.7); z-index: 89; }
.overlay.active { display: block; }
@media (max-width: 768px) { .home-cards { grid-template-columns: 1fr; } .main-content.sidebar-open { margin-left: 0; } .header-nav { display: none; } .search-box input { width: 150px; } .expiration-badge span { display: none; } .expiration-badge { padding: 8px; } }
</style>
</head>
<body>
<?php if (!$isLoggedIn): ?>
<div class="login-container">
    <div class="login-box">
        <div class="login-logo"><h1>KAUANFLIX</h1></div>
        <?php if (isset($error)): ?><div class="error-message"><?php echo $error; ?></div><?php endif; ?>
        <form method="POST">
            <div class="form-group"><label>URL</label><input type="text" name="url" required></div>
            <div class="form-group"><label>Usuário</label><input type="text" name="username" required></div>
            <div class="form-group"><label>Senha</label><input type="password" name="password" required></div>
            <button type="submit" name="login" class="btn-login">Conectar</button>
        </form>
    </div>
</div>
<?php else: ?>
<div class="header">
    <div class="header-left">
        <div class="logo">KAUANFLIX</div>
        <div class="header-nav">
            <button class="nav-btn" onclick="goHome()"><i class="fas fa-home"></i> Início</button>
            <button class="nav-btn" id="navLive" onclick="openSection('live')">TV</button>
            <button class="nav-btn" id="navMovies" onclick="openSection('movies')">Filmes</button>
            <button class="nav-btn" id="navSeries" onclick="openSection('series')">Séries</button>
        </div>
    </div>
    <div class="search-box"><input type="text" id="masterSearch" placeholder="Master Search"></div>
    <div class="user-info">
        <?php
        $expDate = $_SESSION['user_info']['exp_date'];
        $now = time();
        $daysLeft = floor(($expDate - $now) / 86400);
        $expDateFormatted = date('d/m/Y', $expDate);
        
        $badgeClass = '';
        $icon = 'fa-calendar-check';
        
        if ($daysLeft < 0) {
            $badgeClass = 'expired';
            $icon = 'fa-calendar-times';
            $text = 'Expirado';
        } elseif ($daysLeft <= 7) {
            $badgeClass = 'warning';
            $icon = 'fa-exclamation-triangle';
            $text = "$daysLeft dias";
        } elseif ($daysLeft <= 30) {
            $badgeClass = 'warning';
            $icon = 'fa-calendar-alt';
            $text = "$daysLeft dias";
        } else {
            $text = $expDateFormatted;
        }
        ?>
        <div class="expiration-badge <?php echo $badgeClass; ?>" title="Expira em: <?php echo $expDateFormatted; ?>">
            <i class="fas <?php echo $icon; ?>"></i>
            <span><?php echo $text; ?></span>
        </div>
        <div class="user-avatar"><?php echo strtoupper(substr($_SESSION['xtream_username'], 0, 1)); ?></div>
        <button class="btn-logout" onclick="location.href='?logout=1'"><i class="fas fa-sign-out-alt"></i></button>
    </div>
</div>
<div class="content-wrapper">
    <div class="overlay" id="overlay" onclick="closeSidebar()"></div>
    <div class="sidebar" id="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-top">
                <h3 id="sidebarTitle">Categorias</h3>
                <button class="btn-close" onclick="closeSidebar()"><i class="fas fa-times"></i></button>
            </div>
            <div class="sidebar-actions">
                <button class="btn-sidebar-action" onclick="goBackToCategories()">
                    <i class="fas fa-arrow-left"></i> Categorias
                </button>
                <button class="btn-sidebar-action" onclick="goHome()">
                    <i class="fas fa-home"></i> Início
                </button>
            </div>
        </div>
        <div class="category-search"><input type="text" id="categorySearch" placeholder="Search in categories"></div>
        <div id="categoriesList"></div>
        <div class="sidebar-footer">
            <div class="account-info">
                <div class="account-row">
                    <span class="account-label"><i class="fas fa-user"></i> Usuário</span>
                    <span class="account-value"><?php echo htmlspecialchars($_SESSION['xtream_username']); ?></span>
                </div>
                <div class="account-row">
                    <span class="account-label"><i class="fas fa-calendar-alt"></i> Expira em</span>
                    <span class="account-value"><?php echo date('d/m/Y', $_SESSION['user_info']['exp_date']); ?></span>
                </div>
                <div class="account-row">
                    <span class="account-label"><i class="fas fa-clock"></i> Dias restantes</span>
                    <span class="account-value" style="color: <?php 
                        $days = floor(($_SESSION['user_info']['exp_date'] - time()) / 86400);
                        echo $days < 0 ? '#f44336' : ($days <= 7 ? '#ffc107' : 'var(--primary)');
                    ?>">
                        <?php 
                        if ($days < 0) echo 'EXPIRADO';
                        else echo $days . ' dia' . ($days != 1 ? 's' : '');
                        ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
    <div class="main-content" id="mainContent">
        <div id="contentArea">
            <div class="home-cards">
                <div class="big-card card-live" onclick="openSection('live')"><i class="fas fa-tv"></i><h2>LIVE TV</h2></div>
                <div class="big-card card-movies" onclick="openSection('movies')"><i class="fas fa-film"></i><h2>MOVIES</h2></div>
                <div class="big-card card-series" onclick="openSection('series')"><i class="fas fa-video"></i><h2>SERIES</h2></div>
            </div>
        </div>
    </div>
</div>
<div class="modal" id="serieModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal('serieModal')"><i class="fas fa-times"></i></button>
        <div class="modal-body" id="serieContent"></div>
    </div>
</div>
<div class="modal" id="videoModal">
    <div class="modal-content">
        <button class="modal-close" onclick="closeModal('videoModal')"><i class="fas fa-times"></i></button>
        <div class="modal-body" style="padding:0"><div class="video-container"><video id="video" controls></video></div></div>
    </div>
</div>
<script>
const API = {url: '<?php echo $_SESSION['xtream_url']; ?>', user: '<?php echo $_SESSION['xtream_username']; ?>', pass: '<?php echo $_SESSION['xtream_password']; ?>'};
let section = '', content = [], filteredContent = [], categories = {}, isSearching = false;

// Sistema de histórico
function getWatchHistory() {
    const history = localStorage.getItem('watchHistory');
    return history ? JSON.parse(history) : [];
}

function saveToHistory(item, type, episodeInfo = null) {
    let history = getWatchHistory();
    const timestamp = Date.now();
    const itemId = item.stream_id || item.series_id || item.id;
    
    const watchItem = {
        id: itemId,
        name: item.name,
        type: type || 'movies',
        cover: item.stream_icon || item.cover || item.cover_big || '',
        timestamp: timestamp,
        episodeInfo: episodeInfo,
        currentTime: 0,
        duration: 0,
        progress: 0
    };
    
    // Remove duplicatas pelo ID
    history = history.filter(h => h.id !== itemId);
    
    // Adiciona no início
    history.unshift(watchItem);
    
    // Mantém apenas os últimos 20
    history = history.slice(0, 20);
    
    localStorage.setItem('watchHistory', JSON.stringify(history));
    
    console.log('Salvo no histórico:', watchItem);
    
    // Atualiza a UI se estiver na home
    if (!section) renderHome();
}

function updateProgress(itemId, currentTime, duration) {
    let history = getWatchHistory();
    const item = history.find(h => h.id == itemId);
    
    if (item) {
        item.progress = Math.min((currentTime / duration) * 100, 100);
        item.currentTime = Math.floor(currentTime);
        item.duration = Math.floor(duration);
        item.timestamp = Date.now();
        
        localStorage.setItem('watchHistory', JSON.stringify(history));
        
        console.log('Progresso atualizado:', {
            id: itemId,
            currentTime: item.currentTime,
            duration: item.duration,
            progress: item.progress.toFixed(1) + '%'
        });
    } else {
        console.warn('Item não encontrado no histórico:', itemId);
    }
}

function clearHistory() {
    if (confirm('Limpar todo o histórico de visualização?')) {
        localStorage.removeItem('watchHistory');
        renderHome();
    }
}

function renderHome() {
    const history = getWatchHistory();
    
    let continueHtml = '';
    if (history.length > 0) {
        const continueCards = history.map(item => {
            const icon = item.type === 'live' ? 'broadcast-tower' : item.type === 'movies' ? 'film' : 'video';
            const progress = item.progress || 0;
            const episodeText = item.episodeInfo ? `${item.episodeInfo.season}x${item.episodeInfo.episode} - ${item.episodeInfo.title}` : '';
            const timeText = item.currentTime && item.duration ? 
                `${formatTime(item.currentTime)} / ${formatTime(item.duration)}` : '';
            
            return `
                <div class="continue-card" onclick='resumeWatch(${JSON.stringify(item).replace(/'/g, "&#39;")})'>
                    <div class="continue-thumb">
                        ${item.cover ? `<img src="${item.cover}" onerror="this.parentElement.innerHTML='<i class=\\'fas fa-${icon}\\'></i>'">` : `<i class="fas fa-${icon}"></i>`}
                    </div>
                    <div class="continue-info">
                        <div>
                            <div class="continue-title">${item.name}</div>
                            ${episodeText ? `<div class="continue-episode">${episodeText}</div>` : ''}
                        </div>
                        <div>
                            <div class="continue-progress">
                                <div class="continue-progress-bar" style="width: ${progress}%"></div>
                            </div>
                            ${timeText ? `<div class="continue-time">${timeText}</div>` : ''}
                        </div>
                    </div>
                </div>
            `;
        }).join('');
        
        continueHtml = `
            <div class="continue-watching">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 20px;">
                    <h2><i class="fas fa-history"></i> Continue Assistindo</h2>
                    <button class="btn-clear-history" onclick="clearHistory()">
                        <i class="fas fa-trash"></i> Limpar Histórico
                    </button>
                </div>
                <div class="continue-grid">
                    ${continueCards}
                </div>
            </div>
        `;
    }
    
    document.getElementById('contentArea').innerHTML = continueHtml + `
        <div class="home-cards">
            <div class="big-card card-live" onclick="openSection('live')"><i class="fas fa-tv"></i><h2>LIVE TV</h2></div>
            <div class="big-card card-movies" onclick="openSection('movies')"><i class="fas fa-film"></i><h2>MOVIES</h2></div>
            <div class="big-card card-series" onclick="openSection('series')"><i class="fas fa-video"></i><h2>SERIES</h2></div>
        </div>
    `;
}

function formatTime(seconds) {
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = Math.floor(seconds % 60);
    if (h > 0) return `${h}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
    return `${m}:${s.toString().padStart(2, '0')}`;
}

function resumeWatch(item) {
    if (item.type === 'series') {
        // Buscar a série e ir direto pro episódio
        resumeSerie(item);
    } else {
        // Reproduzir filme ou canal
        resumeContent(item);
    }
}

async function resumeSerie(item) {
    // Se tem episodeInfo, reproduzir direto
    if (item.episodeInfo) {
        document.getElementById('serieModal').classList.add('active');
        document.getElementById('serieContent').innerHTML = '<div class="loading"><div class="spinner"></div><p>Carregando episódio...</p></div>';
        
        const res = await fetch(`api.php?section=serie_info&serie_id=${item.id}`);
        const data = await res.json();
        
        if (data && data.info && data.episodes) {
            const season = item.episodeInfo.season;
            const episodes = data.episodes[season];
            
            if (episodes) {
                const episode = episodes.find(ep => ep.episode_num == item.episodeInfo.episode);
                
                if (episode) {
                    closeModal('serieModal');
                    
                    const serieItem = {
                        series_id: item.id,
                        id: item.id,
                        name: item.name,
                        cover: item.cover
                    };
                    
                    playVideo(
                        `${API.url}/series/${API.user}/${API.pass}/${episode.id}.${episode.container_extension}`, 
                        `${item.name} - ${item.episodeInfo.season}x${item.episodeInfo.episode}`,
                        serieItem,
                        item.episodeInfo
                    );
                    return;
                }
            }
        }
    }
    
    // Se não tem episodeInfo, abrir a série normalmente
    openSerie(item);
}

function resumeContent(item) {
    let url = '';
    const fullItem = {
        stream_id: item.id,
        series_id: item.id,
        id: item.id,
        name: item.name,
        stream_icon: item.cover,
        cover: item.cover
    };
    
    if (item.type === 'live') {
        url = `${API.url}/live/${API.user}/${API.pass}/${item.id}.ts`;
    } else if (item.type === 'movies') {
        // Tentar encontrar a extensão correta
        url = `${API.url}/movie/${API.user}/${API.pass}/${item.id}.mp4`;
    }
    
    playVideo(url, item.name, fullItem);
}

async function openSection(s) {
    section = s;
    isSearching = false;
    document.getElementById('masterSearch').value = '';
    document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
    if (s === 'live') document.getElementById('navLive').classList.add('active');
    else if (s === 'movies') document.getElementById('navMovies').classList.add('active');
    else if (s === 'series') document.getElementById('navSeries').classList.add('active');
    
    openSidebar();
    const titles = {live: 'TV ao Vivo', movies: 'Filmes', series: 'Séries'};
    document.getElementById('sidebarTitle').textContent = titles[s];
    if (!categories[s]) {
        const endpoints = {live: 'live_categories', movies: 'vod_categories', series: 'series_categories'};
        const res = await fetch(`api.php?section=${endpoints[s]}`);
        categories[s] = await res.json() || [];
    }
    renderCategories(categories[s]);
    showLoading();
    await loadContent(s);
}

async function loadContent(s, cat = null) {
    const res = await fetch(`api.php?section=${s}`);
    let data = await res.json() || [];
    if (cat) data = data.filter(i => i.category_id == cat);
    content = data;
    filteredContent = data;
    renderContent(data);
}

function renderCategories(cats) {
    document.getElementById('categoriesList').innerHTML = `
        <div class="category-item active" onclick="selectCategory(null)">ALL</div>
        ${cats.map(c => `<div class="category-item" onclick="selectCategory('${c.category_id}')">${c.category_name}</div>`).join('')}
    `;
}

async function selectCategory(id) {
    document.querySelectorAll('.category-item').forEach(i => i.classList.remove('active'));
    event.target.classList.add('active');
    isSearching = false;
    document.getElementById('masterSearch').value = '';
    showLoading();
    await loadContent(section, id);
}

function renderContent(items) {
    if (!items.length) {
        document.getElementById('contentArea').innerHTML = '<div class="loading"><p>Nenhum conteúdo</p></div>';
        return;
    }
    const icon = section === 'live' ? 'broadcast-tower' : section === 'movies' ? 'film' : 'video';
    const html = items.map((i, idx) => {
        const cover = i.stream_icon || i.cover || i.cover_big || '';
        return `
            <div class="content-card" onclick="handleClick(${idx}, ${isSearching})">
                <div class="content-card-image">
                    ${cover ? `<img src="${cover}" loading="lazy" onerror="this.innerHTML='<i class=\\'fas fa-${icon}\\'></i>'">` : `<i class="fas fa-${icon}"></i>`}
                </div>
                <div class="content-card-info"><div class="content-card-title">${i.name || ''}</div></div>
            </div>
        `;
    }).join('');
    document.getElementById('contentArea').innerHTML = `<div class="content-grid">${html}</div>`;
}

function handleClick(idx, fromSearch) {
    const item = fromSearch ? filteredContent[idx] : content[idx];
    if (!item) return;
    section === 'series' ? openSerie(item) : playItem(item);
}

async function openSerie(s) {
    document.getElementById('serieModal').classList.add('active');
    document.getElementById('serieContent').innerHTML = '<div class="loading"><div class="spinner"></div></div>';
    const res = await fetch(`api.php?section=serie_info&serie_id=${s.series_id || s.id}`);
    const data = await res.json();
    if (data && data.info && data.episodes) {
        const totalSeasons = Object.keys(data.episodes).length;
        let totalEpisodes = 0;
        Object.values(data.episodes).forEach(eps => totalEpisodes += eps.length);
        
        let html = `
            <div class="serie-header">
                <div class="serie-poster">${data.info.cover ? `<img src="${data.info.cover}">` : ''}</div>
                <div>
                    <h2>${data.info.name}</h2>
                    <div style="display: flex; gap: 10px; margin: 10px 0;">
                        <span class="season-badge">${totalSeasons} Temporada${totalSeasons > 1 ? 's' : ''}</span>
                        <span class="season-badge">${totalEpisodes} Episódio${totalEpisodes > 1 ? 's' : ''}</span>
                    </div>
                    <p>${data.info.plot || ''}</p>
                </div>
            </div>
            <div style="margin-top: 30px;">
                <h3 style="margin-bottom: 15px; font-size: 1.2rem;">
                    <i class="fas fa-list"></i> Temporadas
                </h3>
        `;
        
        Object.keys(data.episodes).sort((a,b) => parseInt(a) - parseInt(b)).forEach(season => {
            const eps = data.episodes[season];
            const episodeCount = eps.length;
            
            html += `
                <div class="season-header" onclick="toggleSeason(this)">
                    <h3>
                        <span>Temporada ${season}</span>
                        <span class="season-badge">${episodeCount} EP</span>
                    </h3>
                    <i class="fas fa-chevron-down season-arrow"></i>
                </div>
                <div class="episodes-list">
                    ${eps.map((ep, i) => `
                        <div class="episode-item" data-s="${season}" data-i="${i}">
                            <span>E${ep.episode_num} - ${ep.title}</span>
                            <i class="fas fa-play"></i>
                        </div>
                    `).join('')}
                </div>
            `;
        });
        
        html += '</div>';
        
        document.getElementById('serieContent').innerHTML = html;
        document.querySelectorAll('.episode-item').forEach(el => {
            el.onclick = function() {
                const season = this.dataset.s;
                const i = this.dataset.i;
                const ep = data.episodes[season][i];
                const episodeInfo = {
                    season: season,
                    episode: ep.episode_num,
                    title: ep.title
                };
                
                const serieItem = {
                    series_id: s.series_id || s.id,
                    id: s.series_id || s.id,
                    name: s.name || data.info.name,
                    cover: s.cover || data.info.cover
                };
                
                playVideo(
                    `${API.url}/series/${API.user}/${API.pass}/${ep.id}.${ep.container_extension}`, 
                    `${serieItem.name} - ${season}x${ep.episode_num}`,
                    serieItem,
                    episodeInfo
                );
            };
        });
    }
}

function toggleSeason(h) {
    const list = h.nextElementSibling;
    const arrow = h.querySelector('.season-arrow');
    
    list.classList.toggle('active');
    
    if (list.classList.contains('active')) {
        arrow.style.transform = 'rotate(180deg)';
    } else {
        arrow.style.transform = 'rotate(0deg)';
    }
}

function playItem(item) {
    let url = '';
    if (section === 'live') url = `${API.url}/live/${API.user}/${API.pass}/${item.stream_id}.${item.container_extension || 'ts'}`;
    else url = `${API.url}/movie/${API.user}/${API.pass}/${item.stream_id}.${item.container_extension}`;
    playVideo(url, item.name, item);
}

function playVideo(url, title, item = null, episodeInfo = null) {
    document.getElementById('videoModal').classList.add('active');
    const v = document.getElementById('video');
    v.src = url;
    v.load();
    
    // Restaurar posição salva
    if (item) {
        const itemId = item.stream_id || item.series_id || item.id;
        const history = getWatchHistory();
        const savedItem = history.find(h => h.id === itemId);
        
        if (savedItem && savedItem.currentTime && savedItem.currentTime > 10) {
            v.addEventListener('loadedmetadata', function() {
                v.currentTime = savedItem.currentTime;
            }, { once: true });
        }
        
        // Salvar no histórico
        saveToHistory(item, section, episodeInfo);
    }
    
    // Atualizar progresso a cada 5 segundos
    let progressInterval;
    v.ontimeupdate = function() {
        if (!progressInterval) {
            progressInterval = setInterval(() => {
                if (item && v.currentTime > 0 && v.duration > 0) {
                    const itemId = item.stream_id || item.series_id || item.id;
                    updateProgress(itemId, v.currentTime, v.duration);
                }
            }, 5000);
        }
    };
    
    v.onended = function() {
        if (progressInterval) clearInterval(progressInterval);
    };
    
    v.onpause = function() {
        if (item && v.currentTime > 0 && v.duration > 0) {
            const itemId = item.stream_id || item.series_id || item.id;
            updateProgress(itemId, v.currentTime, v.duration);
        }
    };
    
    // Limpar interval quando fechar
    const oldClose = closeModal;
    window.closeModal = function(id) {
        if (id === 'videoModal' && progressInterval) {
            clearInterval(progressInterval);
            progressInterval = null;
        }
        oldClose(id);
    };
    
    v.play();
}

function openSidebar() {
    document.getElementById('sidebar').classList.add('active');
    document.getElementById('overlay').classList.add('active');
    document.getElementById('mainContent').classList.add('sidebar-open');
}

function closeSidebar() {
    document.getElementById('sidebar').classList.remove('active');
    document.getElementById('overlay').classList.remove('active');
    document.getElementById('mainContent').classList.remove('sidebar-open');
}

function closeModal(id) {
    document.getElementById(id).classList.remove('active');
    if (id === 'videoModal') {
        const v = document.getElementById('video');
        v.pause();
        v.src = '';
    }
}

function showLoading() {
    document.getElementById('contentArea').innerHTML = '<div class="loading"><div class="spinner"></div><p>Carregando...</p></div>';
}

function goHome() {
    closeSidebar();
    section = '';
    isSearching = false;
    content = [];
    filteredContent = [];
    document.getElementById('masterSearch').value = '';
    document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));
    renderHome();
}

function goBackToCategories() {
    if (!section) {
        goHome();
        return;
    }
    isSearching = false;
    document.getElementById('masterSearch').value = '';
    document.querySelectorAll('.category-item').forEach(i => i.classList.remove('active'));
    document.querySelector('.category-item').classList.add('active');
    showLoading();
    loadContent(section);
}

document.getElementById('masterSearch').oninput = function(e) {
    const term = e.target.value.toLowerCase().trim();
    if (!content.length || !section) return;
    if (!term) {
        isSearching = false;
        filteredContent = content;
        renderContent(content);
        return;
    }
    isSearching = true;
    filteredContent = content.filter(i => (i.name || '').toLowerCase().includes(term));
    renderContent(filteredContent);
};

document.getElementById('categorySearch').oninput = function(e) {
    const term = e.target.value.toLowerCase();
    document.querySelectorAll('.category-item').forEach(i => {
        i.style.display = i.textContent.toLowerCase().includes(term) ? 'flex' : 'none';
    });
};

document.onkeydown = function(e) {
    if (e.key === 'Escape') {
        closeModal('videoModal');
        closeModal('serieModal');
        closeSidebar();
    }
};

// Carregar home no início
renderHome();
</script>
<?php endif; ?>
</body>
</html>
