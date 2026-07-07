<?php
require_once '../config-dbh/config.session.inc.php';
require_once 'login_view.inc.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cram</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <style>
        
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif; background-color: #fafafa; color: #262626; display: flex; flex-direction: column; min-height: 100vh; }
        .main-container { display: flex; justify-content: center; align-items: center; flex-grow: 1; padding: 30px 0; }
        .content-wrapper { display: flex; justify-content: center; align-items: center; max-width: 935px; width: 100%; }
        .image-container { display: none; height: 580px; flex-basis: 380px; margin-right: 32px; background-image: url('https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=1000&auto=format&fit=crop'); background-size: cover; background-position: center; border-radius: 8px; }
        @media (min-width: 800px) { .image-container { display: block; } }
        .form-section { width: 350px; display: flex; flex-direction: column; gap: 10px; }
        .box { background-color: #ffffff; border: 1px solid #dbdbdb; border-radius: 1px; padding: 20px 40px; text-align: center; }
        .logo-text { font-family: 'Brush Script MT', cursive; font-size: 3rem; margin: 25px 0; }
        form { display: flex; flex-direction: column; width: 100%; }
        input { background-color: #fafafa; border: 1px solid #dbdbdb; border-radius: 3px; padding: 9px 8px 7px; margin-bottom: 6px; font-size: 14px; width: 100%; }
        input:focus { border: 1px solid #a8a8a8; outline: none; }
        .login-btn { background-color: #0095f6; color: white; border: none; border-radius: 4px; padding: 7px 16px; font-weight: 600; font-size: 14px; margin-top: 8px; cursor: pointer; }
        .login-btn:hover { background-color: #1877f2; }
        .divider { display: flex; align-items: center; margin: 15px 0; color: #8e8e8e; font-weight: 600; font-size: 13px; }
        .divider::before, .divider::after { content: ""; flex: 1; height: 1px; background-color: #dbdbdb; }
        .divider::before { margin-right: 10px; } .divider::after { margin-left: 10px; }
        .forgot-password { color: #00376b; font-size: 12px; text-decoration: none; margin-top: 10px; display: block; }
        .signup-link-box p { font-size: 14px; margin: 15px 0; }
        .signup-link-box a { color: #0095f6; font-weight: 600; text-decoration: none; }
        .errors-container { width: 350px; margin: 20px auto; text-align: center; color: #ed4956; font-size: 14px; }
        .password-wrapper { position: relative; width: 100%; margin-bottom: 6px; }
        .password-wrapper input { padding-right: 40px !important; margin-bottom: 0; }
        .toggle-password { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #666; transition: color 0.3s; z-index: 10; }
        .toggle-password:hover { color: #0056b3; }
   </style>
</head>
<body>

    <main class="main-container">
        <div class="content-wrapper">
            <div class="image-container"></div>
            <div class="form-section">
                <div class="box login-box">
                    <h1 class="logo-text">Cramaholic</h1>
                    
                    <form action="login.inc.php" method="POST">
                        <input type="text" name="username" placeholder="Nom d'utilisateur">
                        
                        <div class="password-wrapper">
                            <input type="password" name="pwd" placeholder="Mot de passe">
                            <i class="fa-solid fa-eye toggle-password" onclick="togglePassword('pwd', this)"></i>
                        </div>
                        
                        <button class="login-btn">Se connecter</button>
                    </form>

                    <div class="divider">OR</div>
                    <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                </div>

                <div class="box signup-link-box">
                    <p>Vous n'avez pas de compte ? <a href="../signup/index(signup).php">Inscrivez-Vous</a></p>
                </div>
                
                 <div class="errors-container">
                    <?php check_login_errors(); ?>
                </div>
            </div>
        </div>
    </main>

    <script>
        function togglePassword(name, icon) {
            const input = document.querySelector('input[name="' + name + '"]');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace("fa-eye", "fa-eye-slash");
            } else {
                input.type = "password";
                icon.classList.replace("fa-eye-slash", "fa-eye");
            }
        }
    </script>
</body>
</html>