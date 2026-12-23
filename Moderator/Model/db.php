<?php
require_once __DIR__ . "/../../Model/db.php";

class Database
{
    private mysqli $conn;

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

    public function userExist($username, $email)
    {
        $sql = "SELECT id FROM users WHERE username = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows() > 0;
        $stmt->close();
        return $exist;
    }

    public function createUser($name, $email, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, username, password, role, status) VALUES (?, ?, ?, ?, 'moderator', 'active')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT id, name, username, password, status FROM users WHERE username = ? AND role = 'moderator'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if ($user && $user["status"] === "active" && password_verify($password, $user["password"])) {
            $upd = $this->conn->prepare("UPDATE users SET last_login_at = NOW(), failed_login_attempts = 0, locked_until = NULL WHERE id = ?");
            $upd->bind_param("i", $user["id"]);
            $upd->execute();
            $upd->close();
            return $user;
        }
        return null;
    }

    public function getUserId($username)
    {
        $sql = "SELECT id FROM users WHERE username = ? AND role = 'moderator' LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ? (int) $row["id"] : null;
    }

    public function getReports()
    {
        $sql = "SELECT cr.report_code AS id, rep.name AS reporter, rpd.name AS reportedUser,
                       cr.category, cr.description, COALESCE(cr.evidence_url, '') AS evidence,
                       CASE cr.status
                           WHEN 'escalated' THEN 'Escalated'
                           WHEN 'reviewed' THEN 'Reviewed'
                           ELSE 'Pending'
                       END AS status
                FROM content_reports cr
                JOIN users rep ON cr.reporter_id = rep.id
                JOIN users rpd ON cr.reported_user_id = rpd.id
                ORDER BY cr.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $reports = [];
        while ($row = $result->fetch_assoc()) {
            $reports[] = $row;
        }
        $stmt->close();
        return $reports;
    }

    public function updateReportStatus($reportCode, $status, $decision, $notes, $evidenceUrl, $reviewerId)
    {
        $dbStatus = strtolower($status) === "escalated" ? "escalated" : "reviewed";
        $evidence = $evidenceUrl === "" ? null : $evidenceUrl;
        $sql = "UPDATE content_reports
                SET status = ?, decision = ?, moderator_notes = ?, evidence_url = ?, reviewed_by = ?, reviewed_at = NOW()
                WHERE report_code = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssis", $dbStatus, $decision, $notes, $evidence, $reviewerId, $reportCode);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getOrders()
    {
        $sql = "SELECT o.order_code AS id, c.name AS client, f.name AS freelancer,
                       d.category, d.description, COALESCE(d.evidence_url, '') AS evidence,
                       CASE d.status
                           WHEN 'evidence_requested' THEN 'Evidence Requested'
                           WHEN 'escalated' THEN 'Escalated'
                           WHEN 'resolved' THEN 'Resolved'
                           ELSE 'Pending'
                       END AS status
                FROM disputes d
                JOIN orders o ON d.order_id = o.id
                JOIN users c ON o.client_id = c.id
                JOIN users f ON o.freelancer_id = f.id
                ORDER BY o.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = $row;
        }
        $stmt->close();
        return $orders;
    }

    public function updateDisputeStatus($orderCode, $status, $decision, $notes, $evidenceUrl, $reviewerId)
    {
        $dbStatus = "resolved";
        if ($status === "Evidence Requested") {
            $dbStatus = "evidence_requested";
        } elseif ($status === "Escalated") {
            $dbStatus = "escalated";
        }
        $evidence = $evidenceUrl === "" ? null : $evidenceUrl;
        $sql = "UPDATE disputes d
                JOIN orders o ON d.order_id = o.id
                SET d.status = ?, d.decision = ?, d.resolution_notes = ?, d.evidence_url = ?, d.reviewed_by = ?, d.reviewed_at = NOW()
                WHERE o.order_code = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssis", $dbStatus, $decision, $notes, $evidence, $reviewerId, $orderCode);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function getPayments()
    {
        $sql = "SELECT pay.payment_code AS id, o.order_code AS orderId, c.name AS client, f.name AS freelancer,
                       ROUND(pay.amount, 2) AS amount,
                       CONCAT(UPPER(LEFT(pay.status, 1)), SUBSTRING(pay.status, 2)) AS status,
                       ROUND(pc.requested_refund, 2) AS refund,
                       CASE pc.status
                           WHEN 'escalated' THEN 'Escalated'
                           WHEN 'reviewed' THEN 'Reviewed'
                           ELSE 'Pending'
                       END AS complaintStatus
                FROM payment_complaints pc
                JOIN payments pay ON pc.payment_id = pay.id
                JOIN orders o ON pay.order_id = o.id
                JOIN users c ON pay.client_id = c.id
                JOIN users f ON o.freelancer_id = f.id
                ORDER BY pay.id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $payments = [];
        while ($row = $result->fetch_assoc()) {
            $payments[] = $row;
        }
        $stmt->close();
        return $payments;
    }

    public function updatePaymentStatus($paymentCode, $status, $decision, $notes, $refundAmount, $reviewerId)
    {
        $dbStatus = strtolower($status) === "escalated" ? "escalated" : "reviewed";
        $refundVal = (float) $refundAmount;
        $sql = "UPDATE payment_complaints pc
                JOIN payments pay ON pc.payment_id = pay.id
                SET pc.status = ?, pc.decision = ?, pc.investigation_notes = ?, pc.requested_refund = ?, pc.reviewed_by = ?, pc.reviewed_at = NOW()
                WHERE pay.payment_code = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssdis", $dbStatus, $decision, $notes, $refundVal, $reviewerId, $paymentCode);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }
}
?>
