<?php 
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "skillbridge_bd";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
        if($this->conn->connect_error)
            {
                die("Database Conncection failed". $this->conn->connect_error);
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

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt= $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function createUser($name, $phone, $email, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $PhoneValue = $phone == "" ? null : $phone;
        $sql = "INSERT INTO users (name, phone, email, username, password, role, status) VALUES (?, ?, ?, ?, ?, 'admin', 'active')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssss", $name, $PhoneValue, $email, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success; 
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT id, name, username, role, password, status FROM users WHERE username = ? AND role = 'admin'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($user && $user["status"] == "active" && password_verify($password, $user["password"]))
            {
                unset($user["password"]);
                return $user;
            }
        return null;
    }

    public function updateAdminLogin($userId)
    {
        $sql = "UPDATE users SET last_login_at = NOW(), failed_login_attempts = 0, locked_until = NULL WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function getUserId($username)
    {
        $sql = "SELECT id FROM users WHERE username = ? AND role = 'admin' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user)
            {
                return (int) $user["id"];
            }
        return 0;
    }

    public function getDepartmentId($name)
    {
        $sql = "SELECT id FROM departments WHERE name = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $result = $stmt->get_result();
        $department = $result->fetch_assoc();
        $stmt->close();
        if($department)
            {
                return (int) $department["id"];
            }
        return 0;
    }

    public function createAdminStaff($userId, $fullName, $email, $staffRole, $departmentId, $createdBy)
    {
        $sql = "INSERT INTO staff (user_id, full_name, email, staff_role, department_id, employment_type, start_date, salary, status, created_by) VALUES (?, ?, ?, ?, ?, 'full-time', CURDATE(), NULL, 'active', ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("isssii", $userId, $fullName, $email, $staffRole, $departmentId, $createdBy);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function addPermission($userId, $permission)
    {
        $sql = "INSERT INTO user_permissions (user_id, permission) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("is", $userId, $permission);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function deleteUser($userId)
    {
        $sql = "DELETE FROM staff WHERE user_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->close();

        $sql = "DELETE FROM users WHERE id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function staffEmailExists($email)
    {
        $sql = "SELECT id FROM staff WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function addStaff($fullName, $email, $phone, $staffRole, $departmentId, $employmentType, $startDate, $salary, $createdBy)
    {
        $sql = "INSERT INTO staff (full_name, email, phone, staff_role, department_id, employment_type, start_date, salary, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'active', ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssissdi", $fullName, $email, $phone, $staffRole, $departmentId, $employmentType, $startDate, $salary, $createdBy);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function categoryCodeExists($code)
    {
        $sql = "SELECT id FROM categories WHERE code = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function categoryNameExists($name)
    {
        $sql = "SELECT id FROM categories WHERE name = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $name);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }

    public function getSkills()
    {
        $sql = "SELECT id, name FROM skills ORDER BY name";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $skills = [];
        while($row = $result->fetch_assoc())
            {
                $skills[] = $row;
            }
        $stmt->close();
        return $skills;
    }

    public function addCategory($code, $name, $leadName, $description, $minBudget, $maxBudget, $status, $createdBy)
    {
        $sql = "INSERT INTO categories (code, name, lead_name, description, min_budget, max_budget, status, created_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssddsi", $code, $name, $leadName, $description, $minBudget, $maxBudget, $status, $createdBy);
        $success = $stmt->execute();
        $categoryId = $this->conn->insert_id;
        $stmt->close();
        if($success)
            {
                return (int) $categoryId;
            }
        return 0;
    }

    public function addCategorySkill($categoryId, $skillId)
    {
        $sql = "INSERT INTO category_skills (category_id, skill_id) VALUES (?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $categoryId, $skillId);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function saveReport($generatedBy, $reportType, $userType, $fromDate, $toDate, $sections, $format, $sendTo, $filePath)
    {
        $sql = "INSERT INTO generated_reports (generated_by, report_type, user_type, date_from, date_to, sections, format, send_to, file_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'generated')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssssss", $generatedBy, $reportType, $userType, $fromDate, $toDate, $sections, $format, $sendTo, $filePath);
        $success = $stmt->execute();
        $reportId = $this->conn->insert_id;
        $stmt->close();
        if($success)
            {
                return (int) $reportId;
            }
        return 0;
    }

    public function getReport($reportId, $userId)
    {
        $sql = "SELECT id, generated_by, report_type, user_type, date_from, date_to, sections, format, send_to, file_path, status, created_at FROM generated_reports WHERE id = ? AND generated_by = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $reportId, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $report = $result->fetch_assoc();
        $stmt->close();
        return $report;
    }

    public function getProjectActivity($fromDate, $toDate)
    {
        $sql = "SELECT p.id, p.title, u.name AS client, c.name AS category, p.status, p.min_budget, p.max_budget, p.deadline, p.created_at FROM projects p JOIN users u ON p.client_id = u.id JOIN categories c ON p.category_id = c.id WHERE DATE(p.created_at) BETWEEN ? AND ? ORDER BY p.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
            {
                $rows[] = $row;
            }
        $stmt->close();
        return $rows;
    }

    public function getPlatformRevenue($fromDate, $toDate)
    {
        $sql = "SELECT pay.payment_code, u.name AS client, pay.amount, pay.method, pay.status, pay.paid_at, pay.created_at FROM payments pay JOIN users u ON pay.client_id = u.id WHERE DATE(pay.created_at) BETWEEN ? AND ? ORDER BY pay.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
            {
                $rows[] = $row;
            }
        $stmt->close();
        return $rows;
    }

    public function getFreelancerPerformance($fromDate, $toDate)
    {
        $sql = "SELECT u.username, u.name, (SELECT COUNT(*) FROM services s WHERE s.freelancer_id = u.id) AS services, (SELECT COUNT(*) FROM proposals p WHERE p.freelancer_id = u.id) AS proposals, (SELECT COUNT(*) FROM orders o WHERE o.freelancer_id = u.id) AS orders, (SELECT COALESCE(SUM(pay.amount), 0) FROM payments pay JOIN orders o2 ON pay.order_id = o2.id WHERE o2.freelancer_id = u.id AND pay.status = 'completed') AS earnings FROM users u WHERE u.role = 'freelancer' AND DATE(u.created_at) BETWEEN ? AND ? ORDER BY earnings DESC, u.name";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
            {
                $rows[] = $row;
            }
        $stmt->close();
        return $rows;
    }

    public function getClientEngagement($fromDate, $toDate)
    {
        $sql = "SELECT u.username, u.name, cp.company_name, (SELECT COUNT(*) FROM projects p WHERE p.client_id = u.id) AS projects, (SELECT COUNT(*) FROM orders o WHERE o.client_id = u.id) AS orders, (SELECT COALESCE(SUM(pay.amount), 0) FROM payments pay WHERE pay.client_id = u.id AND pay.status = 'completed') AS total_paid FROM users u LEFT JOIN client_profiles cp ON cp.user_id = u.id WHERE u.role = 'client' AND DATE(u.created_at) BETWEEN ? AND ? ORDER BY total_paid DESC, u.name";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
            {
                $rows[] = $row;
            }
        $stmt->close();
        return $rows;
    }

    public function getDisputeResolution($fromDate, $toDate)
    {
        $sql = "SELECT d.dispute_code, o.order_code, d.category, d.status, d.created_at, d.reviewed_at FROM disputes d JOIN orders o ON d.order_id = o.id WHERE DATE(d.created_at) BETWEEN ? AND ? ORDER BY d.created_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $fromDate, $toDate);
        $stmt->execute();
        $result = $stmt->get_result();
        $rows = [];
        while($row = $result->fetch_assoc())
            {
                $rows[] = $row;
            }
        $stmt->close();
        return $rows;
    }

}
?>
