<?php 
require_once '../config-dbh/config.session.inc.php';

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "student") {
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}
// Initialize page variable to avoid undefined errors in the menu
$page = isset($_GET['page']) ? $_GET['page'] : 'progress';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | Cramaholic</title>
    <link rel="stylesheet" href="student_dashboard_style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="app-container">
        <aside class="sidebar">
            <div class="sidebar-header">
                <a href="index_stud_dashb.php?page=Home" class="logo-container">
                    
                    

                <h1 class="logo-text">Cramaholic</h1>
                </a>
            </div>
            <nav class="sidebar-nav">
                <div class="menu-section">ACADEMIC</div>
                <a href="index_stud_dashb.php?page=progress" class="menu-item <?php echo ($page == 'progress') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-line"></i> My Progress
                </a>
                
                <a href="index_stud_dashb.php?page=results" class="menu-item <?php echo ($page == 'results') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-graduation-cap"></i> Exam Results
                </a>
                
                <a href="index_stud_dashb.php?page=courses" class="menu-item <?php echo ($page == 'courses') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-book"></i> My Courses
                </a>
                
                <a href="index_stud_dashb.php?page=SubmissionHistory" class="menu-item <?php echo ($page == 'SubmissionHistory') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-clock-rotate-left"></i> Submission History
                </a>
               
                <div class="menu-section">TOOLS</div>
                <a href="index_stud_dashb.php?page=schedule" class="menu-item <?php echo ($page == 'schedule') ? 'active' : ''; ?>">
                    <i class="fa-solid fa-calendar-days"></i> Schedule
                </a>
            </nav>
        </aside>

        <div class="main-layout-wrapper">
            <header class="navbar">
                <div class="nav-left">
                    <div class="breadcrumb">
                        <a href="index_stud_dashb.php?page=Home">Home</a> <span>/</span>
                        <a href="#">Contact Us</a> <span>/</span> 
                        <span class="current">Student Portal</span>
                    </div>
                </div>

                <div class="nav-right">
                    

                    
                    <div class="user-profile-container">
                        <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['username']); ?>&background=0095f6&color=fff" class="avatar" id="userMenuTrigger">
                        <div class="user-dropdown">
                            <div class="dropdown-header">
                                <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['username']); ?>&background=0095f6&color=fff" class="avatar-small">
                                <div class="user-info">
                                    <br><span class="user-name"><?php echo $_SESSION['username']; ?></span>
                                    <span class="user-email"><?php echo $_SESSION['email']; ?></span>
                                </div>
                                <span class="pro-badge"><?php echo $_SESSION['role'];?></span>
                            </div>
                            <div class="dropdown-menu-items">
                                <a href="index_stud_dashb.php?page=profile"><i class="fa-regular fa-user"></i> My Profile</a>
                                <a href="#" class="has-arrow"><i class="fa-solid fa-gear"></i> Settings</a>
                                <div class="menu-divider"></div>
                                <form action="../logout.inc.php" method="POST">
                                    <button type="submit" class="logout-btn-link">Log out</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="dashboard-content">
                <div class="content-wrapper">
                <?php if(isset($_GET['submit']) && $_GET['submit'] == 'success'): ?>
                    <div class="alert alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; margin-right: 10px;">
                          <i class="fas fa-check-circle"></i>
                          <span><strong>Assignment Sent!</strong> Pr. <?php echo htmlspecialchars($_GET['module'] ?? 'your professor'); ?> has received your work.</span>
                          <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                <?php endif; ?>

                <?php  if(isset($_GET['submit']) && $_GET['submit'] == 'error' ): ?>
                    <div class="alert" style="background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2;">
                          <i class="fas fa-exclamation-triangle"></i>
                          <span><strong>Error!</strong> There was a problem submitting your assignment. Please try again.</span>
                          <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                <?php endif; ?> 
                
                <?php if (isset($_GET['message']) && $_GET['message'] == 'sent_success'): ?>
                    <div class="alert alert-success" style="background-color: #d4edda
                                                    ; color: #155724; border: 1px solid #c3e6cb; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; margin-right: 10px;">
                          <i class="fas fa-check-circle"></i>
                          <span><strong>Message Sent!</strong> Your message has been successfully sent to your professor.</span>
                          <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error']) && $_GET['error'] == 'no_prof_found'): ?>
                    <div class="alert" style="background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 14px; margin-right: 10px;">
                          <i class="fas fa-exclamation-triangle"></i>
                          <span><strong>Error!</strong> No professor found for your module. Please contact support.</span>
                          <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
                <?php endif; ?>
                    
                    <?php
                    switch ($page) {
                        case 'results':
                            include '../includes/includes--student/exam/exam_results.inc.php';
                            break;
                        case 'profile':
                            include '../includes/profile/profil--(stud)/profile.inc.php';
                            break;
                        case 'schedule':
                            include '../includes/includes--student/schedule.inc.php';
                            break;
                        case 'courses':
                            include '../includes/includes--student/My courses(student)/my_courses.inc.php';
                            break;
                        case 'UpdateProfile':
                            include '../includes/profile/profil--(stud)/UpdateProfile.inc.php';
                            break;
                        case 'ViewModule':
                            include '../includes/includes--student/My courses(student)/submit/view_module.inc.php';
                            break;
                        case 'SubmissionHistory':
                            include '../includes/includes--student/My courses(student)/submission_history.inc.php';
                            break;
                        default:
                            include '../includes/includes--student/academic_overview.inc.php';
                            break;
                    }
                    ?>
                </div>
            </main>
        </div> </div>
       


<!-- add a hidden "Messaging Drawer." This mimics the sliding sidebar LIKE ECAMPUS. -->










</body>
</html>