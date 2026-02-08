<?php
require_once 'api_functions.php';

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Get request method and path
 $method = $_SERVER['REQUEST_METHOD'];
 $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
 $path_parts = explode('/', trim($path, '/'));

// Route the request
try {
    switch ($method) {
        case 'POST':
            handlePostRequest();
            break;
        case 'GET':
            handleGetRequest();
            break;
        case 'PUT':
            handlePutRequest();
            break;
        case 'DELETE':
            handleDeleteRequest();
            break;
        default:
            sendResponse(['success' => false, 'message' => 'Method not allowed'], 405);
    }
} catch (Exception $e) {
    sendResponse(['success' => false, 'message' => 'Server error: ' . $e->getMessage()], 500);
}

function handlePostRequest() {
    global $path_parts;
    
    $endpoint = $path_parts[0] ?? '';
    
    switch ($endpoint) {
        case 'register-employer':
            $data = json_decode(file_get_contents('php://input'), true);
            registerEmployer($data);
            break;
            
        case 'login-employer':
            $data = json_decode(file_get_contents('php://input'), true);
            loginEmployer($data);
            break;
            
        case 'register-candidate':
            $data = json_decode(file_get_contents('php://input'), true);
            registerCandidate($data);
            break;
            
        case 'login-candidate':
            $data = json_decode(file_get_contents('php://input'), true);
            loginCandidate($data);
            break;
            
        case 'post-job':
            // This would require authentication in a real app
            $employer_id = $_POST['employer_id'] ?? 0;
            postJob($_POST, $employer_id);
            break;
            
        case 'apply-job':
            // This would require authentication in a real app
            $candidate_id = $_POST['candidate_id'] ?? 0;
            applyForJob($_POST, $candidate_id);
            break;
            
        case 'save-job':
            $data = json_decode(file_get_contents('php://input'), true);
            $candidate_id = $data['candidate_id'] ?? 0;
            $job_id = $data['job_id'] ?? 0;
            saveJob($candidate_id, $job_id);
            break;
            
        case 'login-admin':
            $data = json_decode(file_get_contents('php://input'), true);
            loginAdmin($data);
            break;
            
        case 'jobs':
            $data = json_decode(file_get_contents('php://input'), true);
            saveJob($data);
            break;
            
        case 'employers':
            $data = json_decode(file_get_contents('php://input'), true);
            saveEmployer($data);
            break;
            
        case 'candidates':
            $data = json_decode(file_get_contents('php://input'), true);
            saveCandidate($data);
            break;
            
        default:
            sendResponse(['success' => false, 'message' => 'Endpoint not found'], 404);
    }
}

function handleGetRequest() {
    global $path_parts;
    
    $endpoint = $path_parts[0] ?? '';
    
    switch ($endpoint) {
        case 'jobs':
            $filters = $_GET;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            getJobListings($filters, $limit, $offset);
            break;
            
        case 'job':
            $job_id = $path_parts[1] ?? 0;
            getJobById($job_id);
            break;
            
        case 'employers':
            getEmployers();
            break;
            
        case 'employer':
            $employer_id = $path_parts[1] ?? 0;
            getEmployerById($employer_id);
            break;
            
        case 'candidate':
            $candidate_id = $path_parts[1] ?? 0;
            getCandidateById($candidate_id);
            break;
            
        case 'employer-applications':
            $employer_id = $_GET['employer_id'] ?? 0;
            $status = $_GET['status'] ?? null;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            getEmployerApplications($employer_id, $status, $limit, $offset);
            break;
            
        case 'candidate-applications':
            $candidate_id = $_GET['candidate_id'] ?? 0;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            getCandidateApplications($candidate_id, $limit, $offset);
            break;
            
        case 'saved-jobs':
            $candidate_id = $_GET['candidate_id'] ?? 0;
            $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 20;
            $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
            getSavedJobs($candidate_id, $limit, $offset);
            break;
            
        case 'dashboard-stats':
            getDashboardStats();
            break;
            
        case 'reports':
            $type = $_GET['type'] ?? 'summary';
            $start_date = $_GET['start_date'] ?? null;
            $end_date = $_GET['end_date'] ?? null;
            getReportsData($type, $start_date, $end_date);
            break;
            
        default:
            sendResponse(['success' => false, 'message' => 'Endpoint not found'], 404);
    }
}

function handlePutRequest() {
    global $path_parts;
    
    $endpoint = $path_parts[0] ?? '';
    
    switch ($endpoint) {
        case 'application-status':
            $data = json_decode(file_get_contents('php://input'), true);
            $application_id = $path_parts[1] ?? 0;
            $new_status = $data['status'] ?? '';
            $notes = $data['notes'] ?? null;
            $changed_by = $data['changed_by'] ?? 'employer';
            $changed_by_id = $data['changed_by_id'] ?? null;
            updateApplicationStatus($application_id, $new_status, $notes, $changed_by, $changed_by_id);
            break;
            
        case 'jobs':
            $job_id = $path_parts[1] ?? 0;
            $data = json_decode(file_get_contents('php://input'), true);
            saveJob($data, $job_id);
            break;
            
        case 'employers':
            $employer_id = $path_parts[1] ?? 0;
            $data = json_decode(file_get_contents('php://input'), true);
            saveEmployer($data, $employer_id);
            break;
            
        case 'candidates':
            $candidate_id = $path_parts[1] ?? 0;
            $data = json_decode(file_get_contents('php://input'), true);
            saveCandidate($data, $candidate_id);
            break;
            
        default:
            sendResponse(['success' => false, 'message' => 'Endpoint not found'], 404);
    }
}

function handleDeleteRequest() {
    global $path_parts;
    
    $endpoint = $path_parts[0] ?? '';
    
    switch ($endpoint) {
        case 'saved-job':
            $candidate_id = $path_parts[1] ?? 0;
            $job_id = $path_parts[2] ?? 0;
            // This would need to be implemented
            sendResponse(['success' => false, 'message' => 'Not implemented yet'], 501);
            break;
            
        case 'jobs':
            $job_id = $path_parts[1] ?? 0;
            deleteJob($job_id);
            break;
            
        case 'employers':
            $employer_id = $path_parts[1] ?? 0;
            deleteEmployer($employer_id);
            break;
            
        case 'candidates':
            $candidate_id = $path_parts[1] ?? 0;
            deleteCandidate($candidate_id);
            break;
            
        default:
            sendResponse(['success' => false, 'message' => 'Endpoint not found'], 404);
    }
}
?>