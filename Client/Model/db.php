<?php
require_once __DIR__ . "/../../Model/db.php";

// Model: the only file that contains SQL. Every query uses a prepared statement.
class Database
{
<<<<<<< HEAD
    private $conn;
    public $lastError = "";
=======
    private mysqli $conn;
>>>>>>> 3a501dd2f275a71d49ce6a873e957d0db87a939b

    public function __construct()
    {
        $this->conn = MainDatabase::connect();
    }

    public function __destruct()
    {
        if (isset($this->conn)) {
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
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        $stmt->close();
        return $rows;
    }

    private function findCategoryIdByName($categoryName)
    {
        $sql = "SELECT id FROM categories WHERE name = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $categoryName);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? (int) $row["id"] : 0;
    }

    private function syncProjectSkills($projectId, $skillsText)
    {
        $del = $this->conn->prepare("DELETE FROM project_skills WHERE project_id = ?");
        $del->bind_param("i", $projectId);
        $del->execute();
        $del->close();

        $skills = array_filter(array_map("trim", explode(",", $skillsText)));
        if (empty($skills)) {
            return;
        }

        $find = $this->conn->prepare("SELECT id FROM skills WHERE name = ? LIMIT 1");
        $ins = $this->conn->prepare("INSERT IGNORE INTO project_skills (project_id, skill_id) VALUES (?, ?)");
        foreach ($skills as $skillName) {
            $find->bind_param("s", $skillName);
            $find->execute();
            $row = $find->get_result()->fetch_assoc();
            if ($row) {
                $skillId = (int) $row["id"];
                $ins->bind_param("ii", $projectId, $skillId);
                $ins->execute();
            }
        }
        $find->close();
        $ins->close();
    }

    // ---------------------------------------------------------- clients

    public function emailExist($email)
    {
        $sql = "SELECT id FROM users WHERE email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function phoneExist($phone)
    {
        $sql = "SELECT id FROM users WHERE phone = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createClient($name, $email, $phone, $company, $password)
    {
        $this->lastError = "";
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $this->conn->begin_transaction();
        try {
            $code = MainDatabase::nextCode($this->conn, "CLI");
            $sql = "INSERT INTO users (username, role, name, email, phone, password, status) VALUES (?, 'client', ?, ?, ?, ?, 'active')";
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("sssss", $code, $name, $email, $phone, $hashpassword);
            $stmt->execute();
            $userId = (int) $this->conn->insert_id;
            $stmt->close();

            $prof = $this->conn->prepare("INSERT INTO client_profiles (user_id, company_name) VALUES (?, ?)");
            $prof->bind_param("is", $userId, $company);
            $prof->execute();
            $prof->close();

            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            $this->lastError = $e->getMessage();
            return false;
        }
    }

    public function loginClient($email, $password)
    {
        $sql = "SELECT id, name, password FROM users WHERE email = ? AND role = 'client' AND status = 'active'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $client = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($client && password_verify($password, $client["password"])) {
            $upd = $this->conn->prepare("UPDATE users SET last_login_at = NOW(), failed_login_attempts = 0, locked_until = NULL WHERE id = ?");
            $upd->bind_param("i", $client["id"]);
            $upd->execute();
            $upd->close();
            return $client;
        }
        return null;
    }

    // Returns the client only while the account is still active
    public function findClient($id)
    {
        $sql = "SELECT u.id, u.name, cp.company_name
                FROM users u
                LEFT JOIN client_profiles cp ON cp.user_id = u.id
                WHERE u.id = ? AND u.role = 'client' AND u.status = 'active'";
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
        $categoryId = $this->findCategoryIdByName($category);
        if ($categoryId === 0) {
            return false;
        }

        $this->conn->begin_transaction();
        try {
            $sql = "INSERT INTO projects (client_id, category_id, title, description, min_budget, max_budget, deadline, status)
                    VALUES (?, ?, ?, ?, ?, ?, ?, 'open')";
            $stmt = $this->conn->prepare($sql);
            $budgetVal = (float) $budget;
            $stmt->bind_param("iissdds", $clientId, $categoryId, $title, $description, $budgetVal, $budgetVal, $deadline);
            $stmt->execute();
            $projectId = (int) $this->conn->insert_id;
            $stmt->close();

            $this->syncProjectSkills($projectId, $skills);
            $this->conn->commit();
            return true;
        } catch (mysqli_sql_exception $e) {
            $this->conn->rollback();
            return false;
        }
    }

    public function getProjects($clientId)
    {
        $sql = "SELECT p.id, p.title, c.name AS category, p.description,
                       COALESCE(GROUP_CONCAT(s.name ORDER BY s.name SEPARATOR ','), '') AS skills,
                       ROUND(p.max_budget) AS budget, p.deadline,
                       CASE p.status
                           WHEN 'open' THEN 'Open'
                           WHEN 'in_progress' THEN 'Hired'
                           WHEN 'closed' THEN 'Closed'
                           ELSE 'Cancelled'
                       END AS status
                FROM projects p
                JOIN categories c ON p.category_id = c.id
                LEFT JOIN project_skills ps ON ps.project_id = p.id
                LEFT JOIN skills s ON s.id = ps.skill_id
                WHERE p.client_id = ?
                GROUP BY p.id
                ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function getOpenProjects($clientId)
    {
        $sql = "SELECT id, title, ROUND(max_budget) AS budget, deadline FROM projects WHERE client_id = ? AND status = 'open' ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function findOpenProject($projectId, $clientId)
    {
        $sql = "SELECT id, title FROM projects WHERE id = ? AND client_id = ? AND status = 'open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $clientId);
        $stmt->execute();
        $project = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $project;
    }

    // Changes open to in_progress. Returns false if it is not my project or not open any more.
    public function hireOnProject($projectId, $clientId, $freelancerId)
    {
        $freelancer = $this->findFreelancer($freelancerId);
        if (!$freelancer) {
            return false;
        }
        $sql = "UPDATE projects SET status = 'in_progress' WHERE id = ? AND client_id = ? AND status = 'open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $clientId);
        $stmt->execute();
        $changed = $stmt->affected_rows == 1;
        $stmt->close();
        return $changed;
    }

    public function updateProject($projectId, $clientId, $title, $category, $description, $skills, $budget, $deadline)
    {
        $categoryId = $this->findCategoryIdByName($category);
        if ($categoryId === 0) {
            return;
        }
        $sql = "UPDATE projects SET title = ?, category_id = ?, description = ?, min_budget = ?, max_budget = ?, deadline = ?
                WHERE id = ? AND client_id = ? AND status = 'open'";
        $stmt = $this->conn->prepare($sql);
        $budgetVal = (float) $budget;
        $stmt->bind_param("sisddsii", $title, $categoryId, $description, $budgetVal, $budgetVal, $deadline, $projectId, $clientId);
        $stmt->execute();
        $stmt->close();

        $this->syncProjectSkills($projectId, $skills);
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
        $sql = "DELETE FROM projects WHERE id = ? AND client_id = ? AND status = 'open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $clientId);
        $stmt->execute();
        $stmt->close();
    }

    public function closeProject($projectId, $clientId)
    {
        $sql = "UPDATE projects SET status = 'closed' WHERE id = ? AND client_id = ? AND status = 'open'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $clientId);
        $stmt->execute();
        $stmt->close();
    }

    // ------------------------------------------------------ freelancers

    public function getFreelancers()
    {
        $sql = "SELECT u.id, u.name, COALESCE(fp.professional_title, 'Freelancer') AS title
                FROM users u
                LEFT JOIN freelancer_profiles fp ON fp.user_id = u.id
                WHERE u.role = 'freelancer' AND u.status = 'active'
                ORDER BY u.name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function findFreelancer($id)
    {
        $sql = "SELECT id, name FROM users WHERE id = ? AND role = 'freelancer' AND status = 'active'";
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
                       ROUND(pr.proposed_price) AS proposedPrice, pr.delivery_days AS deliveryDays,
                       CASE pr.status
                           WHEN 'submitted' THEN 'Pending Client Review'
                           WHEN 'shortlisted' THEN 'Shortlisted'
                           WHEN 'accepted' THEN 'Accepted'
                           WHEN 'rejected' THEN 'Rejected'
                           ELSE 'Withdrawn'
                       END AS status
                FROM proposals pr
                JOIN projects p ON pr.project_id = p.id
                WHERE p.client_id = ? AND p.status = 'open'
                AND pr.status NOT IN ('withdrawn', 'rejected')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    // Returns the id of the matching live proposal, or 0 when there is none
    public function findProposal($projectId, $freelancerId)
    {
        $sql = "SELECT id FROM proposals WHERE project_id = ? AND freelancer_id = ? AND status NOT IN ('withdrawn', 'rejected')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $projectId, $freelancerId);
        $stmt->execute();
        $proposal = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $proposal ? (int) $proposal["id"] : 0;
    }

    public function acceptProposal($proposalId)
    {
        $sql = "UPDATE proposals SET status = 'accepted' WHERE id = ?";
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
        $orderCode = MainDatabase::nextCode($this->conn, "ORD");
        $amountVal = (float) $amount;
        $sql = "INSERT INTO orders (order_code, client_id, freelancer_id, project_id, proposal_id, agreed_price, delivery_deadline, agreement_accepted, status)
                VALUES (?, ?, ?, ?, ?, ?, ?, 1, 'pending')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siiiids", $orderCode, $clientId, $freelancerId, $projectId, $proposal, $amountVal, $deadline);
        $success = $stmt->execute();
        $newId = $success ? $this->conn->insert_id : 0;
        $stmt->close();
        return $newId;
    }

    public function getOrders($clientId)
    {
        $sql = "SELECT o.id, COALESCE(p.title, sv.title, o.order_code) AS projectTitle, f.name AS freelancerName, ROUND(o.agreed_price) AS amount,
                       o.delivery_deadline AS deliveryDeadline,
                       CASE o.status
                           WHEN 'cancelled' THEN 'Cancelled'
                           WHEN 'completed' THEN 'Completed'
                           WHEN 'disputed' THEN 'Disputed'
                           ELSE 'Hired'
                       END AS status,
                       IF(EXISTS(SELECT 1 FROM payments pay WHERE pay.order_id = o.id AND pay.status = 'completed'), 'Paid', 'Unpaid') AS paymentStatus
                FROM orders o
                LEFT JOIN projects p ON o.project_id = p.id
                LEFT JOIN services sv ON o.service_id = sv.id
                JOIN users f ON o.freelancer_id = f.id
                WHERE o.client_id = ? ORDER BY o.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function getPayableOrders($clientId)
    {
        $sql = "SELECT o.id, COALESCE(p.title, sv.title, o.order_code) AS projectTitle, f.name AS freelancerName, ROUND(o.agreed_price) AS amount
                FROM orders o
                LEFT JOIN projects p ON o.project_id = p.id
                LEFT JOIN services sv ON o.service_id = sv.id
                JOIN users f ON o.freelancer_id = f.id
                WHERE o.client_id = ? AND o.status <> 'cancelled'
                  AND NOT EXISTS (SELECT 1 FROM payments pay WHERE pay.order_id = o.id AND pay.status = 'completed')
                ORDER BY o.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function findPayableOrder($orderId, $clientId)
    {
        $sql = "SELECT id, freelancer_id AS freelancerId, agreed_price AS amount FROM orders
                WHERE id = ? AND client_id = ? AND status <> 'cancelled'
                  AND NOT EXISTS (SELECT 1 FROM payments pay WHERE pay.order_id = orders.id AND pay.status = 'completed')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $orderId, $clientId);
        $stmt->execute();
        $order = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $order;
    }

    // Changes pending to active once paid. Returns false if already paid or cancelled.
    public function markOrderPaid($orderId, $clientId)
    {
        $sql = "UPDATE orders SET status = 'active'
                WHERE id = ? AND client_id = ? AND status <> 'cancelled'
                  AND NOT EXISTS (SELECT 1 FROM payments pay WHERE pay.order_id = orders.id AND pay.status = 'completed')";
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
        $sql = "UPDATE orders SET status = 'cancelled'
                WHERE id = ? AND client_id = ? AND status IN ('pending', 'active')
                  AND NOT EXISTS (SELECT 1 FROM payments pay WHERE pay.order_id = orders.id AND pay.status = 'completed')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $orderId, $clientId);
        $stmt->execute();
        $changed = $stmt->affected_rows == 1;
        $stmt->close();
        if (!$changed) {
            return false;
        }

        $sql = "UPDATE projects p JOIN orders o ON o.project_id = p.id
                SET p.status = 'open' WHERE o.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $stmt->close();

        $sql = "UPDATE proposals pr JOIN orders o ON o.proposal_id = pr.id
                SET pr.status = 'submitted' WHERE o.id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $orderId);
        $stmt->execute();
        $stmt->close();
        return true;
    }

    public function getTransactions($clientId)
    {
        $sql = "SELECT pay.id, COALESCE(p.title, sv.title, o.order_code) AS projectTitle, f.name AS freelancerName, ROUND(pay.amount) AS amount,
                       CASE pay.method
                           WHEN 'bkash' THEN 'bKash'
                           WHEN 'nagad' THEN 'Nagad'
                           WHEN 'rocket' THEN 'Rocket'
                           ELSE 'Card'
                       END AS method,
                       CONCAT('*******', COALESCE(pay.mobile_last4, pay.card_last4, '0000')) AS mobileNumber,
                       CASE pay.status
                           WHEN 'completed' THEN 'Paid'
                           WHEN 'refunded' THEN 'Refunded'
                           WHEN 'failed' THEN 'Failed'
                           ELSE 'Pending'
                       END AS status,
                       COALESCE(pay.paid_at, pay.created_at) AS paidAt
                FROM payments pay
                JOIN orders o ON pay.order_id = o.id
                LEFT JOIN projects p ON o.project_id = p.id
                LEFT JOIN services sv ON o.service_id = sv.id
                JOIN users f ON o.freelancer_id = f.id
                WHERE pay.client_id = ? ORDER BY pay.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $clientId);
        $stmt->execute();
        return $this->getRows($stmt);
    }

    public function createTransaction($orderId, $clientId, $freelancerId, $amount, $method, $mobileNumber)
    {
        $check = $this->conn->prepare("SELECT id FROM payments WHERE order_id = ? AND status = 'completed' LIMIT 1");
        $check->bind_param("i", $orderId);
        $check->execute();
        $alreadyPaid = $check->get_result()->num_rows > 0;
        $check->close();
        if ($alreadyPaid) {
            return false;
        }

        $paymentCode = MainDatabase::nextCode($this->conn, "TXN");
        $methodDb = strtolower($method);
        $last4 = substr($mobileNumber, -4);
        $ref = "SIM-" . substr($paymentCode, 4);
        $amountVal = (float) $amount;

        $sql = "INSERT INTO payments (payment_code, order_id, client_id, amount, method, mobile_last4, provider_reference, status, paid_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, 'completed', NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("siidsss", $paymentCode, $orderId, $clientId, $amountVal, $methodDb, $last4, $ref);
        try {
            $success = $stmt->execute();
        } catch (mysqli_sql_exception $e) {
            $success = false;
        }
        $stmt->close();
        return $success;
    }
}
?>
