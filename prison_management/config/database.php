<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'prison_management';
    private $username = 'root';
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

function createTables($conn) {
    $queries = [
        // Officer table
        "CREATE TABLE IF NOT EXISTS Officer (
            Officer_ID INT PRIMARY KEY AUTO_INCREMENT,
            DOB DATE,
            Profile_Photo VARCHAR(255),
            Contact_info VARCHAR(255),
            Full_name VARCHAR(255),
            Email VARCHAR(255) UNIQUE,
            Pass VARCHAR(255),
            Assigned_cell VARCHAR(255),
            Shift VARCHAR(50),
            W_Flg BOOLEAN DEFAULT 0,
            I_Flg BOOLEAN DEFAULT 0
        )",

        // Cell table
        "CREATE TABLE IF NOT EXISTS Cell (
            Cell_ID INT PRIMARY KEY AUTO_INCREMENT,
            Cell_Con VARCHAR(255),
            Cap INT,
            Loc VARCHAR(255),
            InspectionR TEXT,
            Skr_Flg BOOLEAN DEFAULT 0,
            Sol_Flg BOOLEAN DEFAULT 0,
            Patmos_Flg BOOLEAN DEFAULT 0
        )",

        // Prisoner table
        "CREATE TABLE IF NOT EXISTS Prisoner (
            Prisoner_ID INT PRIMARY KEY AUTO_INCREMENT,
            Sentenced_till DATE,
            Sentenced_frm DATE,
            Crime VARCHAR(255),
            Prison_Assigned VARCHAR(255),
            Con_time VARCHAR(50),
            Cell_type VARCHAR(50),
            Officer_ID INT,
            Cell_ID INT,
            FOREIGN KEY (Officer_ID) REFERENCES Officer(Officer_ID),
            FOREIGN KEY (Cell_ID) REFERENCES Cell(Cell_ID)
        )",

        // Prisoner Additionals
        "CREATE TABLE IF NOT EXISTS Prisoner_Additionals (
            Prisoner_ID INT,
            Additional_infos TEXT,
            FOREIGN KEY (Prisoner_ID) REFERENCES Prisoner(Prisoner_ID)
        )",

        // Visitor table (AUTO_INCREMENT primary key)
        "CREATE TABLE IF NOT EXISTS Visitor (
            Visitor_ID INT PRIMARY KEY AUTO_INCREMENT,
            Prisoner_ID INT,
            FOREIGN KEY (Prisoner_ID) REFERENCES Prisoner(Prisoner_ID)
        )",

        // Prison_Visitors table (links to Visitor)
        "CREATE TABLE IF NOT EXISTS Prison_Visitors (
            ID INT PRIMARY KEY AUTO_INCREMENT,
            Prisoner_ID INT,
            Visitor_ID INT,
            Documentation TEXT,
            Threat_lvl VARCHAR(50) DEFAULT 'pending',
            Status VARCHAR(20) DEFAULT 'pending',
            FOREIGN KEY (Prisoner_ID) REFERENCES Prisoner(Prisoner_ID) ON DELETE CASCADE ON UPDATE CASCADE,
            FOREIGN KEY (Visitor_ID) REFERENCES Visitor(Visitor_ID) ON DELETE CASCADE ON UPDATE CASCADE
        )",

        // Case Files
        "CREATE TABLE IF NOT EXISTS Case_Files (
            Case_ID INT PRIMARY KEY AUTO_INCREMENT,
            Description TEXT,
            Closed BOOLEAN DEFAULT 0,
            Active BOOLEAN DEFAULT 1,
            Prisoner_ID INT,
            FOREIGN KEY (Prisoner_ID) REFERENCES Prisoner(Prisoner_ID)
        )"
    ];

    foreach ($queries as $query) {
        $conn->exec($query);
    }
}

// Initialize database
$database = new Database();
$conn = $database->getConnection();
createTables($conn);
?>
