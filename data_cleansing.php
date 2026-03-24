<?php
require_once 'db_connection.php';

class DataCleansing {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // 去除重复数据
    public function removeDuplicates($table) {
        $sql = "DELETE t1 FROM $table t1 
                INNER JOIN $table t2 
                WHERE t1.id < t2.id AND t1.unique_key = t2.unique_key";
        return $this->pdo->exec($sql);
    }
    
    // 处理空值
    public function handleNullValues($table, $column, $defaultValue = '') {
        $sql = "UPDATE $table SET $column = ? WHERE $column IS NULL OR $column = ''";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$defaultValue]);
    }
    
    // 格式化数据
    public function formatData($table, $column) {
        $sql = "UPDATE $table SET $column = TRIM($column)";
        return $this->pdo->exec($sql);
    }
}

// 使用示例
$cleanser = new DataCleansing($pdo);
$cleanser->removeDuplicates('raw_data');
$cleanser->handleNullValues('raw_data', 'user_id', 0);
?>