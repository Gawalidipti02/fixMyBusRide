<?php
require_once "./app/models/Complaint.php";
require_once "./app/models/users.php";


class AdminController {
    public function run($accion)
    {
        switch ($accion) {
            case 'login':
                $this->login();
                break;
            case 'logout':
                $this->logout();
                break;
        }
    }

    public function dashboard() {
        $complaints = Complaint::getAll();
        require_once "./app/views/admin/dashboard.php";
    }

    public function updateStatus() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Complaint::updateStatus($_POST['id'], $_POST['status']);
            header("Location: ?page=admin_dashboard");
            exit;
        }
    }

    public function login()
    {
        session_start();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $username = $_POST['username'] ?? '';
            $password = $_POST['pass'] ?? '';

            $user = Users::getByUsername($username);

            if ($user && $user['password'] === $password)
            {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $username;

                // clear previous error if any
                unset($_SESSION['error']);

                header("Location: ?page=adminDashboard");
                exit;
            }

            // set error in session and redirect back
            $_SESSION['error'] = "Invalid username or password";
            header("Location: ?page=login");
            exit;
        }
        require_once "./app/views/admin/adminLoginView.php";
    }


    public function loginView()
    {
        require_once "./app/views/admin/adminLoginView.php";
    }

    public function adminDashboard()
    {
        require_once "./app/views/admin/adminDashboard.php";
    }

    public function suggestionList()
    {
        require_once './app/views/admin/suggestionList.php';
    }
    
    public function getSuggestions()
    {
        require_once "./app/models/Complaint.php";

        $page = $_GET['pageNo'] ?? 1;
        $limit = 5;
        $offset = ($page - 1) * $limit;

        $data = Complaint::getSuggestionsPaginated($limit, $offset);
        $total = Complaint::getSuggestionCount();

        header("Content-Type: application/json");

        echo json_encode([
            "data" => $data,
            "total" => $total
        ]);
        exit;
    }

    public function searchSuggestion()
    {
        $id = $_GET['id'] ?? null;

        if (!$id) {
            header('Content-Type: application/json');
            echo json_encode([]);
            return;
        }

        $data = Complaint::searchSuggestionById($id);

        header('Content-Type: application/json');
        echo json_encode($data);
    }

    public function logout()
    {
        session_start();
        session_unset();
        session_destroy();
        header("Location: ?page=loginView");
        exit;
    }

}