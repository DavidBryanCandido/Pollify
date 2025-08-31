
<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set the default timezone
date_default_timezone_set('Asia/Manila');
$current_time = date('Y-m-d H:i:s'); // Get current time

class Database
{
    private $host = 'localhost';
    private $dbname = 'pollify_db';
    private $username = 'root';
    private $password = '';
    private $conn = null;
    // private $pdo;


    public function connect()
    {
        try {
            // Connect to MySQL without selecting the database
            $this->conn = new mysqli($this->host, $this->username, $this->password);

            if ($this->conn->connect_error) {
                throw new Exception("Connection failed: " . $this->conn->connect_error);
            }

            // Create the database if it does not exist
            $this->conn->query("CREATE DATABASE IF NOT EXISTS $this->dbname");

            // Select the database
            $this->conn->select_db($this->dbname);

            $this->conn->set_charset("utf8mb4");


            return $this->conn;
        } catch (Exception $e) {
            error_log("Database connection error: " . $e->getMessage());
            throw new Exception("Connection failed: " . $e->getMessage());
        }
    }

    public function disconnect()
    {
        if ($this->conn !== null) {
            $this->conn->close();
            $this->conn = null;
        }
    }

    public function query($sql)
    {
        return $this->connect()->query($sql);
    }

    public function prepare($sql)
    {
        return $this->connect()->prepare($sql);
    }

