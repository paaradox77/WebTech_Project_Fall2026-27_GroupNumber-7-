<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "skillbridge";

    private $conn;

    public function __construct()
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->pass);
        if($this->conn->connect_error)
            {
                die("Database Connection failed" . $this->conn->connect_error);
            }
        $this->conn->set_charset("utf8mb4");
        $this->conn->query("CREATE DATABASE IF NOT EXISTS `" . $this->dbname . "` CHARACTER SET utf8mb4");
        $this->conn->select_db($this->dbname);
        $this->prepareTables();
    }


    private function prepareTables()
    {
        $created = "DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP";
        $number = "INT NOT NULL DEFAULT 0";
        $tables = [
            "clients" => ["name" => "VARCHAR(80) NOT NULL DEFAULT ''", "email" => "VARCHAR(100) NOT NULL DEFAULT ''",
                "phone" => "VARCHAR(20) NOT NULL DEFAULT ''", "company_name" => "VARCHAR(100) NULL",
                "password" => "VARCHAR(255) NOT NULL DEFAULT ''", "status" => "VARCHAR(20) NOT NULL DEFAULT 'Active'", "created_at" => $created],
            "freelancers" => ["name" => "VARCHAR(80) NOT NULL DEFAULT ''", "title" => "VARCHAR(100) NULL",
                "status" => "VARCHAR(20) NOT NULL DEFAULT 'Active'"],
            "projects" => ["client_id" => $number, "title" => "VARCHAR(100) NOT NULL DEFAULT ''", "category" => "VARCHAR(50) NOT NULL DEFAULT ''",
                "description" => "TEXT NULL", "skills" => "VARCHAR(255) NOT NULL DEFAULT ''", "budget" => $number, "deadline" => "DATE NULL",
                "status" => "VARCHAR(20) NOT NULL DEFAULT 'Open'", "hired_freelancer_id" => "INT NULL", "created_at" => $created],
            "proposals" => ["project_id" => $number, "freelancer_id" => $number, "proposed_price" => $number, "delivery_days" => $number,
                "status" => "VARCHAR(40) NOT NULL DEFAULT 'Pending Client Review'"],
            "orders" => ["client_id" => $number, "project_id" => $number, "freelancer_id" => $number, "proposal_id" => "INT NULL",
                "amount" => $number, "delivery_deadline" => "DATE NULL", "status" => "VARCHAR(20) NOT NULL DEFAULT 'Hired'",
                "payment_status" => "VARCHAR(20) NOT NULL DEFAULT 'Unpaid'", "created_at" => $created],
            "transactions" => ["order_id" => $number, "client_id" => $number, "freelancer_id" => $number, "amount" => $number,
                "method" => "VARCHAR(20) NOT NULL DEFAULT ''", "mobile_number" => "VARCHAR(20) NOT NULL DEFAULT ''",
                "status" => "VARCHAR(20) NOT NULL DEFAULT 'Success'", "created_at" => $created]
        ];
        $unique = ["clients" => "email", "transactions" => "order_id"];
        $unique = ["clients" => "email", "transactions" => "order_id"];

        foreach($tables as $table => $columns)
            {
                $this->conn->query("CREATE TABLE IF NOT EXISTS `$table` (id INT AUTO_INCREMENT PRIMARY KEY) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
                $existing = [];
                foreach($this->conn->query("SHOW COLUMNS FROM `$table`") as $row)
                    {
                        $existing[] = strtolower($row["Field"]);
                    }
                if(!in_array("id", $existing))
                    {
                        $this->conn->query("ALTER TABLE `$table` ADD COLUMN id INT NOT NULL AUTO_INCREMENT UNIQUE FIRST");
                    }
                foreach($columns as $column => $definition)
                    {
                        if(!in_array($column, $existing))
                            {
                                $this->conn->query("ALTER TABLE `$table` ADD COLUMN `$column` $definition");
                            }
                    }
                if(isset($unique[$table]))
                    {
                        $column = $unique[$table];
                        if($this->conn->query("SHOW INDEX FROM `$table` WHERE Column_name = '$column' AND Non_unique = 0")->num_rows == 0)
                            {
                                try
                                    {
                                        $this->conn->query("ALTER TABLE `$table` ADD UNIQUE (`$column`)");
                                    }
                                catch(mysqli_sql_exception $e)
                                    {
                                        error_log($e->getMessage()); 
                                    }
                            }
                    }
            }
    }

    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    public function begin()    { $this->conn->begin_transaction(); }
    public function commit()   { $this->conn->commit(); }
    public function rollback() { $this->conn->rollback(); }

    private function getRows($stmt)
    {
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
            {
                $rows[] = $row;
            }
        $stmt->close();
        return $rows;
    }


    public function emailExist($email)
    {
        $sql = "SELECT id FROM clients WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createClient($name, $email, $phone, $company, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO clients (name, email, phone, company_name, password) VALUES (?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $email, $phone, $company, $hashpassword);
        try
            {
                $success = $stmt->execute();
            }
        catch(mysqli_sql_exception $e)
            {
                $success = false; 
            }
        $stmt->close();
        return $success;
    }

    public function loginClient($email, $password)
    {
        $sql = "SELECT id, name, password FROM clients WHERE email = ? AND status = 'Active'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $client = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($client && password_verify($password, $client["password"]))
            {
                return $client;
            }
        return null;
    }

    public function findClient($id)
    {
        $sql = "SELECT id, name, company_name FROM clients WHERE id = ? AND status = 'Active'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $client = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $client;
    }


    public function createProject($clientId, $title, $category, $description, $skills, $budget, $deadline)
    {
        $sql = "INSERT INTO projects (client_id, title, category, description, skills, budget, deadline) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssis", $clientId, $title, $category, $description, $skills, $budget, $deadline);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getProjects($clientId)
    {
        $sql = "SELECT id, title, category, description, skills, budget, deadline, status FROM projects WHERE client_id = ? ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function getOpenProjects($clientId)
    {
        $sql = "SELECT id, title, budget, deadline FROM projects WHERE client_id = ? AND status = 'Open' ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function findOpenProject($projectId, $clientId)
    {
        $sql = "SELECT id, title FROM projects WHERE id = ? AND client_id = ? AND status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $clientId);
        $stmt->execute();
        $project = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $project;
    }

    public function hireOnProject($projectId, $clientId, $freelancerId)
    {
        $sql = "UPDATE projects SET status = 'Hired', hired_freelancer_id = ? WHERE id = ? AND client_id = ? AND status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iii", $freelancerId, $projectId, $clientId);
        $stmt->execute();
        $changed = $stmt->affected_rows == 1;
        $stmt->close();
        return $changed;
    }

    public function updateProject($projectId, $clientId, $title, $category, $description, $skills, $budget, $deadline)
    {
        $sql = "UPDATE projects SET title = ?, category = ?, description = ?, skills = ?, budget = ?, deadline = ?
                WHERE id = ? AND client_id = ? AND status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssisii", $title, $category, $description, $skills, $budget, $deadline, $projectId, $clientId);
        $stmt->execute();
        $stmt->close();
    }

    public function projectHasRecords($projectId)
    {
        $sql = "SELECT (SELECT COUNT(*) FROM proposals WHERE project_id = ?) +
                       (SELECT COUNT(*) FROM orders WHERE project_id = ?) AS total";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $projectId);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row["total"] > 0;
    }

    public function deleteProject($projectId, $clientId)
    {
        $sql = "DELETE FROM projects WHERE id = ? AND client_id = ? AND status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $clientId);
        $stmt->execute();
        $stmt->close();
    }

    public function closeProject($projectId, $clientId)
    {
        $sql = "UPDATE projects SET status = 'Closed' WHERE id = ? AND client_id = ? AND status = 'Open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $clientId);
        $stmt->execute();
        $stmt->close();
    }


    public function getFreelancers()
    {
        $sql = "SELECT id, name, title FROM freelancers WHERE status = 'Active' ORDER BY name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function findFreelancer($id)
    {
        $sql = "SELECT id, name FROM freelancers WHERE id = ? AND status = 'Active'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $freelancer = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $freelancer;
    }

  
    public function getProposals($clientId)
    {
        $sql = "SELECT pr.id, pr.project_id AS projectId, pr.freelancer_id AS freelancerId,
                       pr.proposed_price AS proposedPrice, pr.delivery_days AS deliveryDays, pr.status
                FROM proposals pr
                JOIN projects p ON pr.project_id = p.id
                WHERE p.client_id = ? AND p.status = 'Open'
                AND pr.status NOT IN ('Withdrawn', 'Rejected')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function findProposal($projectId, $freelancerId)
    {
        $sql = "SELECT id FROM proposals WHERE project_id = ? AND freelancer_id = ? AND status NOT IN ('Withdrawn', 'Rejected')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $freelancerId);
        $stmt->execute();
        $proposal = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $proposal ? (int) $proposal["id"] : 0;
    }

    public function acceptProposal($proposalId)
    {
        $sql = "UPDATE proposals SET status = 'Accepted' WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $proposalId);
        $stmt->execute();
        $stmt->close();
    }

   
    public function createOrder($clientId, $projectId, $freelancerId, $proposalId, $amount, $deadline)
    {
        $proposal = $proposalId > 0 ? $proposalId : null;
        $sql = "INSERT INTO orders (client_id, project_id, freelancer_id, proposal_id, amount, delivery_deadline) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiiiis", $clientId, $projectId, $freelancerId, $proposal, $amount, $deadline);
        $success = $stmt->execute();
        $newId = $success ? $this->conn->insert_id : 0;
        $stmt->close();
        return $newId;
    }

    public function getOrders($clientId)
    {
        $sql = "SELECT o.id, p.title AS projectTitle, f.name AS freelancerName, o.amount,
                       o.delivery_deadline AS deliveryDeadline, o.status, o.payment_status AS paymentStatus
                FROM orders o
                JOIN projects p ON o.project_id = p.id
                JOIN freelancers f ON o.freelancer_id = f.id
                WHERE o.client_id = ? ORDER BY o.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function getPayableOrders($clientId)
    {
        $sql = "SELECT o.id, p.title AS projectTitle, f.name AS freelancerName, o.amount
                FROM orders o
                JOIN projects p ON o.project_id = p.id
                JOIN freelancers f ON o.freelancer_id = f.id
                WHERE o.client_id = ? AND o.status <> 'Cancelled' AND o.payment_status = 'Unpaid'
                ORDER BY o.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function findPayableOrder($orderId, $clientId)
    {
        $sql = "SELECT id, freelancer_id AS freelancerId, amount FROM orders
                WHERE id = ? AND client_id = ? AND status <> 'Cancelled' AND payment_status = 'Unpaid'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $orderId, $clientId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $order;
    }


    public function markOrderPaid($orderId, $clientId)
    {
        $sql = "UPDATE orders SET payment_status = 'Paid'
                WHERE id = ? AND client_id = ? AND status <> 'Cancelled' AND payment_status = 'Unpaid'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $orderId, $clientId);
        $stmt->execute();
        $changed = $stmt->affected_rows == 1;
        $stmt->close();
        return $changed;
    }

    
    public function cancelOrder($orderId, $clientId)
    {
        $sql = "UPDATE orders SET status = 'Cancelled'
                WHERE id = ? AND client_id = ? AND status = 'Hired' AND payment_status = 'Unpaid'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $orderId, $clientId);
        $stmt->execute();
        $changed = $stmt->affected_rows == 1;
        $stmt->close();
        if(!$changed)
            {
                return false;
            }

        $sql = "UPDATE projects p JOIN orders o ON o.project_id = p.id
                SET p.status = 'Open', p.hired_freelancer_id = NULL WHERE o.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $stmt->close();

        $sql = "UPDATE proposals pr JOIN orders o ON o.proposal_id = pr.id
                SET pr.status = 'Pending Client Review' WHERE o.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $stmt->close();
        return true;
    }

    public function getTransactions($clientId)
    {
        $sql = "SELECT t.id, p.title AS projectTitle, f.name AS freelancerName, t.amount, t.method,
                       CONCAT('*******', RIGHT(t.mobile_number, 4)) AS mobileNumber, t.status, t.created_at AS paidAt
                FROM transactions t
                JOIN orders o ON t.order_id = o.id
                JOIN projects p ON o.project_id = p.id
                JOIN freelancers f ON t.freelancer_id = f.id
                WHERE t.client_id = ? ORDER BY t.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function createTransaction($orderId, $clientId, $freelancerId, $amount, $method, $mobileNumber)
    {
        $sql = "INSERT INTO transactions (order_id, client_id, freelancer_id, amount, method, mobile_number) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iiiiss", $orderId, $clientId, $freelancerId, $amount, $method, $mobileNumber);
        try
            {
                $success = $stmt->execute();
            }
        catch(mysqli_sql_exception $e)
            {
                $success = false; 
            }
        $stmt->close();
        return $success;
    }
}
?>
