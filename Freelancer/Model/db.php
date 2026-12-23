<?php
class Database
{
    private string $host = "localhost";
    private string $dbname = "skillbridge_bd";
    private string $user = "root";
    private string $pass = "";
    private mysqli $conn;

    public function __construct()
    {
        try {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            $this->conn->set_charset("utf8mb4");
        } catch (mysqli_sql_exception $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public function __destruct()
    {
        if (isset($this->conn)) {
            $this->conn->close();
        }
    }

    public function emailExists(string $email): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM freelancers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function registerFreelancer(string $fullName, string $email, string $phone, string $dob, string $password): ?string
    {
        $code = "FRE-" . random_int(1000, 9999);
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $this->conn->prepare(
            "INSERT INTO freelancers (freelancer_code, full_name, email, phone, dob, password_hash) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("ssssss", $code, $fullName, $email, $phone, $dob, $hash);
        $ok = $stmt->execute();
        $stmt->close();

        return $ok ? $code : null;
    }

    public function loginFreelancer(string $identifier, string $password): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, freelancer_code, full_name, email, password_hash FROM freelancers WHERE email = ? OR freelancer_code = ?"
        );
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user["password_hash"])) {
            return $user;
        }
        return null;
    }

    public function createService(int $freelancerId, string $title, string $category, string $description, float $price, int $deliveryDays, ?string $imagePath): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO services (freelancer_id, title, category, description, price, delivery_days, image_path) VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("isssdis", $freelancerId, $title, $category, $description, $price, $deliveryDays, $imagePath);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getProjects(string $search = "", string $category = "", string $minBudget = "", string $maxBudget = "", string $skill = "", string $deadline = ""): array
    {
        $sql = "SELECT id, title, category, required_skills, min_budget, max_budget, deadline FROM projects WHERE status = 'Open'";
        $types = "";
        $params = [];

        if ($search !== "") {
            $sql .= " AND (title LIKE ? OR description LIKE ?)";
            $like = "%" . $search . "%";
            $types .= "ss";
            $params[] = $like;
            $params[] = $like;
        }
        if ($category !== "") {
            $sql .= " AND category = ?";
            $types .= "s";
            $params[] = $category;
        }
        if ($minBudget !== "" && is_numeric($minBudget)) {
            $sql .= " AND max_budget >= ?";
            $types .= "d";
            $params[] = (float) $minBudget;
        }
        if ($maxBudget !== "" && is_numeric($maxBudget)) {
            $sql .= " AND min_budget <= ?";
            $types .= "d";
            $params[] = (float) $maxBudget;
        }
        if ($skill !== "") {
            $sql .= " AND required_skills LIKE ?";
            $types .= "s";
            $params[] = "%" . $skill . "%";
        }
        if ($deadline !== "") {
            $sql .= " AND deadline <= ?";
            $types .= "s";
            $params[] = $deadline;
        }

        $sql .= " ORDER BY id DESC";
        $stmt = $this->conn->prepare($sql);
        if (!empty($params)) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $rows = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $rows;
    }

    public function getAllOpenProjects(): array
    {
        $result = $this->conn->query("SELECT id, title, min_budget, max_budget FROM projects WHERE status = 'Open' ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getProjectById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, title, min_budget, max_budget FROM projects WHERE id = ? AND status = 'Open'");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    public function hasProposed(int $projectId, int $freelancerId): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM proposals WHERE project_id = ? AND freelancer_id = ?");
        $stmt->bind_param("ii", $projectId, $freelancerId);
        $stmt->execute();
        $exists = $stmt->get_result()->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function submitProposal(int $projectId, int $freelancerId, string $coverLetter, float $proposedPrice, int $deliveryDays, string $portfolioUrl): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO proposals (project_id, freelancer_id, cover_letter, proposed_price, delivery_days, portfolio_url) VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param("iisdis", $projectId, $freelancerId, $coverLetter, $proposedPrice, $deliveryDays, $portfolioUrl);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
