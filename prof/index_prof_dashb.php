<?php 
// // Add this after session_start()
// require_once '../config-dbh/languages.inc.php';

// // Default to French if not set
// if (!isset($_SESSION['lang'])) {
//     $_SESSION['lang'] = 'fr';
// }

// // Check if a new language was just selected in Settings
// if (isset($_GET['lang'])) {
//     $_SESSION['lang'] = $_GET['lang'];
// }

// $lang = $_SESSION['lang'];
// $txt = $translations[$lang];



require_once '../config-dbh/config.session.inc.php';
require_once '../config-dbh/dbh.inc.php';


// 1. Access Control
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor") {
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}

// 2. Identify Current Page
$page = $_GET['page'] ?? 'Dashboard'; 

// 3. Fetch Module Info
$prof_id = $_SESSION["prof_num"]; 
$module_name = "No Module Assigned";

$query = "SELECT module_name FROM exam WHERE id_prof = :prof_id LIMIT 1";
$stmt = $pdo->prepare($query);
$stmt->bindParam(':prof_id', $prof_id);
$stmt->execute();
$module = $stmt->fetch(PDO::FETCH_ASSOC);

if ($module) {
    $module_name = htmlspecialchars($module['module_name']);
}
$_SESSION['module_name'] = $module_name;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Professor Dashboard | Cramaholic</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="prof_dashb.css">
</head> 
<body>

<div class="container">
    <aside class="sidebar">
       <a href="index_prof_dashb.php?page=Dashboard" class="logo-link">
    <h1 class="logo"><i class="fas fa-graduation-cap"></i> Cramaholic</h1></a>
        
        <div class="profile">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['username']); ?>&background=1e88e5&color=fff&bold=true" class="avatar" alt="Profile">            
            <h4>Prof. <?php echo htmlspecialchars($_SESSION['username']); ?></h4>
            <p class="module-tag"><?php echo $_SESSION['module_name']; ?></p>
        </div>

        <nav>
            <p class="section-title">TEACHING</p>
            <a href="index_prof_dashb.php?page=Dashboard" class="menu-item <?php echo ($page == 'Dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-th-large"></i> Dashboard</a>
            <a href="index_prof_dashb.php?page=My Courses/Assignments" class="menu-item <?php echo ($page == 'My Courses/Assignments') ? 'active' : ''; ?>">
                <i class="fas fa-book"></i> My Courses/Assignments</a>

            <a href="index_prof_dashb.php?page=Students Submissions" class="menu-item <?php echo ($page == 'Students Submissions') ? 'active' : ''; ?>">
                <i class="fas fa-inbox"></i> Students Submissions</a>
            
            <a href="index_prof_dashb.php?page=My Students" class="menu-item <?php echo ($page == 'My Students') ? 'active' : ''; ?>">
                <i class="fas fa-user-graduate"></i> My Students</a>

            <p class="section-title">TOOLS</p>
            <a href="index_prof_dashb.php?page=Schedule" class="menu-item <?php echo ($page == 'Schedule') ? 'active' : ''; ?>">
                <i class="fas fa-calendar-alt"></i> Schedule</a>


            <p class="section-title">ACCOUNT</p>
            <a href="index_prof_dashb.php?page=Profile" class="menu-item <?php echo ($page == 'profile') ? 'active' : ''; ?>">
                <i class="fas fa-cog"></i> Profile</a>
            <a href="../logout.inc.php" class="logout-link">
                <i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </aside>

    <main class="main">
          
         <?php if (isset($_GET['status']) && $_GET['status'] == 'success'): ?>
                    <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><strong>Success!</strong> The grade has been updated.</span>
                    <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
         <?php endif; ?>
        

        <?php if(isset($_GET['error']) && $_GET['error'] == 'missing_data'):?>
                <div class="alert" style="background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2;">
                <i class="fas fa-exclamation-triangle"></i>
                    <span><strong>Error!</strong>. Please ensure all required data are  checked.</span>
                    <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
         <?php endif; ?>
              



         <?php if (isset($_GET['upload']) && $_GET['upload'] == 'success'): ?>
                    <div class="alert alert-success">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span><strong>Material Published!</strong> Your students can now see this in their "<?php echo $_SESSION['module_name']; ?>" module.</span>
                    <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
         <?php endif; ?>


        <?php if (isset($_GET['upload']) && $_GET['upload'] == 'error'): ?>
                    <div class="alert" style="background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><strong>Error!</strong> There was a problem uploading the material. Please ensure all required fields are filled and try again.</span>
                    <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
         <?php endif; ?>



         <?php if (isset($_GET['delete']) && $_GET['delete'] == 'success'): ?>
                    <div class="alert" style="background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2;">
                    <i class="fas fa-trash"></i>
                    <span><strong>Deleted!</strong> The course material has been removed.</span>
                    <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
         <?php endif; ?>

         <?php if (isset($_GET['error']) && $_GET['error'] == 'unauthorized'): ?>
                    <div class="alert" style="background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2;">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><strong>Unauthorized!</strong> You do not have permission to perform this action.</span>
                    <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
                    </div>
        <?php endif; ?>

        <?php if (isset($_GET["upload"]) && $_GET["upload"] == 'upload_success'): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><strong>Upload Successful!</strong> The official schedule has been updated.</span>
                <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
            </div>
        <?php endif; ?>


        <?php if (isset($_GET["edit"]) && $_GET["edit"] == 'success'): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><strong>Edit Successful!</strong> The <?php echo $_SESSION['course_title']; ?>  material has been updated</span>
                <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
            </div>
        <?php endif; ?>

         <?php if (isset($_GET["edit"]) && $_GET["edit"] == 'error'): ?>
            <div class="alert" style="background: #ffebee; color: #d32f2f; border: 1px solid #ffcdd2;">
                <i class="fas fa-exclamation-triangle"></i>
                    <span><strong>Error!</strong> There was a problem updating <?php echo $_SESSION['course_title'];?> material.</span>
                <button class="close-alert" onclick="this.parentElement.style.display='none';">&times;</button>
            </div>
        <?php endif; ?>




                    

