<?php
require_once "../../../config-dbh/config.session.inc.php";
require_once "../../../config-dbh/dbh.inc.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["update_profile"])) {
    // Collect General Data
    $new_email = $_POST["email"];
    $new_city = $_POST["city"];
    $new_country = $_POST["country"];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $user_id = $_SESSION["user_id"];
    $new_username = $_POST['firstname'].' ' . $_POST['lastname'];
    $fuseau_horaire = $_POST['timezone'];


    // Collect Password Data
    $current_pwd = $_POST["current_pwd"]; // Old Password
    $new_pwd = $_POST["new_pwd"];         // New Password
    $confirm_pwd = $_POST["confirm_pwd"]; // Confirmation

    try {
        // 1. First, update the General Profile Info
        $query1 = "UPDATE users SET username = :username, email = :email ,timezone = :timezone WHERE id = :id";
        $stmt1 = $pdo->prepare($query1);
        $stmt1->execute(['username' => $new_username, 'email' => $new_email, 'id' => $user_id , 'timezone' => $fuseau_horaire]);

        // 2. PASSWORD VERIFICATION LOGIC
        if (!empty($current_pwd)) {
            // Fetch the existing hashed password from the database
            $query_fetch = "SELECT pwd FROM users WHERE id = :id";
            $stmt_fetch = $pdo->prepare($query_fetch);
            $stmt_fetch->execute(['id' => $user_id]);
            $user = $stmt_fetch->fetch(PDO::FETCH_ASSOC);

            // Verify the current password matches the one in DB
            if (password_verify($current_pwd, $user['pwd'])) {
                // Check if the new password and confirmation match
                if ($new_pwd === $confirm_pwd && !empty($new_pwd)) {
                    $options = ['cost' => 12];
                    $hashedNewPwd = password_hash($new_pwd, PASSWORD_BCRYPT, $options);
                    
                    $update_pwd = "UPDATE users SET pwd = :pwd WHERE id = :id";
                    $stmt_upd = $pdo->prepare($update_pwd);
                    $stmt_upd->execute(['pwd' => $hashedNewPwd, 'id' => $user_id]);
                } else {
                    header("Location:../../../prof/index_prof_dashb.php?page=UpdateProfile&error=new_pwd_mismatch");
                    exit();
                }
            } else {
                header("Location:../../../prof/index_prof_dashb.php?page=UpdateProfile&error=wrong_current_pwd");
                exit();
            }
        }

        // 3. Update the Prof Registry
        $query2 = "UPDATE professor_registry SET fullname = :name, email = :email, last_name=:lastname ,first_name=:firstname , city = :city, country = :country  WHERE id = :reg_id";
        $stmt2 = $pdo->prepare($query2);
        $stmt2->execute([
            'name' => $new_username, 
            'email' => $new_email, 
            'city' => $new_city, 
            'country' => $new_country, 
            'lastname' => $lastname,
            'firstname' => $firstname,
            'reg_id' => $_SESSION['prof_num']
        ]);

        // 4. Update Sessions
        $_SESSION['username'] = $new_username;
        $_SESSION['email'] = $new_email;
        $_SESSION['professor_city'] = $new_city;
        $_SESSION['professor_country'] = $new_country;
        $_SESSION['professor_firstname'] = $firstname;
        $_SESSION['professor_lastname'] = $lastname;
        $_SESSION['timezone'] = $fuseau_horaire;

        header("Location:../../../prof/index_prof_dashb.php?page=Profile&update=success");
        exit();

    } catch (PDOException $e) {
        die("Update failed: " . $e->getMessage());
    }
}