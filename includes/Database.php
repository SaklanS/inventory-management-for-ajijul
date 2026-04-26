<?php
/**
 * Database Helper Class
 * Handles all database operations
 */

class Database {
    private $conn;
    
    public function __construct($connection) {
        $this->conn = $connection;
    }
    
    /**
     * Execute query
     */
    public function query($sql) {
        return $this->conn->query($sql);
    }
    
    /**
     * Get single row
     */
    public function getOne($sql) {
        $result = $this->query($sql);
        if ($result && $result->num_rows > 0) {
            return $result->fetch_assoc();
        }
        return null;
    }
    
    /**
     * Get all rows
     */
    public function getAll($sql) {
        $result = $this->query($sql);
        $data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
        }
        return $data;
    }
    
    /**
     * Insert record
     */
    public function insert($table, $data) {
        $fields = implode(',', array_keys($data));
        $values = implode(',', array_map(function($v) { 
            return "'" . $this->conn->real_escape_string($v) . "'"; 
        }, array_values($data)));
        
        $sql = "INSERT INTO $table ($fields) VALUES ($values)";
        
        if ($this->query($sql)) {
            return [
                'success' => true,
                'id' => $this->conn->insert_id
            ];
        } else {
            return [
                'success' => false,
                'error' => $this->conn->error
            ];
        }
    }
    
    /**
     * Update record
     */
    public function update($table, $data, $where) {
        $set = implode(',', array_map(function($k, $v) { 
            return "$k='" . $this->conn->real_escape_string($v) . "'"; 
        }, array_keys($data), array_values($data)));
        
        $conditions = implode(' AND ', array_map(function($k, $v) { 
            return "$k='" . $this->conn->real_escape_string($v) . "'"; 
        }, array_keys($where), array_values($where)));
        
        $sql = "UPDATE $table SET $set WHERE $conditions";
        
        if ($this->query($sql)) {
            return [
                'success' => true,
                'affected' => $this->conn->affected_rows
            ];
        } else {
            return [
                'success' => false,
                'error' => $this->conn->error
            ];
        }
    }
    
    /**
     * Delete record
     */
    public function delete($table, $where) {
        $conditions = implode(' AND ', array_map(function($k, $v) { 
            return "$k='" . $this->conn->real_escape_string($v) . "'"; 
        }, array_keys($where), array_values($where)));
        
        $sql = "DELETE FROM $table WHERE $conditions";
        
        if ($this->query($sql)) {
            return [
                'success' => true,
                'affected' => $this->conn->affected_rows
            ];
        } else {
            return [
                'success' => false,
                'error' => $this->conn->error
            ];
        }
    }
    
    /**
     * Count records
     */
    public function count($table, $where = null) {
        $sql = "SELECT COUNT(*) as count FROM $table";
        
        if ($where) {
            $conditions = implode(' AND ', array_map(function($k, $v) { 
                return "$k='" . $this->conn->real_escape_string($v) . "'"; 
            }, array_keys($where), array_values($where)));
            $sql .= " WHERE $conditions";
        }
        
        $result = $this->getOne($sql);
        return $result['count'] ?? 0;
    }
    
    /**
     * Get last error
     */
    public function getError() {
        return $this->conn->error;
    }
    
    /**
     * Close connection
     */
    public function close() {
        $this->conn->close();
    }
}

?>