<!-- starting with the dashboard page -->
        <?php if ($page == 'Dashboard'): ?>
            
            <header class="top-bar">
                <div>
                    <h1>Welcome back, <?php echo explode(' ', $_SESSION['username'])[0]; ?>! 👋</h1>
                    <p class="subtitle">Here is what's happening with your classes today.</p>
                </div>
                <span class="date"><i class="far fa-calendar"></i> <?php echo (date('Y')-1)."/".date('Y'); ?></span>
            </header>

            <section class="stats">
                <div class="card">
                    <div class="icon-box blue"><i class="fas fa-users"></i></div>
                    <div>
                        <h3>
                            <?php
                            $query1 = "SELECT count(*) as total FROM student_registry";
                            $stmt = $pdo->query($query1);
                            $res = $stmt->fetch();
                            echo $res['total'];
                            ?>
                        </h3>
                        <p>Students</p>
                    </div>
                </div>
                </section>

            <div class="middle">
    <div class="box schedule-box">
        <div class="box-header">
            <h3><i class="fas fa-calendar-day"></i> Today's Schedule</h3>
            <a href="index_prof_dashb.php?page=Schedule" class="btn-text">View Full</a>
        </div>
        
</div>
        <?php else: ?>
            <div class="dynamic-content">
                <?php
                
                switch ($page) {
    case 'Schedule':
        include '../includes/includes--prof/schedule_prof.inc.php';
        break;
    case 'My Courses/Assignments':
        include '../includes/includes--prof/courses and assignements/courses_assignement.inc.php';
        break;
    case 'My Students':
        include '../includes/includes--prof/My students/my_students.inc.php';
        break;
    case 'Profile':
        include '../includes/profile/profil--(prof)/profile_prof.inc.php';
        break;
    case 'UpdateProfile':
        include '../includes/profile/profil--(prof)/UpdateProfile_prof.inc.php';
        break;
    case 'AddScore':
        include '../includes/includes--prof/My students/add_score.inc.php';
        break;
    case 'AdminSchedule':
        include '../includes/admin/manage_schedules.inc.php';
        break;
    case 'Students Submissions':
        include '../includes\includes--prof\My students\students_submissions.php';
        break;
    case'edit_materiel':
        include '../includes\includes--prof\courses and assignements\edit_materiel.inc.php';
    
                }
                ?>
            </div>
        <?php endif; ?>
    </main>












</div>
</body>
</html>