    public function createTables()
    {
        // Check if any of the tables already exist
        $checkTables = [
            'audit_log',
            'candidates',
            'elections',
            'notifications',
            'users',
            'votes',
            'positions',
            'partylist'
        ];

        foreach ($checkTables as $table) {
            $result = $this->query("SHOW TABLES LIKE '$table'");
            if ($result->num_rows > 0) {
                return; // If any table exists, do not create tables or show message
            }
        }

        // Create tables
        $sql2 = "CREATE TABLE IF NOT EXISTS users (
            id CHAR(36) PRIMARY KEY,
            email VARCHAR(255) UNIQUE NOT NULL,
            student_id VARCHAR(255) UNIQUE NOT NULL,
            first_name VARCHAR(255) NOT NULL,
            last_name VARCHAR(255) NOT NULL,
            course VARCHAR(255) NOT NULL,
            program VARCHAR(255) NOT NULL,
            year_level INT NOT NULL,
            partylist_id CHAR(36),
            hashed_password VARCHAR(255) NOT NULL,
            remember_token VARCHAR(255) DEFAULT NULL,
            role ENUM('student', 'admin') DEFAULT 'student',
            status ENUM('active', 'inactive') DEFAULT 'active',
            photo_url VARCHAR(255) DEFAULT '../includes/img/default_user_profile2.png', -- New field
            FOREIGN KEY (partylist_id) REFERENCES partylist(id),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $sql1 = "CREATE TABLE IF NOT EXISTS positions (
            id CHAR(36) PRIMARY KEY,
            position_name VARCHAR(255) NOT NULL,
            description TEXT,
            program ENUM('BSIT', 'BSCS', 'BSEMC', 'ALL') DEFAULT 'ALL', -- Field to specify program
            rank INT NOT NULL DEFAULT 0, -- Add the rank field with a default value
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";


        // 3. Create Elections Table (after users and positions)
        $sql4 = "CREATE TABLE IF NOT EXISTS elections (
            id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
            title VARCHAR(255) NOT NULL,
            description TEXT,
            start_date DATETIME NOT NULL,
            end_date DATETIME NOT NULL,
            status ENUM('draft','scheduled','ongoing', 'completed', 'cancelled') DEFAULT 'draft',
            created_by CHAR(36) NOT NULL,  -- Use CHAR(36) for consistency with users.id
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";



        $sqlPartylist = "CREATE TABLE IF NOT EXISTS partylist (
            id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
            election_id CHAR(36) NOT NULL,
            party_leader_name VARCHAR(255) NOT NULL,
            party_name VARCHAR(255) UNIQUE NOT NULL,
            description TEXT,
            vision TEXT, 
            mission TEXT,  
            created_by CHAR(36) NOT NULL,
            status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            is_finalized BOOLEAN DEFAULT FALSE,
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
            FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";


        // Add Party Requests Table
        $sqlPartyRequests = "CREATE TABLE IF NOT EXISTS party_requests (
            id CHAR(36) PRIMARY KEY DEFAULT (UUID()),
            party_id CHAR(36) NOT NULL,
            requester_id CHAR(36) NOT NULL,
            requested_member_id CHAR(36) NOT NULL,
            position_id CHAR(36) NOT NULL,  -- Adding the position_id column
            status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (party_id) REFERENCES partylist(id) ON DELETE CASCADE,
            FOREIGN KEY (requester_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (requested_member_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (position_id) REFERENCES positions(id) ON DELETE CASCADE  
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";


        $sql5 = "CREATE TABLE IF NOT EXISTS candidates (
            id CHAR(36) PRIMARY KEY,
            election_id CHAR(36) NOT NULL,
            user_id CHAR(36) NOT NULL,
            student_id VARCHAR(50) NOT NULL,
            position_id CHAR(36) NOT NULL,
            partylist_id CHAR(36),
            platform TEXT,
            achievements TEXT,
            leadership_experience TEXT,
            status ENUM('pending', 'approved', 'rejected', 'withdrawn') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (election_id) REFERENCES elections(id),
            FOREIGN KEY (user_id) REFERENCES users(id),
            FOREIGN KEY (student_id) REFERENCES users(student_id),
            FOREIGN KEY (position_id) REFERENCES positions(id),
            FOREIGN KEY (partylist_id) REFERENCES partylist(id),
            UNIQUE (election_id, student_id, position_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";



        // 5. Create Audit Log Table
        $sql3 = "CREATE TABLE IF NOT EXISTS audit_log (
            id CHAR(36) PRIMARY KEY,  -- Use CHAR(36) for consistency
            user_id CHAR(36) NOT NULL,
            action VARCHAR(255) NOT NULL,
            details TEXT DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        // 6. Create Notifications Table
        $sql6 = "CREATE TABLE IF NOT EXISTS notifications (
            id CHAR(36) PRIMARY KEY,  -- Use CHAR(36) for consistency
            user_id CHAR(36) NOT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            type ENUM('info', 'success', 'warning', 'error') DEFAULT 'info',
            read_status BOOLEAN DEFAULT FALSE,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        // 7. Create Votes Table
        $sql7 = "CREATE TABLE IF NOT EXISTS votes (
            id CHAR(36) PRIMARY KEY,  -- Use CHAR(36) for consistency
            election_id CHAR(36) NOT NULL,
            candidate_id CHAR(36) NOT NULL,
            position_id CHAR(36) NOT NULL,  -- Use CHAR(36) for consistency
            user_id CHAR(36) NOT NULL,  -- Link to the users table
            timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (election_id) REFERENCES elections(id) ON DELETE CASCADE,
            FOREIGN KEY (candidate_id) REFERENCES candidates(id) ON DELETE CASCADE,
            FOREIGN KEY (position_id) REFERENCES positions(id),
            FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
            UNIQUE KEY unique_vote (election_id, user_id, position_id)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

        $this->query($sql2);        // Create Users Table
        $this->query($sql1); // Positions Table

        // Insert default positions into positions table if it’s empty
        $this->insertDefaultPositions();

        $this->query($sql4); // Elections Table
        $this->query($sqlPartylist);    // Create Partylist Table        
        $this->query($sqlPartyRequests);    // Create Partylist Table
        $this->query($sql5);  // Create Candidates Table
        $this->query($sql3); // Audit Log Table
        $this->query($sql6); // Notifications Table
        $this->query($sql7); // Votes Table

        echo "Tables with constraints created successfully!";
    }

    public function insertDefaultPositions()
    {
        // Insert default admin user
        $checkAdmin = "SELECT * FROM users WHERE email = 'admin@pollify.com' LIMIT 1";
        $result = $this->query($checkAdmin);

        if ($result->num_rows == 0) {
            $hashedPassword = password_hash('admin123', PASSWORD_BCRYPT);
            $sqlAdmin = "INSERT INTO users (id, email, student_id, first_name, last_name, course, year_level, hashed_password, role, status, created_at)
                VALUES (UUID(), 'admin@pollify.com', 'ADMIN001', 'System', 'Administrator', 'ADMIN', 0, '$hashedPassword', 'admin', 'active', NOW())";
            $this->query($sqlAdmin);
        }

        // Insert default positions
        $positions = [
            ['President', 'Leader of the organization, responsible for overall management and decision-making.', 'ALL', 1],
            ['Vice President for Internal Affairs', 'Responsible for overseeing internal matters and coordination.', 'ALL', 2],
            ['Vice President for External Affairs', 'Responsible for external partnerships and representation.', 'ALL', 3],
            ['Secretary', 'Handles documentation and records of the meetings.', 'ALL', 4],
            ['Treasurer', 'Manages the financials and budgeting for the organization.', 'ALL', 5],
            ['Auditor', 'Oversees financial audits and ensures transparency.', 'ALL', 6],
            ['Public Relations Officer', 'Handles communication and promotion of the organization.', 'ALL', 7],
            ['BSIT Representative #1', 'Represents the organization in specific areas or groups.', 'BSIT', 8],
            ['BSIT Representative #2', 'Represents the organization in specific areas or groups.', 'BSIT', 9],
            ['BSCS Representative #1', 'Represents the organization in specific areas or groups.', 'BSCS', 10],
            ['BSCS Representative #2', 'Represents the organization in specific areas or groups.', 'BSCS', 11],
            ['BSEMC Representative #1', 'Represents the organization in specific areas or groups.', 'BSEMC', 12],
            ['BSEMC Representative #2', 'Represents the organization in specific areas or groups.', 'BSEMC', 13]
        ];

        foreach ($positions as $position) {
            $positionName = $position[0];
            $description = $position[1];
            $program = $position[2];
            $rank = $position[3];

            $checkPosition = "SELECT * FROM positions WHERE position_name = '$positionName' AND program = '$program' LIMIT 1";
            $result = $this->query($checkPosition);

            if ($result->num_rows == 0) {
                $insertPosition = "INSERT INTO positions (id, position_name, description, program, rank) VALUES (UUID(), '$positionName', '$description', '$program', $rank)";
                $this->query($insertPosition);
            }
        }
    }

    private function generateUUID()
    {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }

    public function registerPartylist($partyName, $description, $createdBy, $candidates)
    {
        // Check if the party name already exists
        $checkPartylist = $this->query("SELECT id FROM partylist WHERE name = '$partyName' LIMIT 1");

        if ($checkPartylist->num_rows > 0) {
            throw new Exception("The party name '$partyName' is already taken. Please choose a different name.");
        }

        // Create a new partylist
        $partylistId = $this->generateUUID();
        $this->query("INSERT INTO partylist (id, name, description, created_by) 
                  VALUES ('$partylistId', '$partyName', '$description', '$createdBy')");

        // Register candidates
        foreach ($candidates as $candidate) {
            $candidateId = $this->generateUUID();
            $userId = $this->generateUUID();
            $studentId = $candidate['student_id'];
            $firstName = $candidate['first_name'];
            $lastName = $candidate['last_name'];
            $positionId = $candidate['position_id'];
            $photoUrl = $candidate['photo_url'] ?? 'default_photo_url.jpg'; // Use a default URL if none is provided

            // Auto-generate password
            $password = $lastName . $studentId;
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

            // Insert user account
            $this->query("INSERT INTO users (id, email, student_id, first_name, last_name, course, year_level, hashed_password, role)
                      VALUES ('$userId', '', '$studentId', '$firstName', '$lastName', '', 0, '$hashedPassword', 'student')");

            // Insert candidate
            $this->query("INSERT INTO candidates (id, election_id, user_id, student_id, first_name, last_name, position_id, partylist_id, photo_url)
                      VALUES ('$candidateId', NULL, '$userId', '$studentId', '$firstName', '$lastName', '$positionId', '$partylistId', '$photoUrl')");
        }
    }
}

$database = new Database();
$db = $database->connect();

// Create a global database connection
try {
    $conn = $database->connect();
} catch (Exception $e) {
    die("Database connection error: " . $e->getMessage());
}
// try {
//     $db = new PDO('mysql:host=localhost;dbname=pollify_db', 'root', '');
//     $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// } catch (PDOException $e) {
//     echo 'Connection failed: ' . $e->getMessage();
// }

$database->createTables();
$database->insertDefaultPositions();
$database->disconnect();
