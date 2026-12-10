<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Load controller
require_once "./app/controllers/AdminController.php";
require_once "./app/controllers/ComplaintController.php";

// Router
$page = $_GET['page'] ?? 'train';

$controller = new ComplaintController();

switch ($page) {

    case 'submit':
        $controller->submit();
        break;
    case 'status':
        $controller->status();
        break;

    case 'landing':
        $controller->landing();
        break;

    case 'suggestionForm':
        $controller->suggestion();
        break;

    case 'saveSuggestion':
        $controller->saveSuggestion();
        break;
       
    case "getSuggestions":
        $admin = new AdminController();
        $admin->getSuggestions();
        break;

    case "searchSuggestion":
        $admin = new AdminController();
        $admin->searchSuggestion();
        break;

    case 'adminSuggestionList':
        $admin = new AdminController();
        $admin->suggestionList();
        break;

    case 'update_status':
        $admin = new AdminController();
        $admin->updateStatus();
        break;
    
    case 'login':
        $admin = new AdminController();
        $admin->login();
        break;
    
    case 'loginView':
        $admin = new AdminController();
        $admin->loginView();
        break;
    
    case 'adminDashboard':
        $admin = new AdminController();
        $admin->adminDashboard();
        break;

    case 'getComplaintStatusByEmail':
        $controller->getComplaintStatusByEmail();
        break;

    case 'getAllComplaints':
        $controller->getAllComplaints();
        break;

    case 'updateComplaintStatus':
        $controller->updateComplaintStatus();
        break;

    case 'logout':
        $admin = new AdminController();
        $admin->logout();
        break;

    case "sendComplaintMail":
        $controller = new AdminController();
        $controller->sendComplaintMail();
    break;

    default:
        $controller->landing();
        break;
}