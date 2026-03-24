<?php
header('Content-Type: application/json');
require_once 'db_connection.php';

class APIIntegration {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
        $this->authenticate();
    }
    
    // API认证
    private function authenticate() {
        $apiKey = $_SERVER['HTTP_X_API_KEY'] ?? '';
        $validKey = 'your_api_key_here';
        
        if ($apiKey !== $validKey) {
            http_response_code(401);
            echo json_encode(['error' => '无效的API密钥']);
            exit;
        }
    }
    
    // 获取数据统计
    public function getStatistics() {
        $sql = "SELECT 
                (SELECT COUNT(*) FROM raw_data) as total_raw,
                (SELECT COUNT(*) FROM processed_data) as total_processed,
                (SELECT COUNT(*) FROM analysis_results) as total_analysis";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 获取分析结果
    public function getAnalysisResults($id = null) {
        if ($id) {
            $stmt = $this->pdo->prepare("SELECT * FROM analysis_results WHERE id = ?");
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->pdo->query("SELECT * FROM analysis_results ORDER BY id DESC LIMIT 10");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }
}

// 处理API请求
$api = new APIIntegration($pdo);
$action = $_GET['action'] ?? 'stats';

switch ($action) {
    case 'stats':
        echo json_encode($api->getStatistics());
        break;
    case 'analysis':
        echo json_encode($api->getAnalysisResults($_GET['id'] ?? null));
        break;
    default:
        echo json_encode(['error' => '无效的操作']);
}
?>