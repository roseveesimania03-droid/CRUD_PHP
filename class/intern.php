<?php
class Internship {
    private $conn;
    private $table_name = "internships";

    public function __construct($db) {
        $this->conn = $db;
    }

    // CREATE
    public function create($data) {
        $query = "INSERT INTO " . $this->table_name . " 
            (full_name, student_id, university, courses, start_date, end_date, department, work_arrangement, hours_required, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            
        $stmt = $this->conn->prepare($query);
        
        $stmt->bind_param("ssssssssis", 
            $data['full_name'], $data['student_id'], $data['university'], $data['courses'],
            $data['start_date'], $data['end_date'], $data['department'], $data['work_arrangement'],
            $data['hours_required'], $data['status']
        );
        
        return $stmt->execute();
    }

    // READ ALL
    public function DisplayAll() {
        $query = "SELECT * FROM " . $this->table_name . " ORDER BY full_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    // READ SINGLE
    public function readOne($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id = ? LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->fetch_assoc();
    }

    // UPDATE
    public function update($id, $data) {
        $query = "UPDATE " . $this->table_name . " SET 
            full_name = ?, student_id = ?, university = ?, courses = ?, 
            start_date = ?, end_date = ?, department = ?, work_arrangement = ?, 
            hours_required = ?, status = ? 
            WHERE id = ?";
            
        $stmt = $this->conn->prepare($query);
        
        $stmt->bind_param("ssssssssisi", 
            $data['full_name'], $data['student_id'], $data['university'], $data['courses'],
            $data['start_date'], $data['end_date'], $data['department'], $data['work_arrangement'],
            $data['hours_required'], $data['status'], $id
        );
        
        return $stmt->execute();
    }

    // DELETE
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE id = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }
}
?>