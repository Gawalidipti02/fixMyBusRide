<?php

class ComplaintController
{
    public function submit()
    {

    file_put_contents(
    __DIR__ . "/../../ai/step1.txt",
    print_r($_FILES, true)
    );

        require_once "./app/models/Complaint.php";

        // 1️⃣ Complaint type
        $complaint_type = (!empty($_POST['pnr'])) ? 'bus' : 'stop';

        // 2️⃣ Handle file upload
        $mediaName = null;

        if (isset($_FILES['media']) && $_FILES['media']['error'] === 0) {
            $ext = pathinfo($_FILES['media']['name'], PATHINFO_EXTENSION);
            $mediaName = time() . "_" . rand(1000, 9999) . "." . $ext;

            move_uploaded_file(
                $_FILES['media']['tmp_name'],
                __DIR__ . "/../../uploads/" . $mediaName
            );
        }

        // 3️⃣ Default AI values
        $aiTags = null;
        $priority = "Low";

        // 4️⃣ AI processing
        if ($mediaName) {

            $uploadsPath = __DIR__ . "/../../uploads/" . $mediaName;
            $tempDir     = __DIR__ . "/../../ai/temp";
            $tempPath    = $tempDir . "/ai_" . $mediaName;

            if (!is_dir($tempDir)) {
                mkdir($tempDir, 0777, true);
            }

            if (file_exists($uploadsPath) && copy($uploadsPath, $tempPath)) {

                // 🔥 FULL python.exe path (Windows safe)
                $python = __DIR__ . "/../../ai/venv/Scripts/python.exe";
                $python = $python = __DIR__ . "/../../ai/venv/Scripts/python.exe";

                $script = __DIR__ . "/../../ai/analyze_image.py";

                $cmd = escapeshellarg($python) . " " .
       escapeshellarg($script) . " " .
       escapeshellarg($tempPath) . " 2>&1";

                // ✅ EXECUTE PYTHON
                $output = shell_exec(
                    escapeshellarg(__DIR__ . "/../../ai/venv/Scripts/python.exe") . " -c \"print('PYTHON_OK')\" 2>&1"
                );

                file_put_contents(
                    __DIR__ . "/../../ai/debug.txt",
                    "TEST OUTPUT:\n" . var_export($output, true)
                );


                // 🐞 DEBUG FILE (VERY IMPORTANT)
                file_put_contents(
                    __DIR__ . "/../../ai/debug.txt",
                    "CMD:\n$cmd\n\nOUTPUT:\n" . var_export($output, true)
                );

                // Remove temp file
                unlink($tempPath);

                // Decode AI JSON
                  $ai = null;

                  if ($output) {
                      if (preg_match('/###JSON_START###(.*?)###JSON_END###/s', $output, $m)) {
                          $ai = json_decode(trim($m[1]), true);
                      }
                  }

                  if (is_array($ai)) {
                      $aiTags = !empty($ai['objects']) ? implode(",", $ai['objects']) : null;
                      $priority = $ai['priority'] ?? "Low";
                  }

            }
        }

         // 5️⃣ Save complaint
    $data = [
        'complaint_type' => $complaint_type,
        'name'           => $_POST['name'] ?? '',
        'email'          => $_POST['email'] ?? '',
        'mobile'         => $_POST['mobile'] ?? '',
        'pnr'            => $_POST['pnr'] ?? '',
        'bus_no'         => $_POST['bus_no'] ?? '',
        'stop_name'      => $_POST['stop_name'] ?? '',
        'description'    => $_POST['description'] ?? '',
        'media'          => $mediaName,
        'ai_tags'        => $aiTags,
        'priority'       => $priority
    ];

        file_put_contents(
            __DIR__ . "/../../ai/final_check.txt",
            print_r($data, true)
        );

header('Content-Type: application/json');

Complaint::save($data);

echo json_encode([
    "success" => true,
    "message" => "Complaint Registered Successfully"
]);

    }

    public function status()
    {
        require_once "../app/models/Complaint.php";

        $result = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id     = $_POST['complaint_id'] ?? '';
            $mobile = $_POST['mobile'] ?? '';

            $result = Complaint::getStatus($id, $mobile);
        }

        require_once "../app/views/status";
    }

    public function landing()
    {
        require './app/views/customer/landing_page.php';
    }

    public function getComplaintStatusByEmail()
    {
        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['status' => false, 'message' => 'Invalid Request Method']);
                exit();
            }

            $json = file_get_contents('php://input');
            $data = json_decode($json, true);

            if (empty($data['email'])) {
                echo json_encode(['status' => false, 'message' => 'Email is required']);
                exit();
            }

            require_once "./app/models/Complaint.php";

            $status = Complaint::getComplaintStatusByEmail($data['email']);

            if ($status) {
                echo json_encode(['status' => true, 'complaint_status' => $status]);
            } else {
                echo json_encode(['status' => false, 'message' => 'No complaint found for this email']);
            }

            exit();
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => $e->getMessage()]);
            exit();
        }
    }
    
    public function suggestionForm()
    {
        require_once __DIR__ . '/../views/customer/suggestionForm.php';
    }

    
 public function suggestion()
{
    require_once __DIR__ . "/../views/customer/suggestionForm.php";
}

public function saveSuggestion()
{
    header("Content-Type: application/json");

    $input = json_decode(file_get_contents("php://input"), true) ?? [];
    $suggestion = trim($input['suggestion'] ?? '');

    if ($suggestion === "") {
        echo json_encode([
            "status" => false,
            "message" => "Suggestion is required"
        ]);
        return;
    }

    require_once __DIR__ . "/../models/Complaint.php";
    $result = Complaint::saveSuggestion($suggestion);

    echo json_encode([
        "status" => $result,
        "message" => $result ? "Suggestion saved successfully" : "Database insert failed"
    ]);
}

    public function getAllComplaints()
    {
        header('Content-Type: application/json');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                echo json_encode([
                    'status' => false,
                    'message' => 'Invalid Request Method',
                    'complaints' => []
                ]);
                exit;
            }

            $type = isset($_GET['type']) ? $_GET['type'] : 'bus';

            // Fetch complaints from model
            $complaints = Complaint::getAllComplaints($type);

            if (!empty($complaints)) {
                echo json_encode([
                    'status' => true,
                    'message' => ucfirst($type) . ' complaints fetched successfully',
                    'complaints' => $complaints
                ]);
            } else {
                echo json_encode([
                    'status' => false,
                    'message' => 'No complaints found',
                    'complaints' => []
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => false,
                'message' => 'Error fetching complaints: ' . $e->getMessage(),
                'complaints' => []
            ]);
        }
    }

    public function updateComplaintStatus()
    {
        header("Content-Type: application/json");

        // Allow only POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode([
                "success" => false,
                "message" => "Invalid request method"
            ]);
            exit;
        }

        // Read JSON input
        $input = json_decode(file_get_contents("php://input"), true);

        $id = isset($input['id']) ? (int)$input['id'] : null;
        $status = isset($input['status']) ? trim($input['status']) : null;

        if (!$id || !$status) {
            echo json_encode([
                "success" => false,
                "message" => "Missing parameters"
            ]);
            exit;
        }

        // Call MODEL
        $updated = Complaint::updateComplaintStatus($id, $status);

        if ($updated) {
            echo json_encode([
                "success" => true,
                "message" => "Complaint updated successfully"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Failed to update complaint"
            ]);
        }

        exit;
    }
}