<?php
// Model: the only file that contains SQL. Every query uses a prepared statement.
class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "skillbridge";

    private $conn;

    public function __construct()
    {
        // Same behaviour on every PHP version: a failed query throws an exception
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
            {
                die("Database Connection failed" . $this->conn->connect_error);
            }
        $this->conn->set_charset("utf8mb4");
    }

    public function __destruct()
    {
        if($this->conn)
            {
                $this->conn->close();
            }
    }

    // Several writes that must succeed or fail together
    public function begin()    { $this->conn->begin_transaction(); }
    public function commit()   { $this->conn->commit(); }
    public function rollback() { $this->conn->rollback(); }

    // Reads every row of a finished SELECT statement into an array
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

    // ---------------------------------------------------------- clients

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
                $success = false; // for example: the same email was registered a moment ago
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

    // Returns the client only while the account is still Active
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

    // --------------------------------------------------------- projects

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

    // Changes Open to Hired. Returns false if it is not my project or not Open any more.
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

    // True when proposals or orders point to this project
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

    // ------------------------------------------------------ freelancers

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

    // -------------------------------------------------------- proposals

    // Live proposals for the open projects of one client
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

    // Returns the id of the matching live proposal, or 0 when there is none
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

    // ----------------------------------------------------------- orders

    // Returns the new order id, or 0 if the insert failed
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

    // Changes Unpaid to Paid. Returns false if the order was paid or cancelled already.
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

    // Cancels my unpaid hire, opens the project again and releases the proposal.
    // Call between begin() and commit().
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
                $success = false; // order_id is UNIQUE, so a second payment is refused
            }
        $stmt->close();
        return $success;
    }
}
?>
