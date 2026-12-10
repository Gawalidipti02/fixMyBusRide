<?php
require_once "./app/config/database.php";

class Complaint
{
    public static function save($data)
    {
        $db = Database::connect();

        $sql = "INSERT INTO complaints
        (
            complaint_type,
            name,
            email,
            mobile,
            pnr,
            bus_no,
            stop_name,
            description,
            media,
            ai_tags,
            priority
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $db->prepare($sql);

        if (!$stmt) {
            die("Prepare failed: " . $db->error);
        }

        $stmt->bind_param(
            "sssssssssss",
            $data['complaint_type'],
            $data['name'],
            $data['email'],
            $data['mobile'],
            $data['pnr'],
            $data['bus_no'],
            $data['stop_name'],
            $data['description'],
            $data['media'],
            $data['ai_tags'],
            $data['priority']
        );

        if (!$stmt->execute()) {
            die("Execute failed: " . $stmt->error);
        }

        return true;
    }

    public static function getStatus($id, $mobile)
    {
        $db = Database::connect();

        if (!empty($id)) {
            $stmt = $db->prepare("SELECT * FROM complaints WHERE id = ?");
            $stmt->bind_param("i", $id);
        } else {
            $stmt = $db->prepare("SELECT * FROM complaints WHERE mobile = ?");
            $stmt->bind_param("s", $mobile);
        }

        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public static function getAll()
    {
        $db = Database::connect();
        $result = $db->query("SELECT * FROM complaints ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public static function updateStatus($id, $status)
    {
        $db = Database::connect();
        $stmt = $db->prepare("UPDATE complaints SET status=? WHERE id=?");
        $stmt->bind_param("si", $status, $id);
        return $stmt->execute();
    }

    public static function getComplaintStatusByEmail($email)
    {
        $db = Database::connect();

        // Prepare statement
        $stmt = $db->prepare("SELECT status FROM complaints WHERE email = ? ORDER BY id DESC LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        // Bind the result to a variable
        $stmt->bind_result($status);

        // Fetch the result
        if ($stmt->fetch())
        {
            $stmt->close();
            return $status;
        }

        $stmt->close();
        return false;
    }

    public static function saveSuggestion($suggestion)
    {
        $db = new Database();
        $conn = $db->connect();

        $sql = "INSERT INTO suggestions (suggestion) VALUES (?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $suggestion);

        return $stmt->execute();
    }

    public static function getAllComplaints($type = 'bus')
    {
        $db = Database::connect();

        if ($type === 'bus') {
            $sql = "SELECT id, name, email, mobile, pnr, bus_no, description, status, created_at
            FROM complaints WHERE complaint_type = ? ORDER BY created_at DESC";
        } else {
            $sql = "SELECT id ,name, email, mobile, stop_name, description, status,created_at 
                    FROM complaints WHERE complaint_type = ? ORDER BY created_at DESC";
        }

        $stmt = $db->prepare($sql);
        if (!$stmt) die("Prepare failed: " . $db->error);

        $stmt->bind_param("s", $type);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result) {
            return $result->fetch_all(MYSQLI_ASSOC);
        } else {
            return [];
        }
    }
    public static function getSuggestionsPaginated($limit, $offset)
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT id, suggestion
            FROM suggestions
            ORDER BY id DESC
            LIMIT ? OFFSET ?
        ");

        $stmt->bind_param("ii", $limit, $offset);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public static function getSuggestionCount()
    {
        $db = Database::connect();
        $result = $db->query("SELECT COUNT(*) as total FROM suggestions");
        return $result->fetch_assoc()['total'];
    }

    public static function searchSuggestionById($id)
    {
        $db = Database::connect();

        $stmt = $db->prepare("
            SELECT id, suggestion
            FROM suggestions
            WHERE id = ?
        ");

        $stmt->bind_param("i", $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

public static function updateComplaintStatus($id, $status)
{
    $db = Database::connect();

    $stmt = $db->prepare("UPDATE complaints SET status = ? WHERE id = ?");

    if (!$stmt) {
        return false;
    }

    $stmt->bind_param("si", $status, $id);

    if ($stmt->execute()) {
        return $stmt->affected_rows > 0;
    }

    return false;
}
 
public function sendComplaintMail()
{
    $data = json_decode(file_get_contents("php://input"), true);

    $to = $data['to'];
    $subject = $data['subject'];
    $message = nl2br($data['message']);

    require_once "./app/lib/PHPMailer/src/PHPMailer.php";
    require_once "./app/lib/PHPMailer/src/SMTP.php";
    require_once "./app/lib/PHPMailer/src/Exception.php";

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'YOUR_GMAIL@gmail.com';
        $mail->Password   = 'YOUR_GMAIL_APP_PASSWORD';
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom('YOUR_GMAIL@gmail.com', 'RailMate Support');
        $mail->addAddress($to);

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $message;

        $mail->send();

        echo json_encode(["success" => true]);

    } catch (Exception $e) {
        echo json_encode([
            "success" => false,
            "error" => $mail->ErrorInfo
        ]);
    }
}
}