<?php

if (!isset($_SESSION['user_id'] ) || $_SESSION['role'] != 'student') {
    header("Location:../login/index(login).php?error=unauthorized");
    die();
}


?>

<style>
    .courses-container {
        width: 100%;
        padding-top: 10px;
    }

    .courses-grid {
        display: grid;
        /* This creates the responsive columns */
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 25px;
        width: 100%;
    }

    .course-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #eff2f5;
        box-shadow: 0 4px 6px rgba(0,0,0,0.02);
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .course-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 15px rgba(0,0,0,0.05);
    }

    .card-image {
        height: 160px;
        width: 100%;
        position: relative;
        background-size: cover;
        background-position: center;
    }

    /* Badge for "CI1" as seen in your capture */
    .course-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(0, 0, 0, 0.2);
        color: white;
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
        backdrop-filter: blur(4px);
    }

    .card-content {
        padding: 20px;
    }

    .course-title {
        font-size: 14px;
        font-weight: 700;
        color: #2c3e50;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
</style>

<div class="courses-container">
    <div class="courses-grid">
        
        <div class="course-card">
            <div class="card-image" style="background-color: #0095f6; background-image: linear-gradient(45deg, #0095f6, #00d2ff);">
                <span class="course-badge">CI1</span>
            </div>
            <div class="card-content">
                <a href="index_stud_dashb.php?page=ViewModule&module=ADD">
                            <h3 class="course-title">26 - ADD</h3></a>
            </div>
        </div>

        <div class="course-card">
            <div class="card-image" style="background-color: #a1a5b7; background-image: radial-gradient(circle, #dbdfe9 10%, transparent 11%); background-size: 20px 20px;">
                <span class="course-badge">CI1</span>
            </div>
            <div class="card-content">
                <a href="index_stud_dashb.php?page=ViewModule&module=Lunix">
                            <h3 class="course-title">26 - Lunix </h3></a>
            </div>
        </div>

        <div class="course-card">
            <div class="card-image" style="background-color: #e1e3ea;">
                <span class="course-badge">CI1</span>
            </div>
            <div class="card-content">
                <a href="index_stud_dashb.php?page=ViewModule&module=Language">
                            <h3 class="course-title">26 - Language</h3></a>
            </div>
        </div>

        <div class="course-card">
            <div class="card-image" style="background-color: #4ed9da;">
                <span class="course-badge">CI1</span>
            </div>
            <div class="card-content">
                <a href="index_stud_dashb.php?page=ViewModule&module=ML">
                            <h3 class="course-title">26 -ML</h3></a>
            </div>
        </div>

        <div class="course-card">
            <div class="card-image" style="background-color: #a78bfa;">
                <span class="course-badge">CI1</span>
            </div>
            <div class="card-content">
                <a href="index_stud_dashb.php?page=ViewModule&module=PHP">
                            <h3 class="course-title">26 - PHP </h3></a>
            </div>
        </div>

        <div class="course-card">
            <div class="card-image" style="background-color: #10b981;">
                <span class="course-badge">CI1</span>
            </div>
            <div class="card-content">
                <a href="index_stud_dashb.php?page=ViewModule&module=AdvancedEXCEL">
                            <h3 class="course-title">26 - Advanced EXCEL </h3></a>
            </div>
        </div>

    </div>
</div>