<?php
// Note: Session is already started in index_prof_dashb.php
require_once "../config-dbh/config.session.inc.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] !== "professor") {
    header("Location:../login/index(login).php?error=unauthorized");
    exit();
}
?>

<div class="update-profile-container">
    <div class="breadcrumb-nav">
        <a href="index_prof_dashb.php?page=Profile">Profile</a> <span>&gt;</span> Modifier le profil
    </div>

    <h2 class="page-title"><?php echo htmlspecialchars($_SESSION['username']); ?></h2>
    <form action="../includes\profile\profil--(prof)\process_profile_update_prof.inc.php" method="POST" class="update-form">
        <div class="form-section">
            <h3 class="section-header"><i class="fa-solid fa-chevron-down"></i> Général</h3>
            
            <div class="form-group">
                <label>Prénom <i class="fa-solid fa-circle-exclamation required-icon"></i></label>
                <input type="text" name="firstname" value="<?php echo htmlspecialchars($_SESSION['professor_firstname']); ?>" required>
            </div>

            <div class="form-group">
                <label>Nom de famille <i class="fa-solid fa-circle-exclamation required-icon"></i></label>
                <input type="text" name="lastname" value="<?php echo htmlspecialchars($_SESSION['professor_lastname']); ?>" required>
            </div>

            <div class="form-group">
                <label>Adresse de courriel <i class="fa-solid fa-circle-exclamation required-icon"></i></label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" required>
            </div>
            
            <div class="form-group">
                <label>Ville</label>
                <input type="text" name="city" value="<?php echo htmlspecialchars($_SESSION['professor_city'] ?? 'Marrakech'); ?>">
            </div>

            <?php
            //Cette liste comprend 195 pays généralement reconnus par l'ONU, 
            //avec quelques territoires et états partiellement reconnus inclus.
         $countries = ['Afghanistan', 'Afrique du Sud', 'Albanie', 'Algérie', 'Allemagne', 'Andorre', 'Angola', 
'Antigua-et-Barbuda', 'Arabie saoudite', 'Argentine', 'Arménie', 'Australie', 'Autriche', 'Azerbaïdjan', 
'Bahamas', 'Bahreïn', 'Bangladesh', 'Barbade', 'Bélarus', 'Belgique', 'Belize', 'Bénin', 'Bhoutan', 
'Birmanie (Myanmar)', 'Bolivie', 'Bosnie-Herzégovine', 'Botswana', 'Brésil', 'Brunei', 'Bulgarie', 
'Burkina Faso', 'Burundi', 'Cambodge', 'Cameroun', 'Canada', 'Cap-Vert', 'Chili', 'Chine', 'Chypre', 
'Colombie', 'Comores', 'Congo', 'Congo (République démocratique)', 'Corée du Nord', 'Corée du Sud', 
'Costa Rica', 'Côte d\'Ivoire', 'Croatie', 'Cuba', 'Danemark', 'Djibouti', 'Dominique', 
'Égypte', 'Émirats arabes unis', 'Équateur', 'Érythrée', 'Espagne', 'Eswatini', 'Estonie', 
'États-Unis', 'Éthiopie', 'Fidji', 'Finlande', 'France', 'Gabon', 'Gambie', 'Géorgie', 'Ghana', 
'Grèce', 'Grenade', 'Guatemala', 'Guinée', 'Guinée équatoriale', 'Guinée-Bissau', 'Guyana', 
'Haïti', 'Honduras', 'Hongrie', 'Îles Cook', 'Îles Marshall', 'Îles Salomon', 'Inde', 'Indonésie', 
'Iran', 'Iraq', 'Irlande', 'Islande', 'Israël', 'Italie', 'Jamaïque', 'Japon', 'Jordanie', 
'Kazakhstan', 'Kenya', 'Kirghizistan', 'Kiribati', 'Kosovo', 'Koweït', 'Laos', 'Lesotho', 
'Lettonie', 'Liban', 'Liberia', 'Libye', 'Liechtenstein', 'Lituanie', 'Luxembourg', 
'Macédoine du Nord', 'Madagascar', 'Malaisie', 'Malawi', 'Maldives', 'Mali', 'Malte', 
'Maroc', 'Maurice', 'Mauritanie', 'Mexique', 'Micronésie', 'Moldavie', 'Monaco', 'Mongolie', 
'Monténégro', 'Mozambique', 'Namibie', 'Nauru', 'Népal', 'Nicaragua', 'Niger', 'Nigeria', 
'Niue', 'Norvège', 'Nouvelle-Zélande', 'Oman', 'Ouganda', 'Ouzbékistan', 'Pakistan', 
'Palaos', 'Palestine', 'Panama', 'Papouasie-Nouvelle-Guinée', 'Paraguay', 'Pays-Bas', 
'Pérou', 'Philippines', 'Pologne', 'Portugal', 'Qatar', 'République centrafricaine', 
'République dominicaine', 'République tchèque', 'Roumanie', 'Royaume-Uni', 'Russie', 
'Rwanda', 'Saint-Christophe-et-Niévès', 'Saint-Marin', 'Saint-Vincent-et-les-Grenadines', 
'Sainte-Lucie', 'Salvador', 'Samoa', 'Sao Tomé-et-Principe', 'Sénégal', 'Serbie', 
'Seychelles', 'Sierra Leone', 'Singapour', 'Slovaquie', 'Slovénie', 'Somalie', 'Soudan', 
'Soudan du Sud', 'Sri Lanka', 'Suède', 'Suisse', 'Suriname', 'Syrie', 'Tadjikistan', 
'Tanzanie', 'Tchad', 'Thaïlande', 'Timor oriental', 'Togo', 'Tonga', 'Trinité-et-Tobago', 
'Tunisie', 'Turkménistan', 'Turquie', 'Tuvalu', 'Ukraine', 'Uruguay', 'Vanuatu', 
'Vatican', 'Venezuela', 'Viêt Nam', 'Yémen', 'Zambie', 'Zimbabwe'];
?>

            <div class="form-group">
                <label>Choisir un pays</label>
                <select name="country">
                <option value="">Sélectionner un pays...</option>
                     <?php foreach ($countries as $code => $name): ?>
                <option value="<?php echo $name; ?>" 
                     <?php echo ($_SESSION['professor_country'] == $name) ? 'selected' : 'Maroc'; ?>>
                     <?php echo $name; ?>
                </option>
                     <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group">
    <label>Fuseau horaire</label>
    <select name="timezone">
        <?php
        $timezones = timezone_identifiers_list();
        // Provide a default if the session key is undefined
        $current_tz = $_SESSION['timezone'] ?? 'Europe/London'; 
        
        foreach ($timezones as $tz) {
            $selected = ($current_tz == $tz) ? 'selected' : '';
            echo "<option value='$tz' $selected>$tz</option>";
        }
        ?>
    </select>
