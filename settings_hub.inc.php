<div class="settings-container">
    <div class="settings-nav">
        <button class="tab-link active" onclick="openSettings(event, 'view-profile')">
            <i class="fas fa-user-circle"></i> Mon Profil
        </button>
        <button class="tab-link" onclick="openSettings(event, 'appearance')">
            <i class="fas fa-magic"></i> Apparence & Langue
        </button>
    </div>

    <div id="view-profile" class="tab-content" style="display: block;">
        <?php include 'profile/profile_prof.inc.php'; // Reuse your existing profile view ?>
    </div>

    <div id="appearance" class="tab-content" style="display: none;">
        <div class="profile-card">
            <h3 class="section-title">Préférences du site</h3>
            
            <div class="info-group">
    <label class="info-label"><i class="fas fa-language"></i> Langue du site</label>
    <select id="langSelect" class="settings-input" onchange="changeLanguage(this.value)">
        <option value="fr" <?php echo ($lang == 'fr') ? 'selected' : ''; ?>>Français</option>
        <option value="en" <?php echo ($lang == 'en') ? 'selected' : ''; ?>>English</option>
    </select>
</div>



            <div class="info-group">
                <span class="info-label"><i class="fas fa-adjust"></i> Éclairage</span>
                <div class="theme-switch-wrapper">
                    <button class="theme-btn" id="setLight"><i class="fas fa-sun"></i> Clair</button>
                    <button class="theme-btn" id="setDark"><i class="fas fa-moon"></i> Sombre</button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openSettings(evt, tabName) {
    var i, tabcontent, tablinks;
    tabcontent = document.getElementsByClassName("tab-content");
    for (i = 0; i < tabcontent.length; i++) {
        tabcontent[i].style.display = "none";
    }
    tablinks = document.getElementsByClassName("tab-link");
    for (i = 0; i < tablinks.length; i++) {
        tablinks[i].className = tablinks[i].className.replace(" active", "");
    }
    document.getElementById(tabName).style.display = "block";
    evt.currentTarget.className += " active";
}
function changeLanguage(val) {
    // Reloads the current page with the new language parameter
    const urlParams = new URLSearchParams(window.location.search);
    urlParams.set('lang', val);
    window.location.search = urlParams.toString();
}
</script>