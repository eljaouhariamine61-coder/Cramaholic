<?php 
require_once '../config-dbh/config.session.inc.php';
require_once 'signup_view.inc.php';
?>  

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cramaholic - Inscription</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #fafafa;
            color: #262626;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* Container to center everything */
        .main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            padding: 30px 0;
        }

        .content-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            max-width: 935px;
            width: 100%;
        }

        
        /* Right Side: Form Sections */
        .form-section {
            width: 350px;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        /* The White Boxes */
        .box {
            background-color: #ffffff;
            border: 1px solid #dbdbdb;
            border-radius: 1px;
            padding: 20px 40px;
            text-align: center;
        }

        .logo-text {
            font-family: 'Brush Script MT', cursive;
            font-size: 2.5rem;
            margin: 20px 0;
        }

        .instruction-text {
            color: #8e8e8e;
            font-weight: 600;
            font-size: 17px;
            margin-bottom: 20px;
        }

        /* Input Styling */
        input {
            width: 100%;
            background-color: #fafafa;
            border: 1px solid #dbdbdb;
            border-radius: 3px;
            padding: 9px 8px 7px;
            margin-bottom: 6px;
            font-size: 14px;
        }

        input:focus {
            border: 1px solid #a8a8a8;
            outline: none;
        }

        /* Button Styling */
        .signup-btn {
            width: 100%;
            background-color: #0095f6;
            color: white;
            border: none;
            border-radius: 4px;
            padding: 7px 16px;
            font-weight: 600;
            font-size: 14px;
            margin: 10px 0;
            cursor: pointer;
        }

        .signup-btn:hover {
            background-color: #1877f2;
        }

        /* Link Box Styling */
        .link-box p {
            font-size: 14px;
        }

        .link-box a {
            color: #0095f6;
            font-weight: 600;
            text-decoration: none;
        }

        .errors-container {
            color: #ed4956;
            font-size: 14px;
            margin-top: 15px;
        }

        /*   hide/reveal password   */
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
</head>
<body>

    <main class="main-container">
        <div class="content-wrapper">
            
           
            <div class="form-section">
                
                <div class="box">
                    <h1 class="logo-text">Cramaholic</h1>
                    <p class="instruction-text">Inscrivez-vous pour accéder vos notes .</p>
                    
                    <form action="signup.inc.php" method="POST">
                        <?php signup_inputs(); ?>
                        <button class="signup-btn">S'inscrire</button>
                    </form>

                    <div class="errors-container">
                        <?php check_signup_errors(); ?>
                    </div>
                </div>

                <div class="box link-box">
                    <p>Vous avez un compte ? <a href="../login/index(login).php">Connectez-vous</a></p>
                </div>

            </div>
        </div>
    </main>
    

</body>
</html>

















