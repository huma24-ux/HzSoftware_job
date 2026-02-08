<?php
require_once 'db_connection.php';

// Helper function to send JSON response
function sendResponse($data, $status = 200) {
    header('Content-Type: application/json');
    http_response_code($status);
    echo json_encode($data);
    exit;
}

// Helper function to validate input
function validateInput($data, $required) {
    $errors = [];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            $errors[] = "$field is required";
        }
    }
    return $errors;
}

// Function to handle file upload
function uploadFile($file, $target_dir, $allowed_types = []) {
    if (empty($file['name'])) {
        return null;
    }
    
    // Create directory if it doesn't exist
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    
    $filename = basename($file['name']);
    $target_file = $target_dir . time() . '_' . $filename;
    $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
    
    // Check if file type is allowed
    if (!empty($allowed_types) && !in_array($file_type, $allowed_types)) {
        return null;
    }
    
    // Upload file
    if (move_uploaded_file($file['tmp_name'], $target_file)) {
        return $target_file;
    }
    
    return null;
}

// Employer Registration
function registerEmployer($data) {
    global $conn;
    
    $errors = validateInput($data, ['company_name', 'email', 'password']);
    if (!empty($errors)) {
        sendResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    // Check if email already exists
    $check_email = $conn->prepare("SELECT id FROM employers WHERE email = ?");
    $check_email->bind_param("s", $data['email']);
    $check_email->execute();
    $result = $check_email->get_result();
    
    if ($result->num_rows > 0) {
        sendResponse(['success' => false, 'message' => 'Email already exists'], 409);
    }
    
    // Hash password
    $hashed_password = md5($data['password']);
    
    // Insert employer
    $stmt = $conn->prepare("INSERT INTO employers (company_name, email, password, contact_person, phone, address, industry, company_size, website, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", 
        $data['company_name'], 
        $data['email'], 
        $hashed_password,
        $data['contact_person'],
        $data['phone'],
        $data['address'],
        $data['industry'],
        $data['company_size'],
        $data['website'],
        $data['description']
    );
    
    if ($stmt->execute()) {
        $employer_id = $conn->insert_id;
        sendResponse(['success' => true, 'message' => 'Employer registered successfully', 'employer_id' => $employer_id]);
    } else {
        sendResponse(['success' => false, 'message' => 'Registration failed'], 500);
    }
}

// Employer Login
function loginEmployer($data) {
    global $conn;
    
    $errors = validateInput($data, ['email', 'password']);
    if (!empty($errors)) {
        sendResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    $hashed_password = md5($data['password']);
    
    $stmt = $conn->prepare("SELECT id, company_name, email FROM employers WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $data['email'], $hashed_password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $employer = $result->fetch_assoc();
        sendResponse(['success' => true, 'message' => 'Login successful', 'employer' => $employer]);
    } else {
        sendResponse(['success' => false, 'message' => 'Invalid email or password'], 401);
    }
}

// Candidate Registration
function registerCandidate($data) {
    global $conn;
    
    $errors = validateInput($data, ['first_name', 'last_name', 'email', 'password']);
    if (!empty($errors)) {
        sendResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    // Check if email already exists
    $check_email = $conn->prepare("SELECT id FROM candidates WHERE email = ?");
    $check_email->bind_param("s", $data['email']);
    $check_email->execute();
    $result = $check_email->get_result();
    
    if ($result->num_rows > 0) {
        sendResponse(['success' => false, 'message' => 'Email already exists'], 409);
    }
    
    // Hash password
    $hashed_password = md5($data['password']);
    
    // Insert candidate
    $stmt = $conn->prepare("INSERT INTO candidates (first_name, last_name, email, password, phone, address, skills, experience_years, education, bio) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssssssss", 
        $data['first_name'], 
        $data['last_name'], 
        $data['email'], 
        $hashed_password,
        $data['phone'],
        $data['address'],
        $data['skills'],
        $data['experience_years'],
        $data['education'],
        $data['bio']
    );
    
    if ($stmt->execute()) {
        $candidate_id = $conn->insert_id;
        sendResponse(['success' => true, 'message' => 'Candidate registered successfully', 'candidate_id' => $candidate_id]);
    } else {
        sendResponse(['success' => false, 'message' => 'Registration failed'], 500);
    }
}

// Candidate Login
function loginCandidate($data) {
    global $conn;
    
    $errors = validateInput($data, ['email', 'password']);
    if (!empty($errors)) {
        sendResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    $hashed_password = md5($data['password']);
    
    $stmt = $conn->prepare("SELECT id, first_name, last_name, email FROM candidates WHERE email = ? AND password = ?");
    $stmt->bind_param("ss", $data['email'], $hashed_password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $candidate = $result->fetch_assoc();
        sendResponse(['success' => true, 'message' => 'Login successful', 'candidate' => $candidate]);
    } else {
        sendResponse(['success' => false, 'message' => 'Invalid email or password'], 401);
    }
}

// Post a Job
function postJob($data, $employer_id) {
    global $conn;
    
    $errors = validateInput($data, ['title', 'description', 'job_type']);
    if (!empty($errors)) {
        sendResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    $stmt = $conn->prepare("INSERT INTO job_listings (employer_id, title, description, requirements, responsibilities, benefits, salary_min, salary_max, salary_type, job_type, location, remote_option, experience_level, education_level, industry, department, application_deadline) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssssddsssssssss", 
        $employer_id,
        $data['title'],
        $data['description'],
        $data['requirements'],
        $data['responsibilities'],
        $data['benefits'],
        $data['salary_min'],
        $data['salary_max'],
        $data['salary_type'],
        $data['job_type'],
        $data['location'],
        $data['remote_option'],
        $data['experience_level'],
        $data['education_level'],
        $data['industry'],
        $data['department'],
        $data['application_deadline']
    );
    
    if ($stmt->execute()) {
        $job_id = $conn->insert_id;
        sendResponse(['success' => true, 'message' => 'Job posted successfully', 'job_id' => $job_id]);
    } else {
        sendResponse(['success' => false, 'message' => 'Failed to post job'], 500);
    }
}

// Get Job Listings
function getJobListings($filters = [], $limit = 20, $offset = 0) {
    global $conn;
    
    $query = "SELECT j.*, e.company_name, e.logo FROM job_listings j JOIN employers e ON j.employer_id = e.id WHERE j.is_active = 1";
    $params = [];
    $types = "";
    
    // Add filters
    if (!empty($filters['keyword'])) {
        $query .= " AND (j.title LIKE ? OR j.description LIKE ?)";
        $keyword = "%" . $filters['keyword'] . "%";
        $params[] = $keyword;
        $params[] = $keyword;
        $types .= "ss";
    }
    
    if (!empty($filters['location'])) {
        $query .= " AND j.location LIKE ?";
        $location = "%" . $filters['location'] . "%";
        $params[] = $location;
        $types .= "s";
    }
    
    if (!empty($filters['job_type'])) {
        $query .= " AND j.job_type = ?";
        $params[] = $filters['job_type'];
        $types .= "s";
    }
    
    if (!empty($filters['experience_level'])) {
        $query .= " AND j.experience_level = ?";
        $params[] = $filters['experience_level'];
        $types .= "s";
    }
    
    if (!empty($filters['industry'])) {
        $query .= " AND j.industry = ?";
        $params[] = $filters['industry'];
        $types .= "s";
    }
    
    $query .= " ORDER BY j.created_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    
    $stmt = $conn->prepare($query);
    if (!empty($params)) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    
    $jobs = [];
    while ($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
    
    sendResponse(['success' => true, 'jobs' => $jobs]);
}

// Get Job Details
function getJobDetails($job_id) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT j.*, e.company_name, e.logo, e.description as company_description FROM job_listings j JOIN employers e ON j.employer_id = e.id WHERE j.id = ? AND j.is_active = 1");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $job = $result->fetch_assoc();
        sendResponse(['success' => true, 'job' => $job]);
    } else {
        sendResponse(['success' => false, 'message' => 'Job not found'], 404);
    }
}

// Apply for a Job
function applyForJob($data, $candidate_id) {
    global $conn;
    
    $errors = validateInput($data, ['job_id']);
    if (!empty($errors)) {
        sendResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    // Check if job exists and is active
    $job_check = $conn->prepare("SELECT employer_id, is_active FROM job_listings WHERE id = ?");
    $job_check->bind_param("i", $data['job_id']);
    $job_check->execute();
    $job_result = $job_check->get_result();
    
    if ($job_result->num_rows === 0) {
        sendResponse(['success' => false, 'message' => 'Job not found'], 404);
    }
    
    $job = $job_result->fetch_assoc();
    if (!$job['is_active']) {
        sendResponse(['success' => false, 'message' => 'Job is no longer active'], 400);
    }
    
    // Check if already applied
    $check_application = $conn->prepare("SELECT id FROM applications WHERE job_id = ? AND candidate_id = ?");
    $check_application->bind_param("ii", $data['job_id'], $candidate_id);
    $check_application->execute();
    $app_result = $check_application->get_result();
    
    if ($app_result->num_rows > 0) {
        sendResponse(['success' => false, 'message' => 'You have already applied for this job'], 409);
    }
    
    // Handle resume upload
    $resume_path = null;
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $resume_path = uploadFile($_FILES['resume'], 'uploads/resumes/', ['pdf', 'doc', 'docx']);
        if (!$resume_path) {
            sendResponse(['success' => false, 'message' => 'Failed to upload resume'], 400);
        }
    }
    
    // Insert application
    $stmt = $conn->prepare("INSERT INTO applications (job_id, candidate_id, employer_id, cover_letter, resume_path) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iiiss", 
        $data['job_id'], 
        $candidate_id, 
        $job['employer_id'],
        $data['cover_letter'],
        $resume_path
    );
    
    if ($stmt->execute()) {
        $application_id = $conn->insert_id;
        sendResponse(['success' => true, 'message' => 'Application submitted successfully', 'application_id' => $application_id]);
    } else {
        sendResponse(['success' => false, 'message' => 'Failed to submit application'], 500);
    }
}

// Get Applications for Employer
function getEmployerApplications($employer_id, $status = null, $limit = 20, $offset = 0) {
    global $conn;
    
    $query = "SELECT a.*, j.title as job_title, c.first_name, c.last_name, c.email FROM applications a JOIN job_listings j ON a.job_id = j.id JOIN candidates c ON a.candidate_id = c.id WHERE a.employer_id = ?";
    $params = [$employer_id];
    $types = "i";
    
    if ($status) {
        $query .= " AND a.status = ?";
        $params[] = $status;
        $types .= "s";
    }
    
    $query .= " ORDER BY a.applied_at DESC LIMIT ? OFFSET ?";
    $params[] = $limit;
    $params[] = $offset;
    $types .= "ii";
    
    $stmt = $conn->prepare($query);
    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $applications = [];
    while ($row = $result->fetch_assoc()) {
        $applications[] = $row;
    }
    
    sendResponse(['success' => true, 'applications' => $applications]);
}

// Update Application Status
function updateApplicationStatus($application_id, $new_status, $notes = null, $changed_by = 'employer', $changed_by_id = null) {
    global $conn;
    
    // Get current status
    $get_status = $conn->prepare("SELECT status FROM applications WHERE id = ?");
    $get_status->bind_param("i", $application_id);
    $get_status->execute();
    $result = $get_status->get_result();
    
    if ($result->num_rows === 0) {
        sendResponse(['success' => false, 'message' => 'Application not found'], 404);
    }
    
    $current_status = $result->fetch_assoc()['status'];
    
    // Update status
    $stmt = $conn->prepare("UPDATE applications SET status = ?, notes = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?");
    $stmt->bind_param("ssi", $new_status, $notes, $application_id);
    
    if ($stmt->execute()) {
        // Add to history
        $history_stmt = $conn->prepare("INSERT INTO application_history (application_id, old_status, new_status, changed_by, changed_by_id, notes) VALUES (?, ?, ?, ?, ?, ?)");
        $history_stmt->bind_param("isssis", $application_id, $current_status, $new_status, $changed_by, $changed_by_id, $notes);
        $history_stmt->execute();
        
        sendResponse(['success' => true, 'message' => 'Application status updated successfully']);
    } else {
        sendResponse(['success' => false, 'message' => 'Failed to update application status'], 500);
    }
}

// Get Applications for Candidate
function getCandidateApplications($candidate_id, $limit = 20, $offset = 0) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT a.*, j.title as job_title, e.company_name FROM applications a JOIN job_listings j ON a.job_id = j.id JOIN employers e ON j.employer_id = e.id WHERE a.candidate_id = ? ORDER BY a.applied_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $candidate_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $applications = [];
    while ($row = $result->fetch_assoc()) {
        $applications[] = $row;
    }
    
    sendResponse(['success' => true, 'applications' => $applications]);
}

// Save Job for Candidate
function saveJob($candidate_id, $job_id) {
    global $conn;
    
    // Check if job exists and is active
    $job_check = $conn->prepare("SELECT id FROM job_listings WHERE id = ? AND is_active = 1");
    $job_check->bind_param("i", $job_id);
    $job_check->execute();
    $job_result = $job_check->get_result();
    
    if ($job_result->num_rows === 0) {
        sendResponse(['success' => false, 'message' => 'Job not found or inactive'], 404);
    }
    
    // Check if already saved
    $check_saved = $conn->prepare("SELECT id FROM saved_jobs WHERE candidate_id = ? AND job_id = ?");
    $check_saved->bind_param("ii", $candidate_id, $job_id);
    $check_saved->execute();
    $saved_result = $check_saved->get_result();
    
    if ($saved_result->num_rows > 0) {
        sendResponse(['success' => false, 'message' => 'Job already saved'], 409);
    }
    
    // Save job
    $stmt = $conn->prepare("INSERT INTO saved_jobs (candidate_id, job_id) VALUES (?, ?)");
    $stmt->bind_param("ii", $candidate_id, $job_id);
    
    if ($stmt->execute()) {
        sendResponse(['success' => true, 'message' => 'Job saved successfully']);
    } else {
        sendResponse(['success' => false, 'message' => 'Failed to save job'], 500);
    }
}

// Get Saved Jobs for Candidate
function getSavedJobs($candidate_id, $limit = 20, $offset = 0) {
    global $conn;
    
    $stmt = $conn->prepare("SELECT j.*, e.company_name, e.logo, s.saved_at FROM saved_jobs s JOIN job_listings j ON s.job_id = j.id JOIN employers e ON j.employer_id = e.id WHERE s.candidate_id = ? AND j.is_active = 1 ORDER BY s.saved_at DESC LIMIT ? OFFSET ?");
    $stmt->bind_param("iii", $candidate_id, $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $jobs = [];
    while ($row = $result->fetch_assoc()) {
        $jobs[] = $row;
    }
    
    sendResponse(['success' => true, 'jobs' => $jobs]);
}

// Admin Login
function loginAdmin($data) {
    global $conn;
    
    $errors = validateInput($data, ['username', 'password']);
    if (!empty($errors)) {
        sendResponse(['success' => false, 'message' => implode(', ', $errors)], 400);
    }
    
    $hashed_password = md5($data['password']);
    
    $stmt = $conn->prepare("SELECT id, username, email, full_name, role FROM admin_users WHERE username = ? AND password = ?");
    $stmt->bind_param("ss", $data['username'], $hashed_password);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $admin = $result->fetch_assoc();
        
        // Update last login
        $update_login = $conn->prepare("UPDATE admin_users SET last_login = CURRENT_TIMESTAMP WHERE id = ?");
        $update_login->bind_param("i", $admin['id']);
        $update_login->execute();
        
        sendResponse(['success' => true, 'message' => 'Login successful', 'admin' => $admin]);
    } else {
        sendResponse(['success' => false, 'message' => 'Invalid username or password'], 401);
    }
}

// Get Dashboard Statistics
function getDashboardStats() {
    global $conn;
    
    $stats = [];
    
    // Total employers
    $employers = $conn->query("SELECT COUNT(*) as count FROM employers")->fetch_assoc();
    $stats['total_employers'] = $employers['count'];
    
    // Total candidates
    $candidates = $conn->query("SELECT COUNT(*) as count FROM candidates")->fetch_assoc();
    $stats['total_candidates'] = $candidates['count'];
    
    // Total jobs
    $jobs = $conn->query("SELECT COUNT(*) as count FROM job_listings WHERE is_active = 1")->fetch_assoc();
    $stats['total_jobs'] = $jobs['count'];
    
    // Total applications
    $applications = $conn->query("SELECT COUNT(*) as count FROM applications")->fetch_assoc();
    $stats['total_applications'] = $applications['count'];
    
    // Recent applications
    $recent_apps = $conn->query("SELECT a.*, j.title as job_title, c.first_name, c.last_name, e.company_name FROM applications a JOIN job_listings j ON a.job_id = j.id JOIN candidates c ON a.candidate_id = c.id JOIN employers e ON j.employer_id = e.id ORDER BY a.applied_at DESC LIMIT 5");
    $stats['recent_applications'] = [];
    while ($row = $recent_apps->fetch_assoc()) {
        $stats['recent_applications'][] = $row;
    }
    
    // Application status breakdown
    $status_breakdown = $conn->query("SELECT status, COUNT(*) as count FROM applications GROUP BY status");
    $stats['application_status'] = [];
    while ($row = $status_breakdown->fetch_assoc()) {
        $stats['application_status'][] = $row;
    }
    
    // Jobs by industry
    $industry_jobs = $conn->query("SELECT industry, COUNT(*) as count FROM job_listings WHERE is_active = 1 GROUP BY industry ORDER BY count DESC LIMIT 10");
    $stats['jobs_by_industry'] = [];
    while ($row = $industry_jobs->fetch_assoc()) {
        $stats['jobs_by_industry'][] = $row;
    }
    
    sendResponse(['success' => true, 'stats' => $stats]);
}

// Get Reports Data
function getReportsData($type = 'summary', $start_date = null, $end_date = null) {
    global $conn;
    
    $date_condition = "";
    if ($start_date && $end_date) {
        $date_condition = " AND DATE(created_at) BETWEEN '$start_date' AND '$end_date'";
    }
    
    switch ($type) {
        case 'summary':
            // New registrations
            $new_employers = $conn->query("SELECT COUNT(*) as count FROM employers WHERE 1 $date_condition")->fetch_assoc();
            $new_candidates = $conn->query("SELECT COUNT(*) as count FROM candidates WHERE 1 $date_condition")->fetch_assoc();
            
            // New jobs posted
            $new_jobs = $conn->query("SELECT COUNT(*) as count FROM job_listings WHERE 1 $date_condition")->fetch_assoc();
            
            // New applications
            $new_applications = $conn->query("SELECT COUNT(*) as count FROM applications WHERE 1 $date_condition")->fetch_assoc();
            
            // Application status breakdown
            $status_breakdown = $conn->query("SELECT status, COUNT(*) as count FROM applications WHERE 1 $date_condition GROUP BY status");
            $status_data = [];
            while ($row = $status_breakdown->fetch_assoc()) {
                $status_data[] = $row;
            }
            
            sendResponse([
                'success' => true,
                'data' => [
                    'new_employers' => $new_employers['count'],
                    'new_candidates' => $new_candidates['count'],
                    'new_jobs' => $new_jobs['count'],
                    'new_applications' => $new_applications['count'],
                    'status_breakdown' => $status_data
                ]
            ]);
            break;
            
        case 'employers':
            $query = "SELECT e.*, COUNT(j.id) as job_count, COUNT(a.id) as application_count FROM employers e LEFT JOIN job_listings j ON e.id = j.employer_id LEFT JOIN applications a ON j.id = a.job_id WHERE 1 $date_condition GROUP BY e.id ORDER BY job_count DESC";
            $result = $conn->query($query);
            
            $employers = [];
            while ($row = $result->fetch_assoc()) {
                $employers[] = $row;
            }
            
            sendResponse(['success' => true, 'data' => $employers]);
            break;
            
        case 'candidates':
            $query = "SELECT c.*, COUNT(a.id) as application_count FROM candidates c LEFT JOIN applications a ON c.id = a.candidate_id WHERE 1 $date_condition GROUP BY c.id ORDER BY application_count DESC";
            $result = $conn->query($query);
            
            $candidates = [];
            while ($row = $result->fetch_assoc()) {
                $candidates[] = $row;
            }
            
            sendResponse(['success' => true, 'data' => $candidates]);
            break;
            
        case 'jobs':
            $query = "SELECT j.*, e.company_name, COUNT(a.id) as application_count FROM job_listings j JOIN employers e ON j.employer_id = e.id LEFT JOIN applications a ON j.id = a.job_id WHERE 1 $date_condition GROUP BY j.id ORDER BY application_count DESC";
            $result = $conn->query($query);
            
            $jobs = [];
            while ($row = $result->fetch_assoc()) {
                $jobs[] = $row;
            }
            
            sendResponse(['success' => true, 'data' => $jobs]);
            break;
            
        case 'applications':
            $query = "SELECT a.*, j.title as job_title, c.first_name, c.last_name, e.company_name FROM applications a JOIN job_listings j ON a.job_id = j.id JOIN candidates c ON a.candidate_id = c.id JOIN employers e ON j.employer_id = e.id WHERE 1 $date_condition ORDER BY a.applied_at DESC";
            $result = $conn->query($query);
            
            $applications = [];
            while ($row = $result->fetch_assoc()) {
                $applications[] = $row;
            }
            
            sendResponse(['success' => true, 'data' => $applications]);
            break;
            
        default:
            sendResponse(['success' => false, 'message' => 'Invalid report type'], 400);
    }
}
?>