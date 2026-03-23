<?php
class Registration {
    private $conn;
    private $table_name = "registrations";

    public $id;
    public $event_id;
    public $participant_id;
    public $registration_date;

    public function __construct($db) {
        $this->conn = $db;
    }

    function create() {

        $query = "INSERT INTO " . $this->table_name . " (event_id, participant_id) 
                  VALUES (:event_id, :participant_id)";
        
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(":event_id", $this->event_id);
        $stmt->bindParam(":participant_id", $this->participant_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    function getParticipantsByEvent($event_id) {
  
        $query = "SELECT p.full_name, p.email 
                  FROM participants p
                 JOIN " . $this->table_name . " r ON p.id = r.participant_id
                  WHERE r.event_id = :event_id";
    
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':event_id', $event_id);
        $stmt->execute();
        return $stmt;
    }

    function getMostPopularEvent() {

        $query = "SELECT e.title, COUNT(r.id) as total_registrations 
                  FROM events e
                  LEFT JOIN registrations r ON e.id = r.event_id
                  GROUP BY e.id, e.title
                  ORDER BY total_registrations DESC
                  LIMIT 1";
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }

    public function getTotalCount() {
        $query = "SELECT COUNT(*) as total FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row['total'];
    }
}
?>