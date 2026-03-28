<?php require_once 'auth.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Y2z</title>
    <!-- Use a modern, energetic font -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="background-container">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
</div>

<div class="wrapper">
    <!-- Messages Display -->
    <?php if(!empty($error)): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if(!empty($success)): ?>
        <div class="alert success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <div class="container" id="container">
        
        <!-- Sign Up Container -->
        <div class="form-container sign-up-container">
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="register">
                <h1>Create Account</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-apple"></i></a>
                    <a href="#" class="social"><i class="fab fa-google"></i></a>
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                </div>
                <span>or use your email for registration</span>
                
                <div class="input-group">
                    <i class="fas fa-user"></i>
                    <input type="text" name="name" placeholder="Full Name" required />
                </div>
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required />
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required />
                </div>
                
                <button type="submit" class="btn-primary">SIGN UP <i class="fas fa-arrow-right"></i></button>
            </form>
        </div>

        <!-- Log In Container -->
        <div class="form-container sign-in-container">
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="login">
                <h1>Sign In</h1>
                <div class="social-container">
                    <a href="#" class="social"><i class="fab fa-apple"></i></a>
                    <a href="#" class="social"><i class="fab fa-google"></i></a>
                    <a href="#" class="social"><i class="fab fa-facebook-f"></i></a>
                </div>
                <span>or use your account</span>
                
                <div class="input-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" name="email" placeholder="Email Address" required />
                </div>
                <div class="input-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="Password" required />
                </div>
                
                <a href="#" class="forgot-pass">Forgot your password?</a>
                <button type="submit" class="btn-primary">SIGN IN <i class="fas fa-arrow-right"></i></button>
                
                <!-- Display active session status if logged in -->
                <?php if(isset($_SESSION['user_id'])): ?>
                    <div class="session-info">
                        Logged in as: <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong> 
                        <br>
                        <a href="logout.php" style="color: #ccff00; margin-top: 10px; display: inline-block;">Log out</a>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <!-- Animated Overlay Panel -->
        <div class="overlay-container">
            <div class="overlay">
                <!-- Left Panel (Visible when Right Panel Active / Sign Up view) -->
                <div class="overlay-panel overlay-left">
                    <div class="gym-icon"><i class="fas fa-dumbbell"></i></div>
                    <h1>Welcome Back!</h1>
                    <p>To keep connected with your fitness goals, please login with your personal info.</p>
                    <button class="btn-ghost" id="signIn">Sign In</button>
                </div>
                <!-- Right Panel (Visible when default / Sign In view) -->
                <div class="overlay-panel overlay-right">
                    <div class="gym-icon"><i class="fas fa-bolt"></i></div>
                    <h1>Start Your Journey!</h1>
                    <p>Enter your personal details and start your transformation with us today.</p>
                    <button class="btn-ghost" id="signUp">Sign Up</button>
                </div>
            </div>
        </div>
        
    </div>
</div>

<script src="script.js"></script>

</body>
</html>
