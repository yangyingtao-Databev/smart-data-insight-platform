<?php
require_once 'db_connection.php';

class DataTransformation {
    private $pdo;
    
    public function __construct($pdo) {
        $this->pdo = $pdo;
    }
    
    // 字段映射
    public function mapFields($sourceTable, $targetTable) {
        $sql = "INSERT INTO $targetTable (original_id, name, email, create_time)
                SELECT id, username, user_email, created_at FROM $sourceTable";
        return $this->pdo->exec($sql);
    }
    
    // 数据类型转换
    public function convertDataType($table, $column) {
        $sql = "ALTER TABLE $table MODIFY COLUMN $column DECIMAL(10,2)";
        return $this->pdo->exec($sql);
    }
    
    // 日期格式化
    public function formatDate($table, $column) {
        $sql = "UPDATE $table SET $column = DATE_FORMAT($column, '%Y-%m-%d')";
        return $this->pdo->exec($sql);
    }
}

// 使用示例
$transformer = new DataTransformation($pdo);
$transformer->mapFields('raw_data', 'standard_data');
?>