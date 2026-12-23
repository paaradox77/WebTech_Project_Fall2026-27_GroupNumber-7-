<?php
require_once __DIR__ . "/../../Model/db.php";

class Database
{
    private mysqli $conn;
    public string $lastError = "";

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

    public function emailExists(string $email): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function freelancerIdExists(string $freelancerCode): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->bind_param("s", $freelancerCode);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function phoneExists(string $phone): bool
    {
        $stmt = $this->conn->prepare("SELECT id FROM users WHERE phone = ?");
        $stmt->bind_param("s", $phone);
        $stmt->execute();
        $result = $stmt->get_result();
        $exists = $result->num_rows > 0;
        $stmt->close();
        return $exists;
    }

    public function registerFreelancer(string $freelancerCode, string $fullName, string $email, string $phone, string $dob, string $password): bool
    {
        $this->lastError = "";
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $this->conn->begin_transaction();
        try {
            $stmt = $this->conn->prepare(
                "INSERT INTO users (username, role, name, email, phone, password, status) VALUES (?, 'freelancer', ?, ?, ?, ?, 'active')"
            );
            $stmt->bind_param("sssss", $freelancerCode, $fullName, $email, $phone, $hash);
            $stmt->execute();
            $userId = (int) $this->conn->insert_id;
            $stmt->close();

            $prof = $this->conn->prepare(
                "INSERT INTO freelancer_profiles (user_id, date_of_birth) VALUES (?, ?)"
            );
            $prof->bind_param("is", $userId, $dob);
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

    public function loginFreelancer(string $identifier, string $password): ?array
    {
        $stmt = $this->conn->prepare(
            "SELECT id, username AS freelancer_code, name AS full_name, email, password AS password_hash, status
             FROM users
             WHERE (email = ? OR username = ?) AND role = 'freelancer'"
        );
        $stmt->bind_param("ss", $identifier, $identifier);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($user && $user["status"] === "active" && password_verify($password, $user["password_hash"])) {
            $upd = $this->conn->prepare("UPDATE users SET last_login_at = NOW(), failed_login_attempts = 0, locked_until = NULL WHERE id = ?");
            $upd->bind_param("i", $user["id"]);
            $upd->execute();
            $upd->close();
            return $user;
        }
        return null;
    }

    public function getCategories(): array
    {
        $result = $this->conn->query("SELECT id, name FROM categories WHERE status = 'open' ORDER BY name");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function createService(int $freelancerId, string $title, int $categoryId, string $description, float $price, int $deliveryDays, ?string $thumbnailPath): bool
    {
        $stmt = $this->conn->prepare(
            "INSERT INTO services (freelancer_id, category_id, title, description, price, delivery_days, thumbnail_path, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'published')"
        );
        $stmt->bind_param("iissdis", $freelancerId, $categoryId, $title, $description, $price, $deliveryDays, $thumbnailPath);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getProjects(string $search = "", string $categoryId = "", string $minBudget = "", string $maxBudget = "", string $skill = "", string $deadline = ""): array
    {
        $sql = "SELECT p.id, p.title, c.name AS category, p.min_budget, p.max_budget, p.deadline
                FROM projects p
                JOIN categories c ON p.category_id = c.id
                WHERE p.status = 'open'";
        $types = "";
        $params = [];

        if ($search !== "") {
            $sql .= " AND (p.title LIKE ? OR p.description LIKE ?)";
            $like = "%" . $search . "%";
            $types .= "ss";
            $params[] = $like;
            $params[] = $like;
        }
        if ($categoryId !== "" && ctype_digit($categoryId)) {
            $sql .= " AND p.category_id = ?";
            $types .= "i";
            $params[] = (int) $categoryId;
        }
        if ($minBudget !== "" && is_numeric($minBudget)) {
            $sql .= " AND p.max_budget >= ?";
            $types .= "d";
            $params[] = (float) $minBudget;
        }
        if ($maxBudget !== "" && is_numeric($maxBudget)) {
            $sql .= " AND p.min_budget <= ?";
            $types .= "d";
            $params[] = (float) $maxBudget;
        }
        if ($skill !== "") {
            $sql .= " AND EXISTS (
                        SELECT 1 FROM project_skills ps
                        JOIN skills s ON ps.skill_id = s.id
                        WHERE ps.project_id = p.id AND s.name LIKE ?
                     )";
            $types .= "s";
            $params[] = "%" . $skill . "%";
        }
        if ($deadline !== "") {
            $sql .= " AND p.deadline <= ?";
            $types .= "s";
            $params[] = $deadline;
        }

        $sql .= " ORDER BY p.id DESC";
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
        $result = $this->conn->query("SELECT id, title, min_budget, max_budget FROM projects WHERE status = 'open' ORDER BY id DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    public function getProjectById(int $id): ?array
    {
        $stmt = $this->conn->prepare("SELECT id, title, min_budget, max_budget FROM projects WHERE id = ? AND status = 'open'");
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
            "INSERT INTO proposals (project_id, freelancer_id, cover_letter, proposed_price, delivery_days, portfolio_url, status)
             VALUES (?, ?, ?, ?, ?, ?, 'submitted')"
        );
        $stmt->bind_param("iisdis", $projectId, $freelancerId, $coverLetter, $proposedPrice, $deliveryDays, $portfolioUrl);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