</div>
        </div>


        <h3 class="section-header"><i class="fa-solid fa-chevron-down"></i> Modifier le mot de passe</h3>
    
            <div class="form-group">
               <label>Mot de passe actuel</label>
            <div class="password-wrapper">
                <input type="password" name="current_pwd" id="current_pwd" placeholder="Laissez vide pour ne pas changer" >
                <i class="fa-solid fa-eye toggle-password " onclick="togglePassword('current_pwd', this)"></i>
            </div>
            </div>

           <div class="form-group">
                <label>Nouveau mot de passe</label>
            <div class="password-wrapper">
                <input type="password" name="new_pwd" id="new_pwd">
                <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('new_pwd', this)"></i>
            </div>
            </div>

            <div class="form-group">
                <label>Confirmer le mot de passe</label>
            <div class="password-wrapper">
                <input type="password" name="confirm_pwd" id="confirm_pwd">
                <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('confirm_pwd', this)"></i>
            </div>
            </div>



        <div class="form-actions">
            <button  type="submit" name="update_profile" class="btn-save">Enregistrer le profil</button>
            <a href="index_prof_dashb.php?page=Profile" class="btn-cancel">Annuler</a>
        </div>
        <p class="required-note"><i class="fa-solid fa-circle-exclamation"></i> requis</p>
    </form>
</div>



<style>
.update-profile-container { font-family: sans-serif; background: #f8f9fa; padding: 20px; border-radius: 8px; }
.breadcrumb-nav {display: flex;justify-content: flex-end;; font-size: 0.9rem; color: #0056b3; margin-bottom: 20px; }
.page-title { margin-bottom: 30px; font-size: 1.8rem; }
.section-header { border-bottom: 1px solid #dee2e6; padding-bottom: 10px; color: #333; margin-bottom: 25px; }
.form-group { display: flex; align-items: center; margin-bottom: 15px; }
.form-group label { width: 200px; font-weight: 500; }
.form-group input, .form-group select { flex: 1; max-width: 400px; padding: 8px; border: 1px solid #ccc; border-radius: 4px; }
.required-icon { color: #d93025; font-size: 0.8rem; margin-left: 5px; }
.form-actions { margin-top: 30px; border-top: 1px solid #dee2e6; padding-top: 20px; }
.btn-save { background: #0056b3; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; }
.btn-cancel { background: #e9ecef; color: #333; padding: 10px 20px; border-radius: 4px; text-decoration: none; margin-left: 10px; }
.required-note { color: #d93025; font-size: 0.9rem; margin-top: 15px; }

    .password-wrapper {
        position: relative;
        flex: 1;
        max-width: 400px;
    }
    .password-wrapper input {
        width: 100% !important;
        padding-right: 40px !important; /* Make room for the eye */
    }
    .toggle-password {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        cursor: pointer;
        color: #666;
        transition: color 0.3s;
    }
    .toggle-password:hover {
        color: #0056b3;
    }

</style>


















                     


<!-- Password Toggle Script

Place this small script at the bottom of your UpdateProfile.inc.php file. 
It switches the input type between "password" and "text."
-->
<script>
function togglePassword(inputId, icon) {
    const passwordInput = document.getElementById(inputId);
    
    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");
    } else {
        passwordInput.type = "password";
        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");
    }
}
</script>