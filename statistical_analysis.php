<?php
require_once 'db_connection.php';

class StatisticalAnalysis {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // 基础统计
    public function getBasicStats($table, $column) {
        $sql = "SELECT 
                MIN($column) as min_value,
                MAX($column) as max_value,
                AVG($column) as avg_value,
                COUNT($column) as total_count
                FROM $table";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    
    // 趋势分析
    public function trendAnalysis($table, $dateColumn, $valueColumn) {
        $sql = "SELECT DATE($dateColumn) as date, 
                SUM($valueColumn) as daily_total
                FROM $table
                GROUP BY DATE($dateColumn)
                ORDER BY date";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // 分布分析
    public function distributionAnalysis($table, $column, $bins = 5) {
        $stats = $this->getBasicStats($table, $column);
        $binSize = ($stats['max_value'] - $stats['min_value']) / $bins;
        
        $result = [];
        for ($i = 0; $i < $bins; $i++) {
            $start = $stats['min_value'] + ($i * $binSize);
            $end = $start + $binSize;
            
            $sql = "SELECT COUNT(*) as count FROM $table 
                    WHERE $column >= $start AND $column < $end";
            $stmt = $this->pdo->query($sql);
            $count = $stmt->fetchColumn();
            
            $result[] = [
                'range' => number_format($start, 2) . ' - ' . number_format($end, 2),
                'count' => $count
            ];
        }
        return $result;
    }
}

// 使用示例
$analyzer = new StatisticalAnalysis($pdo);
$stats = $analyzer->getBasicStats('processed_data', 'amount');
?>