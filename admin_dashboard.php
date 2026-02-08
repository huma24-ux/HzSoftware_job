<?php
session_start();

// Check if admin is logged in
// if (!isset($_SESSION['admin'])) {
//     header('Location: admin_login.php');
//     exit;
// }

require_once 'api_functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Job Portal Admin Dashboard</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        :root {
            --primary-color: #ffc107;
            --secondary-color: #212121;
            --accent-color: #333;
            --text-color: #fff;
            --text-secondary: #ddd;
            --danger-color: #dc3545;
            --success-color: #28a745;
            --info-color: #17a2b8;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background-color: var(--secondary-color);
            color: var(--text-color);
            min-height: 100vh;
        }
        
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background-color: var(--accent-color);
            padding: 20px;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-header {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-header i {
            font-size: 24px;
            color: var(--primary-color);
            margin-right: 10px;
        }
        
        .sidebar-header h2 {
            font-size: 20px;
            color: var(--primary-color);
        }
        
        .sidebar-menu {
            list-style: none;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 15px;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background-color: rgba(255, 193, 7, 0.2);
            color: var(--primary-color);
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        .main-content {
            flex: 1;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .header h1 {
            font-size: 24px;
            color: var(--primary-color);
        }
        
        .header-actions {
            display: flex;
            align-items: center;
        }
        
        .header-actions .admin-info {
            margin-right: 15px;
            display: flex;
            align-items: center;
        }
        
        .header-actions .admin-info i {
            margin-right: 5px;
            color: var(--primary-color);
        }
        
        .btn {
            padding: 8px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            color: var(--secondary-color);
        }
        
        .btn-primary:hover {
            background-color: #e0a800;
        }
        
        .btn-secondary {
            background-color: transparent;
            color: var(--primary-color);
            border: 1px solid var(--primary-color);
        }
        
        .btn-secondary:hover {
            background-color: rgba(255, 193, 7, 0.2);
        }
        
        .btn-danger {
            background-color: var(--danger-color);
            color: white;
        }
        
        .btn-danger:hover {
            background-color: #c82333;
        }
        
        .btn-sm {
            padding: 5px 10px;
            font-size: 12px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background-color: var(--accent-color);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .stat-card-title {
            font-size: 16px;
            color: var(--text-secondary);
        }
        
        .stat-card-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: rgba(255, 193, 7, 0.2);
        }
        
        .stat-card-icon i {
            color: var(--primary-color);
            font-size: 18px;
        }
        
        .stat-card-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text-color);
            margin-bottom: 10px;
        }
        
        .stat-card-change {
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        .stat-card-change.positive {
            color: var(--success-color);
        }
        
        .stat-card-change.negative {
            color: var(--danger-color);
        }
        
        .card {
            background-color: var(--accent-color);
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
        }
        
        .card-header {
            padding: 15px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .card-title {
            font-size: 18px;
            color: var(--primary-color);
        }
        
        .card-body {
            padding: 20px;
        }
        
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .table th, .table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .table th {
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .table tr:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        .badge {
            display: inline-block;
            padding: 4px 8px;
            font-size: 12px;
            font-weight: 500;
            border-radius: 4px;
            text-transform: uppercase;
        }
        
        .badge-pending {
            background-color: rgba(255, 193, 7, 0.2);
            color: var(--primary-color);
        }
        
        .badge-viewed {
            background-color: rgba(23, 162, 184, 0.2);
            color: var(--info-color);
        }
        
        .badge-shortlisted {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--success-color);
        }
        
        .badge-rejected {
            background-color: rgba(220, 53, 69, 0.2);
            color: var(--danger-color);
        }
        
        .badge-hired {
            background-color: rgba(40, 167, 69, 0.3);
            color: var(--success-color);
        }
        
        .badge-active {
            background-color: rgba(40, 167, 69, 0.2);
            color: var(--success-color);
        }
        
        .badge-inactive {
            background-color: rgba(220, 53, 69, 0.2);
            color: var(--danger-color);
        }
        
        .chart-container {
            position: relative;
            height: 300px;
            margin-top: 20px;
        }
        
        .filter-container {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }
        
        .filter-group {
            display: flex;
            flex-direction: column;
        }
        
        .filter-group label {
            margin-bottom: 5px;
            font-size: 14px;
            color: var(--text-secondary);
        }
        
        .filter-group input, .filter-group select {
            padding: 8px 12px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
        }
        
        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }
        
        .pagination a {
            color: var(--text-secondary);
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            margin: 0 4px;
            transition: all 0.3s ease;
        }
        
        .pagination a:hover {
            background-color: rgba(255, 193, 7, 0.2);
            color: var(--primary-color);
        }
        
        .pagination a.active {
            background-color: var(--primary-color);
            color: var(--secondary-color);
        }
        
        .tab-container {
            margin-bottom: 20px;
        }
        
        .tab-buttons {
            display: flex;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .tab-button {
            padding: 12px 20px;
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            transition: all 0.3s ease;
            border-bottom: 2px solid transparent;
        }
        
        .tab-button.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
        }
        
        .tab-content {
            padding: 20px 0;
        }
        
        .tab-pane {
            display: none;
        }
        
        .tab-pane.active {
            display: block;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            justify-content: center;
            align-items: center;
        }
        
        .modal-content {
            background-color: var(--accent-color);
            border-radius: 8px;
            width: 90%;
            max-width: 600px;
            max-height: 90vh;
            overflow-y: auto;
        }
        
        .modal-header {
            padding: 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .modal-title {
            font-size: 20px;
            color: var(--primary-color);
        }
        
        .modal-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 24px;
            cursor: pointer;
        }
        
        .modal-body {
            padding: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: var(--text-secondary);
        }
        
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px;
            border-radius: 4px;
            border: 1px solid rgba(255, 255, 255, 0.2);
            background-color: rgba(255, 255, 255, 0.1);
            color: var(--text-color);
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }
        
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 4px;
            color: var(--text-color);
            font-weight: 500;
            z-index: 2000;
            display: none;
            animation: slideIn 0.3s ease;
        }
        
        .notification.success {
            background-color: var(--success-color);
        }
        
        .notification.error {
            background-color: var(--danger-color);
        }
        
        .notification.info {
            background-color: var(--info-color);
        }
        
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        .action-buttons {
            display: flex;
            gap: 5px;
        }
        
        .confirm-dialog {
            background-color: var(--accent-color);
            padding: 20px;
            border-radius: 8px;
            max-width: 400px;
            text-align: center;
        }
        
        .confirm-dialog h3 {
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        
        .confirm-dialog p {
            margin-bottom: 20px;
            color: var(--text-secondary);
        }
        
        .confirm-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }
        
        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            
            .sidebar {
                width: 100%;
                padding: 15px;
            }
            
            .sidebar-menu {
                display: flex;
                overflow-x: auto;
                margin-bottom: 0;
            }
            
            .sidebar-menu li {
                margin-right: 5px;
                margin-bottom: 0;
            }
            
            .sidebar-menu a {
                white-space: nowrap;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .filter-container {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-briefcase"></i>
                <h2>Job Portal</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="#" class="active" data-tab="dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="#" data-tab="jobs"><i class="fas fa-briefcase"></i> Jobs</a></li>
                <li><a href="#" data-tab="employers"><i class="fas fa-building"></i> Employers</a></li>
                <li><a href="#" data-tab="candidates"><i class="fas fa-users"></i> Candidates</a></li>
                <li><a href="#" data-tab="applications"><i class="fas fa-file-alt"></i> Applications</a></li>
                <li><a href="#" data-tab="reports"><i class="fas fa-chart-bar"></i> Reports</a></li>
                <li><a href="admin_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
        
        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1>Admin Dashboard</h1>
                <div class="header-actions">
                    <div class="admin-info">
                        <i class="fas fa-user-circle"></i>
                         <!-- <span><?php echo $_SESSION['admin']['full_name']; ?></span> -->
                    </div>
                    <button class="btn btn-primary" id="refresh-data">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </button>
                </div>
            </div>
            
            <!-- Dashboard Tab -->
            <div class="tab-content">
                <div class="tab-pane active" id="dashboard-tab">
                    <!-- Stats Cards -->
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-title">Total Employers</div>
                                <div class="stat-card-icon">
                                    <i class="fas fa-building"></i>
                                </div>
                            </div>
                            <div class="stat-card-value" id="total-employers">0</div>
                            <div class="stat-card-change positive">
                                <i class="fas fa-arrow-up"></i> 12% from last month
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-title">Total Candidates</div>
                                <div class="stat-card-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                            </div>
                            <div class="stat-card-value" id="total-candidates">0</div>
                            <div class="stat-card-change positive">
                                <i class="fas fa-arrow-up"></i> 8% from last month
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-title">Active Jobs</div>
                                <div class="stat-card-icon">
                                    <i class="fas fa-briefcase"></i>
                                </div>
                            </div>
                            <div class="stat-card-value" id="total-jobs">0</div>
                            <div class="stat-card-change negative">
                                <i class="fas fa-arrow-down"></i> 3% from last month
                            </div>
                        </div>
                        
                        <div class="stat-card">
                            <div class="stat-card-header">
                                <div class="stat-card-title">Total Applications</div>
                                <div class="stat-card-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                            </div>
                            <div class="stat-card-value" id="total-applications">0</div>
                            <div class="stat-card-change positive">
                                <i class="fas fa-arrow-up"></i> 15% from last month
                            </div>
                        </div>
                    </div>
                    
                    <!-- Charts Row -->
                    <div class="row" style="display: flex; gap: 20px; margin-bottom: 20px;">
                        <div class="card" style="flex: 1;">
                            <div class="card-header">
                                <h3 class="card-title">Application Status</h3>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="statusChart"></canvas>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card" style="flex: 1;">
                            <div class="card-header">
                                <h3 class="card-title">Jobs by Industry</h3>
                            </div>
                            <div class="card-body">
                                <div class="chart-container">
                                    <canvas id="industryChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Recent Applications -->
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Recent Applications</h3>
                            <a href="#" class="btn btn-secondary" data-tab="applications">View All</a>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Candidate</th>
                                            <th>Job</th>
                                            <th>Company</th>
                                            <th>Status</th>
                                            <th>Applied Date</th>
                                        </tr>
                                    </thead>
                                    <tbody id="recent-applications">
                                        <!-- Data will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Jobs Tab -->
                <div class="tab-pane" id="jobs-tab">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Job Listings</h3>
                            <button class="btn btn-primary" id="add-job-btn">
                                <i class="fas fa-plus"></i> Add Job
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="filter-container">
                                <div class="filter-group">
                                    <label for="job-search">Search</label>
                                    <input type="text" id="job-search" placeholder="Search jobs...">
                                </div>
                                <div class="filter-group">
                                    <label for="job-industry">Industry</label>
                                    <select id="job-industry">
                                        <option value="">All Industries</option>
                                        <option value="Technology">Technology</option>
                                        <option value="Healthcare">Healthcare</option>
                                        <option value="Finance">Finance</option>
                                        <option value="Education">Education</option>
                                        <option value="Retail">Retail</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label for="job-type">Job Type</label>
                                    <select id="job-type">
                                        <option value="">All Types</option>
                                        <option value="full-time">Full-time</option>
                                        <option value="part-time">Part-time</option>
                                        <option value="contract">Contract</option>
                                        <option value="internship">Internship</option>
                                        <option value="remote">Remote</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary" id="filter-jobs-btn">Apply Filters</button>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Title</th>
                                            <th>Company</th>
                                            <th>Location</th>
                                            <th>Type</th>
                                            <th>Posted Date</th>
                                            <th>Applications</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="jobs-table">
                                        <!-- Data will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="pagination" id="jobs-pagination">
                                <!-- Pagination will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Employers Tab -->
                <div class="tab-pane" id="employers-tab">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Employers</h3>
                            <button class="btn btn-primary" id="add-employer-btn">
                                <i class="fas fa-plus"></i> Add Employer
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="filter-container">
                                <div class="filter-group">
                                    <label for="employer-search">Search</label>
                                    <input type="text" id="employer-search" placeholder="Search employers...">
                                </div>
                                <div class="filter-group">
                                    <label for="employer-industry">Industry</label>
                                    <select id="employer-industry">
                                        <option value="">All Industries</option>
                                        <option value="Technology">Technology</option>
                                        <option value="Healthcare">Healthcare</option>
                                        <option value="Finance">Finance</option>
                                        <option value="Education">Education</option>
                                        <option value="Retail">Retail</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary" id="filter-employers-btn">Apply Filters</button>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Company Name</th>
                                            <th>Contact Person</th>
                                            <th>Email</th>
                                            <th>Industry</th>
                                            <th>Jobs Posted</th>
                                            <th>Registration Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="employers-table">
                                        <!-- Data will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="pagination" id="employers-pagination">
                                <!-- Pagination will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Candidates Tab -->
                <div class="tab-pane" id="candidates-tab">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Candidates</h3>
                            <button class="btn btn-primary" id="add-candidate-btn">
                                <i class="fas fa-plus"></i> Add Candidate
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="filter-container">
                                <div class="filter-group">
                                    <label for="candidate-search">Search</label>
                                    <input type="text" id="candidate-search" placeholder="Search candidates...">
                                </div>
                                <div class="filter-group">
                                    <label for="candidate-experience">Experience</label>
                                    <select id="candidate-experience">
                                        <option value="">All Levels</option>
                                        <option value="0-2">0-2 years</option>
                                        <option value="3-5">3-5 years</option>
                                        <option value="6-10">6-10 years</option>
                                        <option value="10+">10+ years</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary" id="filter-candidates-btn">Apply Filters</button>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Phone</th>
                                            <th>Experience</th>
                                            <th>Skills</th>
                                            <th>Applications</th>
                                            <th>Registration Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="candidates-table">
                                        <!-- Data will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="pagination" id="candidates-pagination">
                                <!-- Pagination will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Applications Tab -->
                <div class="tab-pane" id="applications-tab">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Applications</h3>
                        </div>
                        <div class="card-body">
                            <div class="filter-container">
                                <div class="filter-group">
                                    <label for="application-search">Search</label>
                                    <input type="text" id="application-search" placeholder="Search applications...">
                                </div>
                                <div class="filter-group">
                                    <label for="application-status">Status</label>
                                    <select id="application-status">
                                        <option value="">All Statuses</option>
                                        <option value="pending">Pending</option>
                                        <option value="viewed">Viewed</option>
                                        <option value="shortlisted">Shortlisted</option>
                                        <option value="rejected">Rejected</option>
                                        <option value="hired">Hired</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label for="application-date-from">From Date</label>
                                    <input type="date" id="application-date-from">
                                </div>
                                <div class="filter-group">
                                    <label for="application-date-to">To Date</label>
                                    <input type="date" id="application-date-to">
                                </div>
                                <div class="filter-group">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary" id="filter-applications-btn">Apply Filters</button>
                                </div>
                            </div>
                            
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Candidate</th>
                                            <th>Job</th>
                                            <th>Company</th>
                                            <th>Applied Date</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="applications-table">
                                        <!-- Data will be populated by JavaScript -->
                                    </tbody>
                                </table>
                            </div>
                            
                            <div class="pagination" id="applications-pagination">
                                <!-- Pagination will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reports Tab -->
                <div class="tab-pane" id="reports-tab">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Reports</h3>
                            <button class="btn btn-primary" id="generate-report-btn">
                                <i class="fas fa-file-download"></i> Generate Report
                            </button>
                        </div>
                        <div class="card-body">
                            <div class="filter-container">
                                <div class="filter-group">
                                    <label for="report-type">Report Type</label>
                                    <select id="report-type">
                                        <option value="summary">Summary Report</option>
                                        <option value="employers">Employers Report</option>
                                        <option value="candidates">Candidates Report</option>
                                        <option value="jobs">Jobs Report</option>
                                        <option value="applications">Applications Report</option>
                                    </select>
                                </div>
                                <div class="filter-group">
                                    <label for="report-start-date">From Date</label>
                                    <input type="date" id="report-start-date">
                                </div>
                                <div class="filter-group">
                                    <label for="report-end-date">To Date</label>
                                    <input type="date" id="report-end-date">
                                </div>
                                <div class="filter-group">
                                    <label>&nbsp;</label>
                                    <button class="btn btn-primary" id="view-report-btn">View Report</button>
                                </div>
                            </div>
                            
                            <div id="report-content">
                                <!-- Report content will be populated by JavaScript -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Job Modal -->
    <div class="modal" id="job-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="job-modal-title">Add Job</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="job-form">
                    <input type="hidden" id="job-id">
                    <div class="form-group">
                        <label for="job-employer">Employer</label>
                        <select id="job-employer" required>
                            <option value="">Select Employer</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="job-title">Title</label>
                        <input type="text" id="job-title" required>
                    </div>
                    <div class="form-group">
                        <label for="job-description">Description</label>
                        <textarea id="job-description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="job-requirements">Requirements</label>
                        <textarea id="job-requirements"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="job-responsibilities">Responsibilities</label>
                        <textarea id="job-responsibilities"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="job-salary-min">Min Salary</label>
                        <input type="number" id="job-salary-min" step="0.01">
                    </div>
                    <div class="form-group">
                        <label for="job-salary-max">Max Salary</label>
                        <input type="number" id="job-salary-max" step="0.01">
                    </div>
                    <div class="form-group">
                        <label for="job-type-select">Job Type</label>
                        <select id="job-type-select" required>
                            <option value="">Select Type</option>
                            <option value="full-time">Full-time</option>
                            <option value="part-time">Part-time</option>
                            <option value="contract">Contract</option>
                            <option value="internship">Internship</option>
                            <option value="remote">Remote</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="job-location">Location</label>
                        <input type="text" id="job-location">
                    </div>
                    <div class="form-group">
                        <label for="job-industry-select">Industry</label>
                        <select id="job-industry-select">
                            <option value="">Select Industry</option>
                            <option value="Technology">Technology</option>
                            <option value="Healthcare">Healthcare</option>
                            <option value="Finance">Finance</option>
                            <option value="Education">Education</option>
                            <option value="Retail">Retail</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="job-is-active">Status</label>
                        <select id="job-is-active">
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="cancel-job">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Job</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Employer Modal -->
    <div class="modal" id="employer-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="employer-modal-title">Add Employer</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="employer-form">
                    <input type="hidden" id="employer-id">
                    <div class="form-group">
                        <label for="employer-company-name">Company Name</label>
                        <input type="text" id="employer-company-name" required>
                    </div>
                    <div class="form-group">
                        <label for="employer-email">Email</label>
                        <input type="email" id="employer-email" required>
                    </div>
                    <div class="form-group">
                        <label for="employer-password">Password</label>
                        <input type="password" id="employer-password">
                    </div>
                    <div class="form-group">
                        <label for="employer-contact-person">Contact Person</label>
                        <input type="text" id="employer-contact-person">
                    </div>
                    <div class="form-group">
                        <label for="employer-phone">Phone</label>
                        <input type="text" id="employer-phone">
                    </div>
                    <div class="form-group">
                        <label for="employer-address">Address</label>
                        <textarea id="employer-address"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="employer-industry-select">Industry</label>
                        <select id="employer-industry-select">
                            <option value="">Select Industry</option>
                            <option value="Technology">Technology</option>
                            <option value="Healthcare">Healthcare</option>
                            <option value="Finance">Finance</option>
                            <option value="Education">Education</option>
                            <option value="Retail">Retail</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="employer-company-size">Company Size</label>
                        <select id="employer-company-size">
                            <option value="">Select Size</option>
                            <option value="1-10">1-10</option>
                            <option value="11-50">11-50</option>
                            <option value="51-200">51-200</option>
                            <option value="201-500">201-500</option>
                            <option value="500+">500+</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="employer-website">Website</label>
                        <input type="text" id="employer-website">
                    </div>
                    <div class="form-group">
                        <label for="employer-description">Description</label>
                        <textarea id="employer-description"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="cancel-employer">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Employer</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Candidate Modal -->
    <div class="modal" id="candidate-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="candidate-modal-title">Add Candidate</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <form id="candidate-form">
                    <input type="hidden" id="candidate-id">
                    <div class="form-group">
                        <label for="candidate-first-name">First Name</label>
                        <input type="text" id="candidate-first-name" required>
                    </div>
                    <div class="form-group">
                        <label for="candidate-last-name">Last Name</label>
                        <input type="text" id="candidate-last-name" required>
                    </div>
                    <div class="form-group">
                        <label for="candidate-email">Email</label>
                        <input type="email" id="candidate-email" required>
                    </div>
                    <div class="form-group">
                        <label for="candidate-password">Password</label>
                        <input type="password" id="candidate-password">
                    </div>
                    <div class="form-group">
                        <label for="candidate-phone">Phone</label>
                        <input type="text" id="candidate-phone">
                    </div>
                    <div class="form-group">
                        <label for="candidate-address">Address</label>
                        <textarea id="candidate-address"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="candidate-skills">Skills</label>
                        <textarea id="candidate-skills"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="candidate-experience-years">Experience Years</label>
                        <input type="number" id="candidate-experience-years" min="0">
                    </div>
                    <div class="form-group">
                        <label for="candidate-education">Education</label>
                        <textarea id="candidate-education"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="candidate-bio">Bio</label>
                        <textarea id="candidate-bio"></textarea>
                    </div>
                    <div class="form-actions">
                        <button type="button" class="btn btn-secondary" id="cancel-candidate">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Candidate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Application Status Modal -->
    <div class="modal" id="application-status-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Update Application Status</h3>
                <button class="modal-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="application-id">Application ID</label>
                    <input type="text" id="application-id" readonly>
                </div>
                <div class="form-group">
                    <label for="application-status-select">Status</label>
                    <select id="application-status-select">
                        <option value="pending">Pending</option>
                        <option value="viewed">Viewed</option>
                        <option value="shortlisted">Shortlisted</option>
                        <option value="rejected">Rejected</option>
                        <option value="hired">Hired</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="application-notes">Notes</label>
                    <textarea id="application-notes" placeholder="Add notes about this application..."></textarea>
                </div>
                <div class="form-actions">
                    <button class="btn btn-secondary" id="cancel-status-update">Cancel</button>
                    <button class="btn btn-primary" id="save-status-update">Update Status</button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Delete Confirmation Modal -->
    <div class="modal" id="delete-modal">
        <div class="modal-content" style="max-width: 400px;">
            <div class="modal-body">
                <div class="confirm-dialog">
                    <h3>Confirm Delete</h3>
                    <p id="delete-message">Are you sure you want to delete this item?</p>
                    <div class="confirm-buttons">
                        <button class="btn btn-secondary" id="cancel-delete">Cancel</button>
                        <button class="btn btn-danger" id="confirm-delete">Delete</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Notification -->
    <div class="notification" id="notification"></div>
    
    <script>
        // DOM Elements
        const tabButtons = document.querySelectorAll('.sidebar-menu a[data-tab]');
        const tabPanes = document.querySelectorAll('.tab-pane');
        const refreshBtn = document.getElementById('refresh-data');
        const notification = document.getElementById('notification');
        
        // Tab Navigation
        tabButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                const tabName = button.getAttribute('data-tab');
                
                // Update active button
                tabButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                // Update active tab
                tabPanes.forEach(pane => pane.classList.remove('active'));
                document.getElementById(`${tabName}-tab`).classList.add('active');
                
                // Load tab data
                loadTabData(tabName);
            });
        });
        
        // Refresh Data
        refreshBtn.addEventListener('click', () => {
            const activeTab = document.querySelector('.tab-pane.active').id.replace('-tab', '');
            loadTabData(activeTab);
            showNotification('Data refreshed successfully', 'success');
        });
        
        // Load Dashboard Data
        function loadDashboardData() {
            fetch('api.php/dashboard-stats')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const stats = data.stats;
                        
                        // Update stat cards
                        document.getElementById('total-employers').textContent = stats.total_employers;
                        document.getElementById('total-candidates').textContent = stats.total_candidates;
                        document.getElementById('total-jobs').textContent = stats.total_jobs;
                        document.getElementById('total-applications').textContent = stats.total_applications;
                        
                        // Update recent applications table
                        const recentAppsTable = document.getElementById('recent-applications');
                        recentAppsTable.innerHTML = '';
                        
                        stats.recent_applications.forEach(app => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${app.id}</td>
                                <td>${app.first_name} ${app.last_name}</td>
                                <td>${app.job_title}</td>
                                <td>${app.company_name}</td>
                                <td><span class="badge badge-${app.status}">${app.status}</span></td>
                                <td>${new Date(app.applied_at).toLocaleDateString()}</td>
                            `;
                            recentAppsTable.appendChild(row);
                        });
                        
                        // Create application status chart
                        const statusCtx = document.getElementById('statusChart').getContext('2d');
                        new Chart(statusCtx, {
                            type: 'doughnut',
                            data: {
                                labels: stats.application_status.map(s => s.status),
                                datasets: [{
                                    data: stats.application_status.map(s => s.count),
                                    backgroundColor: [
                                        '#ffc107',
                                        '#17a2b8',
                                        '#28a745',
                                        '#dc3545',
                                        '#6f42c1'
                                    ],
                                    borderWidth: 0
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        position: 'bottom',
                                        labels: {
                                            color: '#ddd'
                                        }
                                    }
                                }
                            }
                        });
                        
                        // Create industry chart
                        const industryCtx = document.getElementById('industryChart').getContext('2d');
                        new Chart(industryCtx, {
                            type: 'bar',
                            data: {
                                labels: stats.jobs_by_industry.map(i => i.industry || 'Other'),
                                datasets: [{
                                    label: 'Jobs',
                                    data: stats.jobs_by_industry.map(i => i.count),
                                    backgroundColor: '#ffc107',
                                    borderColor: '#ffc107',
                                    borderWidth: 1
                                }]
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                scales: {
                                    y: {
                                        beginAtZero: true,
                                        ticks: {
                                            color: '#ddd'
                                        },
                                        grid: {
                                            color: 'rgba(255, 255, 255, 0.1)'
                                        }
                                    },
                                    x: {
                                        ticks: {
                                            color: '#ddd'
                                        },
                                        grid: {
                                            color: 'rgba(255, 255, 255, 0.1)'
                                        }
                                    }
                                },
                                plugins: {
                                    legend: {
                                        display: false
                                    }
                                }
                            }
                        });
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error loading dashboard data:', error);
                    showNotification('Error loading dashboard data', 'error');
                });
        }
        
        // Load Jobs Data
        function loadJobsData() {
            fetch('api.php/reports?type=jobs')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const jobsTable = document.getElementById('jobs-table');
                        jobsTable.innerHTML = '';
                        
                        data.data.forEach(job => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${job.id}</td>
                                <td>${job.title}</td>
                                <td>${job.company_name}</td>
                                <td>${job.location || 'N/A'}</td>
                                <td>${job.job_type}</td>
                                <td>${new Date(job.created_at).toLocaleDateString()}</td>
                                <td>${job.application_count}</td>
                                <td><span class="badge badge-${job.is_active ? 'active' : 'inactive'}">${job.is_active ? 'Active' : 'Inactive'}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-secondary btn-sm" onclick="viewJobDetails(${job.id})">View</button>
                                        <button class="btn btn-secondary btn-sm" onclick="editJob(${job.id})">Edit</button>
                                        <button class="btn btn-danger btn-sm" onclick="deleteJob(${job.id})">Delete</button>
                                    </div>
                                </td>
                            `;
                            jobsTable.appendChild(row);
                        });
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error loading jobs data:', error);
                    showNotification('Error loading jobs data', 'error');
                });
        }
        
        // Load Employers Data
        function loadEmployersData() {
            fetch('api.php/reports?type=employers')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const employersTable = document.getElementById('employers-table');
                        employersTable.innerHTML = '';
                        
                        data.data.forEach(employer => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${employer.id}</td>
                                <td>${employer.company_name}</td>
                                <td>${employer.contact_person || 'N/A'}</td>
                                <td>${employer.email}</td>
                                <td>${employer.industry || 'N/A'}</td>
                                <td>${employer.job_count}</td>
                                <td>${new Date(employer.created_at).toLocaleDateString()}</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-secondary btn-sm" onclick="viewEmployerDetails(${employer.id})">View</button>
                                        <button class="btn btn-secondary btn-sm" onclick="editEmployer(${employer.id})">Edit</button>
                                        <button class="btn btn-danger btn-sm" onclick="deleteEmployer(${employer.id})">Delete</button>
                                    </div>
                                </td>
                            `;
                            employersTable.appendChild(row);
                        });
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error loading employers data:', error);
                    showNotification('Error loading employers data', 'error');
                });
        }
        
        // Load Candidates Data
        function loadCandidatesData() {
            fetch('api.php/reports?type=candidates')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const candidatesTable = document.getElementById('candidates-table');
                        candidatesTable.innerHTML = '';
                        
                        data.data.forEach(candidate => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${candidate.id}</td>
                                <td>${candidate.first_name} ${candidate.last_name}</td>
                                <td>${candidate.email}</td>
                                <td>${candidate.phone || 'N/A'}</td>
                                <td>${candidate.experience_years} years</td>
                                <td>${candidate.skills || 'N/A'}</td>
                                <td>${candidate.application_count}</td>
                                <td>${new Date(candidate.created_at).toLocaleDateString()}</td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-secondary btn-sm" onclick="viewCandidateDetails(${candidate.id})">View</button>
                                        <button class="btn btn-secondary btn-sm" onclick="editCandidate(${candidate.id})">Edit</button>
                                        <button class="btn btn-danger btn-sm" onclick="deleteCandidate(${candidate.id})">Delete</button>
                                    </div>
                                </td>
                            `;
                            candidatesTable.appendChild(row);
                        });
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error loading candidates data:', error);
                    showNotification('Error loading candidates data', 'error');
                });
        }
        
        // Load Applications Data
        function loadApplicationsData() {
            fetch('api.php/reports?type=applications')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const applicationsTable = document.getElementById('applications-table');
                        applicationsTable.innerHTML = '';
                        
                        data.data.forEach(application => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                                <td>${application.id}</td>
                                <td>${application.first_name} ${application.last_name}</td>
                                <td>${application.job_title}</td>
                                <td>${application.company_name}</td>
                                <td>${new Date(application.applied_at).toLocaleDateString()}</td>
                                <td><span class="badge badge-${application.status}">${application.status}</span></td>
                                <td>
                                    <div class="action-buttons">
                                        <button class="btn btn-secondary btn-sm" onclick="viewApplicationDetails(${application.id})">View</button>
                                        <button class="btn btn-secondary btn-sm" onclick="updateApplicationStatus(${application.id}, '${application.status}')">Update Status</button>
                                    </div>
                                </td>
                            `;
                            applicationsTable.appendChild(row);
                        });
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error loading applications data:', error);
                    showNotification('Error loading applications data', 'error');
                });
        }
        
        // Load Tab Data
        function loadTabData(tabName) {
            switch (tabName) {
                case 'dashboard':
                    loadDashboardData();
                    break;
                case 'jobs':
                    loadJobsData();
                    loadEmployersForJobModal();
                    break;
                case 'employers':
                    loadEmployersData();
                    break;
                case 'candidates':
                    loadCandidatesData();
                    break;
                case 'applications':
                    loadApplicationsData();
                    break;
                case 'reports':
                    // Reports data is loaded on demand
                    break;
            }
        }
        
        // Job CRUD Operations
        const jobModal = document.getElementById('job-modal');
        const jobForm = document.getElementById('job-form');
        const addJobBtn = document.getElementById('add-job-btn');
        
        addJobBtn.addEventListener('click', () => {
            document.getElementById('job-modal-title').textContent = 'Add Job';
            document.getElementById('job-id').value = '';
            jobForm.reset();
            jobModal.style.display = 'flex';
        });
        
        jobForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const jobId = document.getElementById('job-id').value;
            const jobData = {
                employer_id: document.getElementById('job-employer').value,
                title: document.getElementById('job-title').value,
                description: document.getElementById('job-description').value,
                requirements: document.getElementById('job-requirements').value,
                responsibilities: document.getElementById('job-responsibilities').value,
                salary_min: document.getElementById('job-salary-min').value,
                salary_max: document.getElementById('job-salary-max').value,
                job_type: document.getElementById('job-type-select').value,
                location: document.getElementById('job-location').value,
                industry: document.getElementById('job-industry-select').value,
                is_active: document.getElementById('job-is-active').value
            };
            
            const url = jobId ? `api.php/jobs/${jobId}` : 'api.php/jobs';
            const method = jobId ? 'PUT' : 'POST';
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(jobData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(jobId ? 'Job updated successfully' : 'Job created successfully', 'success');
                    jobModal.style.display = 'none';
                    loadJobsData();
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error saving job', 'error');
            });
        });
        
        function editJob(jobId) {
            // Fetch job details and populate form
            fetch(`api.php/jobs/${jobId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const job = data.job;
                        document.getElementById('job-modal-title').textContent = 'Edit Job';
                        document.getElementById('job-id').value = job.id;
                        document.getElementById('job-employer').value = job.employer_id;
                        document.getElementById('job-title').value = job.title;
                        document.getElementById('job-description').value = job.description;
                        document.getElementById('job-requirements').value = job.requirements;
                        document.getElementById('job-responsibilities').value = job.responsibilities;
                        document.getElementById('job-salary-min').value = job.salary_min;
                        document.getElementById('job-salary-max').value = job.salary_max;
                        document.getElementById('job-type-select').value = job.job_type;
                        document.getElementById('job-location').value = job.location;
                        document.getElementById('job-industry-select').value = job.industry;
                        document.getElementById('job-is-active').value = job.is_active;
                        jobModal.style.display = 'flex';
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error loading job details', 'error');
                });
        }
        
        function deleteJob(jobId) {
            const deleteModal = document.getElementById('delete-modal');
            document.getElementById('delete-message').textContent = 'Are you sure you want to delete this job?';
            deleteModal.style.display = 'flex';
            
            document.getElementById('confirm-delete').onclick = () => {
                fetch(`api.php/jobs/${jobId}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Job deleted successfully', 'success');
                        deleteModal.style.display = 'none';
                        loadJobsData();
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error deleting job', 'error');
                });
            };
        }
        
        function loadEmployersForJobModal() {
            fetch('api.php/employers')
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const employerSelect = document.getElementById('job-employer');
                        employerSelect.innerHTML = '<option value="">Select Employer</option>';
                        
                        data.employers.forEach(employer => {
                            const option = document.createElement('option');
                            option.value = employer.id;
                            option.textContent = employer.company_name;
                            employerSelect.appendChild(option);
                        });
                    }
                });
        }
        
        // Employer CRUD Operations
        const employerModal = document.getElementById('employer-modal');
        const employerForm = document.getElementById('employer-form');
        const addEmployerBtn = document.getElementById('add-employer-btn');
        
        addEmployerBtn.addEventListener('click', () => {
            document.getElementById('employer-modal-title').textContent = 'Add Employer';
            document.getElementById('employer-id').value = '';
            employerForm.reset();
            employerModal.style.display = 'flex';
        });
        
        employerForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const employerId = document.getElementById('employer-id').value;
            const employerData = {
                company_name: document.getElementById('employer-company-name').value,
                email: document.getElementById('employer-email').value,
                password: document.getElementById('employer-password').value,
                contact_person: document.getElementById('employer-contact-person').value,
                phone: document.getElementById('employer-phone').value,
                address: document.getElementById('employer-address').value,
                industry: document.getElementById('employer-industry-select').value,
                company_size: document.getElementById('employer-company-size').value,
                website: document.getElementById('employer-website').value,
                description: document.getElementById('employer-description').value
            };
            
            const url = employerId ? `api.php/employers/${employerId}` : 'api.php/employers';
            const method = employerId ? 'PUT' : 'POST';
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(employerData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(employerId ? 'Employer updated successfully' : 'Employer created successfully', 'success');
                    employerModal.style.display = 'none';
                    loadEmployersData();
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error saving employer', 'error');
            });
        });
        
        function editEmployer(employerId) {
            fetch(`api.php/employers/${employerId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const employer = data.employer;
                        document.getElementById('employer-modal-title').textContent = 'Edit Employer';
                        document.getElementById('employer-id').value = employer.id;
                        document.getElementById('employer-company-name').value = employer.company_name;
                        document.getElementById('employer-email').value = employer.email;
                        document.getElementById('employer-contact-person').value = employer.contact_person;
                        document.getElementById('employer-phone').value = employer.phone;
                        document.getElementById('employer-address').value = employer.address;
                        document.getElementById('employer-industry-select').value = employer.industry;
                        document.getElementById('employer-company-size').value = employer.company_size;
                        document.getElementById('employer-website').value = employer.website;
                        document.getElementById('employer-description').value = employer.description;
                        employerModal.style.display = 'flex';
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error loading employer details', 'error');
                });
        }
        
        function deleteEmployer(employerId) {
            const deleteModal = document.getElementById('delete-modal');
            document.getElementById('delete-message').textContent = 'Are you sure you want to delete this employer? This will also delete all their jobs and applications.';
            deleteModal.style.display = 'flex';
            
            document.getElementById('confirm-delete').onclick = () => {
                fetch(`api.php/employers/${employerId}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Employer deleted successfully', 'success');
                        deleteModal.style.display = 'none';
                        loadEmployersData();
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error deleting employer', 'error');
                });
            };
        }
        
        // Candidate CRUD Operations
        const candidateModal = document.getElementById('candidate-modal');
        const candidateForm = document.getElementById('candidate-form');
        const addCandidateBtn = document.getElementById('add-candidate-btn');
        
        addCandidateBtn.addEventListener('click', () => {
            document.getElementById('candidate-modal-title').textContent = 'Add Candidate';
            document.getElementById('candidate-id').value = '';
            candidateForm.reset();
            candidateModal.style.display = 'flex';
        });
        
        candidateForm.addEventListener('submit', (e) => {
            e.preventDefault();
            
            const candidateId = document.getElementById('candidate-id').value;
            const candidateData = {
                first_name: document.getElementById('candidate-first-name').value,
                last_name: document.getElementById('candidate-last-name').value,
                email: document.getElementById('candidate-email').value,
                password: document.getElementById('candidate-password').value,
                phone: document.getElementById('candidate-phone').value,
                address: document.getElementById('candidate-address').value,
                skills: document.getElementById('candidate-skills').value,
                experience_years: document.getElementById('candidate-experience-years').value,
                education: document.getElementById('candidate-education').value,
                bio: document.getElementById('candidate-bio').value
            };
            
            const url = candidateId ? `api.php/candidates/${candidateId}` : 'api.php/candidates';
            const method = candidateId ? 'PUT' : 'POST';
            
            fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(candidateData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification(candidateId ? 'Candidate updated successfully' : 'Candidate created successfully', 'success');
                    candidateModal.style.display = 'none';
                    loadCandidatesData();
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showNotification('Error saving candidate', 'error');
            });
        });
        
        function editCandidate(candidateId) {
            fetch(`api.php/candidates/${candidateId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const candidate = data.candidate;
                        document.getElementById('candidate-modal-title').textContent = 'Edit Candidate';
                        document.getElementById('candidate-id').value = candidate.id;
                        document.getElementById('candidate-first-name').value = candidate.first_name;
                        document.getElementById('candidate-last-name').value = candidate.last_name;
                        document.getElementById('candidate-email').value = candidate.email;
                        document.getElementById('candidate-phone').value = candidate.phone;
                        document.getElementById('candidate-address').value = candidate.address;
                        document.getElementById('candidate-skills').value = candidate.skills;
                        document.getElementById('candidate-experience-years').value = candidate.experience_years;
                        document.getElementById('candidate-education').value = candidate.education;
                        document.getElementById('candidate-bio').value = candidate.bio;
                        candidateModal.style.display = 'flex';
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error loading candidate details', 'error');
                });
        }
        
        function deleteCandidate(candidateId) {
            const deleteModal = document.getElementById('delete-modal');
            document.getElementById('delete-message').textContent = 'Are you sure you want to delete this candidate? This will also delete all their applications.';
            deleteModal.style.display = 'flex';
            
            document.getElementById('confirm-delete').onclick = () => {
                fetch(`api.php/candidates/${candidateId}`, {
                    method: 'DELETE'
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        showNotification('Candidate deleted successfully', 'success');
                        deleteModal.style.display = 'none';
                        loadCandidatesData();
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    showNotification('Error deleting candidate', 'error');
                });
            };
        }
        
        // Application Status Modal
        const applicationStatusModal = document.getElementById('application-status-modal');
        const applicationIdInput = document.getElementById('application-id');
        const applicationStatusSelect = document.getElementById('application-status-select');
        const applicationNotesInput = document.getElementById('application-notes');
        const saveStatusUpdateBtn = document.getElementById('save-status-update');
        const cancelStatusUpdateBtn = document.getElementById('cancel-status-update');
        
        function updateApplicationStatus(applicationId, currentStatus) {
            applicationIdInput.value = applicationId;
            applicationStatusSelect.value = currentStatus;
            applicationStatusModal.style.display = 'flex';
        }
        
        saveStatusUpdateBtn.addEventListener('click', () => {
            const applicationId = applicationIdInput.value;
            const newStatus = applicationStatusSelect.value;
            const notes = applicationNotesInput.value;
            
            fetch(`api.php/application-status/${applicationId}`, {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    status: newStatus,
                    notes: notes,
                    changed_by: 'admin',
                    changed_by_id: <?php echo $_SESSION['admin']['id']; ?>
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showNotification('Application status updated successfully', 'success');
                    applicationStatusModal.style.display = 'none';
                    loadApplicationsData();
                } else {
                    showNotification(data.message, 'error');
                }
            })
            .catch(error => {
                console.error('Error updating application status:', error);
                showNotification('Error updating application status', 'error');
            });
        });
        
        cancelStatusUpdateBtn.addEventListener('click', () => {
            applicationStatusModal.style.display = 'none';
        });
        
        // Report Generation
        document.getElementById('view-report-btn').addEventListener('click', () => {
            const reportType = document.getElementById('report-type').value;
            const startDate = document.getElementById('report-start-date').value;
            const endDate = document.getElementById('report-end-date').value;
            
            let url = `api.php/reports?type=${reportType}`;
            if (startDate) url += `&start_date=${startDate}`;
            if (endDate) url += `&end_date=${endDate}`;
            
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const reportContent = document.getElementById('report-content');
                        reportContent.innerHTML = '';
                        
                        // Create table based on report type
                        const table = document.createElement('table');
                        table.className = 'table';
                        
                        // Create table headers based on report type
                        const thead = document.createElement('thead');
                        const headerRow = document.createElement('tr');
                        
                        switch (reportType) {
                            case 'summary':
                                headerRow.innerHTML = `
                                    <th>Metric</th>
                                    <th>Count</th>
                                `;
                                thead.appendChild(headerRow);
                                table.appendChild(thead);
                                
                                const tbody = document.createElement('tbody');
                                tbody.innerHTML = `
                                    <tr><td>New Employers</td><td>${data.data.new_employers}</td></tr>
                                    <tr><td>New Candidates</td><td>${data.data.new_candidates}</td></tr>
                                    <tr><td>New Jobs</td><td>${data.data.new_jobs}</td></tr>
                                    <tr><td>New Applications</td><td>${data.data.new_applications}</td></tr>
                                `;
                                table.appendChild(tbody);
                                
                                // Add status breakdown
                                const statusSection = document.createElement('div');
                                statusSection.innerHTML = '<h4 style="margin-top: 20px;">Application Status Breakdown</h4>';
                                
                                const statusTable = document.createElement('table');
                                statusTable.className = 'table';
                                statusTable.innerHTML = `
                                    <thead>
                                        <tr>
                                            <th>Status</th>
                                            <th>Count</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        ${data.data.status_breakdown.map(s => `
                                            <tr>
                                                <td>${s.status}</td>
                                                <td>${s.count}</td>
                                            </tr>
                                        `).join('')}
                                    </tbody>
                                `;
                                
                                statusSection.appendChild(statusTable);
                                reportContent.appendChild(table);
                                reportContent.appendChild(statusSection);
                                break;
                                
                            case 'employers':
                                headerRow.innerHTML = `
                                    <th>ID</th>
                                    <th>Company Name</th>
                                    <th>Email</th>
                                    <th>Industry</th>
                                    <th>Jobs Posted</th>
                                    <th>Applications</th>
                                    <th>Registration Date</th>
                                `;
                                thead.appendChild(headerRow);
                                table.appendChild(thead);
                                
                                const employersTbody = document.createElement('tbody');
                                data.data.forEach(employer => {
                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${employer.id}</td>
                                        <td>${employer.company_name}</td>
                                        <td>${employer.email}</td>
                                        <td>${employer.industry || 'N/A'}</td>
                                        <td>${employer.job_count}</td>
                                        <td>${employer.application_count}</td>
                                        <td>${new Date(employer.created_at).toLocaleDateString()}</td>
                                    `;
                                    employersTbody.appendChild(row);
                                });
                                table.appendChild(employersTbody);
                                reportContent.appendChild(table);
                                break;
                                
                            case 'candidates':
                                headerRow.innerHTML = `
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Experience</th>
                                    <th>Applications</th>
                                    <th>Registration Date</th>
                                `;
                                thead.appendChild(headerRow);
                                table.appendChild(thead);
                                
                                const candidatesTbody = document.createElement('tbody');
                                data.data.forEach(candidate => {
                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${candidate.id}</td>
                                        <td>${candidate.first_name} ${candidate.last_name}</td>
                                        <td>${candidate.email}</td>
                                        <td>${candidate.experience_years} years</td>
                                        <td>${candidate.application_count}</td>
                                        <td>${new Date(candidate.created_at).toLocaleDateString()}</td>
                                    `;
                                    candidatesTbody.appendChild(row);
                                });
                                table.appendChild(candidatesTbody);
                                reportContent.appendChild(table);
                                break;
                                
                            case 'jobs':
                                headerRow.innerHTML = `
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>Company</th>
                                    <th>Location</th>
                                    <th>Type</th>
                                    <th>Applications</th>
                                    <th>Posted Date</th>
                                `;
                                thead.appendChild(headerRow);
                                table.appendChild(thead);
                                
                                const jobsTbody = document.createElement('tbody');
                                data.data.forEach(job => {
                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${job.id}</td>
                                        <td>${job.title}</td>
                                        <td>${job.company_name}</td>
                                        <td>${job.location || 'N/A'}</td>
                                        <td>${job.job_type}</td>
                                        <td>${job.application_count}</td>
                                        <td>${new Date(job.created_at).toLocaleDateString()}</td>
                                    `;
                                    jobsTbody.appendChild(row);
                                });
                                table.appendChild(jobsTbody);
                                reportContent.appendChild(table);
                                break;
                                
                            case 'applications':
                                headerRow.innerHTML = `
                                    <th>ID</th>
                                    <th>Candidate</th>
                                    <th>Job</th>
                                    <th>Company</th>
                                    <th>Status</th>
                                    <th>Applied Date</th>
                                `;
                                thead.appendChild(headerRow);
                                table.appendChild(thead);
                                
                                const applicationsTbody = document.createElement('tbody');
                                data.data.forEach(application => {
                                    const row = document.createElement('tr');
                                    row.innerHTML = `
                                        <td>${application.id}</td>
                                        <td>${application.first_name} ${application.last_name}</td>
                                        <td>${application.job_title}</td>
                                        <td>${application.company_name}</td>
                                        <td><span class="badge badge-${application.status}">${application.status}</span></td>
                                        <td>${new Date(application.applied_at).toLocaleDateString()}</td>
                                    `;
                                    applicationsTbody.appendChild(row);
                                });
                                table.appendChild(applicationsTbody);
                                reportContent.appendChild(table);
                                break;
                        }
                        
                        showNotification('Report generated successfully', 'success');
                    } else {
                        showNotification(data.message, 'error');
                    }
                })
                .catch(error => {
                    console.error('Error generating report:', error);
                    showNotification('Error generating report', 'error');
                });
        });
        
        document.getElementById('generate-report-btn').addEventListener('click', () => {
            const reportType = document.getElementById('report-type').value;
            const startDate = document.getElementById('report-start-date').value;
            const endDate = document.getElementById('report-end-date').value;
            
            let url = `api.php/reports?type=${reportType}`;
            if (startDate) url += `&start_date=${startDate}`;
            if (endDate) url += `&end_date=${endDate}`;
            
            // Open in new window for printing/saving
            window.open(url, '_blank');
        });
        
        // Show Notification
        function showNotification(message, type) {
            notification.textContent = message;
            notification.className = `notification ${type}`;
            notification.style.display = 'block';
            
            setTimeout(() => {
                notification.style.display = 'none';
            }, 3000);
        }
        
        // Placeholder functions for buttons that would be implemented in a real application
        function viewJobDetails(jobId) {
            showNotification(`Viewing job details for ID: ${jobId}`, 'info');
        }
        
        function viewEmployerDetails(employerId) {
            showNotification(`Viewing employer details for ID: ${employerId}`, 'info');
        }
        
        function viewCandidateDetails(candidateId) {
            showNotification(`Viewing candidate details for ID: ${candidateId}`, 'info');
        }
        
        function viewApplicationDetails(applicationId) {
            showNotification(`Viewing application details for ID: ${applicationId}`, 'info');
        }
        
        // Modal close functionality
        document.querySelectorAll('.modal-close, #cancel-job, #cancel-employer, #cancel-candidate, #cancel-delete').forEach(closeBtn => {
            closeBtn.addEventListener('click', () => {
                closeBtn.closest('.modal').style.display = 'none';
            });
        });
        
        // Close modal when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal')) {
                e.target.style.display = 'none';
            }
        });
        
        // Initialize dashboard on page load
        document.addEventListener('DOMContentLoaded', () => {
            loadDashboardData();
        });
    </script>
</body>
</html>