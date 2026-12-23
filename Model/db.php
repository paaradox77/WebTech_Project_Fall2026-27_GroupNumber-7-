<?php
class MainDatabase
{
    private static string $host = "localhost";
    private static string $user = "root";
    private static string $pass = "";
    private static string $dbname = "skillbridge_bd";

    public static function connect(): mysqli
    {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli(self::$host, self::$user, self::$pass, self::$dbname);
            $conn->set_charset("utf8mb4");
            return $conn;
        } catch (mysqli_sql_exception $e) {
            die("Database connection failed: " . $e->getMessage());
        }
    }

    public static function nextCode(mysqli $conn, string $prefix): string
    {
        $stmt = $conn->prepare("SELECT next_value FROM code_sequences WHERE prefix = ? FOR UPDATE");
        $stmt->bind_param("s", $prefix);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        $num = $row ? (int) $row["next_value"] : 1001;

        $check = $conn->prepare("SELECT 1 FROM users WHERE username = ? LIMIT 1");
        while (true) {
            $candidate = $prefix . "-" . $num;
            $check->bind_param("s", $candidate);
            $check->execute();
            $exists = $check->get_result()->num_rows > 0;
            if (!$exists) {
                break;
            }
            $num++;
        }
        $check->close();

        $next = $num + 1;
        if ($row) {
            $upd = $conn->prepare("UPDATE code_sequences SET next_value = ? WHERE prefix = ?");
            $upd->bind_param("is", $next, $prefix);
            $upd->execute();
            $upd->close();
        } else {
            $ins = $conn->prepare("INSERT INTO code_sequences (prefix, next_value) VALUES (?, ?)");
            $ins->bind_param("si", $prefix, $next);
            $ins->execute();
            $ins->close();
        }

        return $prefix . "-" . $num;
    }
}
