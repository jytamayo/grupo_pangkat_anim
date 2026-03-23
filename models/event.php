<?php
class Event {
    private $conn;
    private $table_name = "events";

    public $id;
    public $title;
    public $event_date;
    public $location;

    public function __construct($db) {
        $this->conn = $db;
    }

    function read() {
        $query = "SELECT id, title, event_date, location FROM " . $this->table_name;
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt;
    }
    function create() {
        
        $query = "INSERT INTO " . $this->table_name . " (title, event_date, location) 
          VALUES (:title, :event_date, :location)";

        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->event_date = htmlspecialchars(strip_tags($this->event_date));
        $this->location = htmlspecialchars(strip_tags($this->location));

        $stmt->bindParam(":title", $this->title);
        $stmt->bindParam(":event_date", $this->event_date);
        $stmt->bindParam(":location", $this->location);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }
    public function delete() {
    
        $query = "DELETE FROM " . $this->table_name . " WHERE id = :id";
        $stmt = $this->conn->prepare($query);

        $this->id = htmlspecialchars(strip_tags($this->id));
        $stmt->bindParam(':id', $this->id);

        if($stmt->execute()) {
        return true;
        }
        return false;
    }
    public function update() {
        $query = "UPDATE " . $this->table_name . " 
                  SET title = :title, 
                      event_date = :event_date, 
                      location = :location 
                  WHERE id = :id";

        $stmt = $this->conn->prepare($query);

        $this->title = htmlspecialchars(strip_tags($this->title));
        $this->event_date = htmlspecialchars(strip_tags($this->event_date));
        $this->location = htmlspecialchars(strip_tags($this->location));
        $this->id = htmlspecialchars(strip_tags($this->id));

        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':event_date', $this->event_date);
        $stmt->bindParam(':location', $this->location);
        $stmt->bindParam(':id', $this->id);

        return $stmt->execute();
        }
}
?>
