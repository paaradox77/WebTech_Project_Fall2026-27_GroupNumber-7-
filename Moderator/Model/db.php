<?php 
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "moderator_db";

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

    public function createUser($name, $email, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (name, email, username, password) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $name, $email, $username, $hashpassword);
        $success = $stmt->execute();
        $stmt->close();
        return $success; 
    }

    public function loginUser($username, $password)
    {
        $sql = "SELECT id, name, username, password FROM users WHERE username = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        if($user && password_verify($password, $user["password"]))
            {
                return $user;
            }
        return null;

    }

    public function getReports()
    {
        $sql = "SELECT reportId AS id, reporter, reportedUser, category, description, evidence FROM reports ORDER BY reportId";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $reports = [];
        while($row = $result->fetch_assoc())
            {
                $reports[] = $row;
            }
        $stmt->close();
        return $reports;
    }

    public function getOrders()
    {
        $sql = "SELECT orderId AS id, client, freelancer, category, description, evidence FROM orders ORDER BY orderId";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $orders = [];
        while($row = $result->fetch_assoc())
            {
                $orders[] = $row;
            }
        $stmt->close();
        return $orders;
    }

    public function getPayments()
    {
        $sql = "SELECT transactionId AS id, orderId, client, freelancer, amount, status, refund FROM payments ORDER BY transactionId";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $payments = [];
        while($row = $result->fetch_assoc())
            {
                $payments[] = $row;
            }
        $stmt->close();
        return $payments;
    }

}
?>
