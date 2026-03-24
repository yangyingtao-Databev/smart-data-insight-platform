<?php
require_once 'db_connection.php';

class DataAggregation {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // 按条件统计
    public function countByCondition($table, $groupColumn) {
        $sql = "SELECT $groupColumn, COUNT(*) as count 
                FROM $table 
                GROUP BY $groupColumn 
                ORDER BY count DESC";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // 求和计算
    public function sumByGroup($table, $sumColumn, $groupColumn) {
        $sql = "SELECT $groupColumn, SUM($sumColumn) as total 
                FROM $table 
                GROUP BY $groupColumn";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // 平均值计算
    public function avgByGroup($table, $avgColumn, $groupColumn) {
        $sql = "SELECT $groupColumn, AVG($avgColumn) as average 
                FROM $table 
                GROUP BY $groupColumn";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// 使用示例
$aggregator = new DataAggregation($pdo);
$result = $aggregator->countByCondition('processed_data', 'status');
?>