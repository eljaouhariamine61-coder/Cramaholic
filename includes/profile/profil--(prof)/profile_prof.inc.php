<?php
// Note: Session is already started in index_prof_dashb.php
require_once "../config-dbh/config.session.inc.php";
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor") {
    echo "<p style='text-align:center;'>Unauthorized access. Please log in again.</p>";
    header("Location:../login/index(login).php?error=unauthorized");
    exit();
}
?>
<div class="profile-main-container">
    <div class="profile-card profile-left">
        <div class="profile-avatar-large">
            <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['username']); ?>&size=128&background=f0f2f5&color=abb2bf" alt="User Avatar">
        </div>
        <h2 class="profile-name-display"><?php echo htmlspecialchars($_SESSION['username']); ?></h2>
        <a href="index_prof_dashb.php?page=UpdateProfile"><button  class="edit-profile-btn"><i class="fa-solid fa-pen"></i> Modifier le profil</button></a>
    </div>

    <div class="profile-details-column">
        <div class="profile-card">
            <h3 class="section-title">Informations détaillées</h3>
            <div class="info-link-container">
               <a href="index_prof_dashb.php?page=UpdateProfile"   class="modify-link">Modifier le profil</a>
            </div>
            
            <div class="info-group">
                <span class="info-label">Adresse de courriel</span>
                <span class="info-value email-value"><?php echo htmlspecialchars($_SESSION['email']); ?> <small>(visible pour les autres participants au cours)</small></span>
            </div>

            <div class="info-group">
    <span class="info-label">Pays</span>
    <span class="info-value"><?php echo $_SESSION['professor_country']??'Maroc'; ?></span>
            </div>

            <div class="info-group">
    <span class="info-label">Ville</span>
    <span class="info-value"><?php echo $_SESSION['professor_city']??'Marrakech'; ?></span>
            </div>

            <div class="info-group">
                <span class="info-label">Fuseau horaire</span>
<span class="info-value"><?php echo htmlspecialchars($_SESSION['timezone'] ?? ' Europe/London'); ?></span>            </div>
        </div>

        <div class="profile-card mt-20">
            <h3 class="section-title">Informations de connexion</h3>
            <div class="info-group">
                <span class="info-label">Dernier accès au site</span>
                <span class="info-value">
                    <?php 
                        // Using the session regeneration time as a proxy for activity
                        echo date('l d F Y, H:i', $_SESSION['last_regenration']) . " (maintenant)"; 
                    ?>
                </span>
            </div>
        </div>
    </div>
</div>
 


<style>
.profile-main-container {
    display: flex;
    gap: 25px;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    color: #333;
}

.profile-card {
    background: #fff;
    border-radius: 8px;
    padding: 25px;
    border: 1px solid #e1e4e8;
    box-shadow: 0 1px 3px rgba(0,0,0,0.05);
}

.profile-left {
    flex: 1;
    text-align: center;
    max-width: 300px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

.profile-details-column {
    flex: 2;
}

.profile-avatar-large img {
    width: 150px;
    height: 150px;
    border-radius: 10px;
    margin-bottom: 15px;
}

.profile-name-display {
    font-size: 1.5rem;
    margin-bottom: 20px;
}

.edit-profile-btn {
    background: #0056b3;
    color: white;
    border: none;
    padding: 8px 20px;
    border-radius: 4px;
    cursor: pointer;
}

.section-title {
    margin: 20px 0 10px;
    font-size: 12px;
    color: #888;
}

.info-group {
    margin-bottom: 20px;
}

.info-label {
    display: block;
    font-weight: bold;
    margin-bottom: 5px;
}

.info-value {
    color: #555;
}

.email-value {
    color: #0056b3;
}

.modify-link {
    float: right;
    color: #0056b3;
    text-decoration: none;
    font-size: 0.9rem;
}

.mt-20 { margin-top: 20px; }

/* Additional styling for better appearance can be added here */






</style>