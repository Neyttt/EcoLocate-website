<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>EcoLocate Admin Access</title>
  <link rel="stylesheet" href="form.css" />
</head>
<body>
    <div class="auth-container">
        <div class="form-wrapper" id="signin">
            <div style="display: flex; align-items: center;">
                <img src="images/EcoLocate Logo.png" alt="EcoLocate Logo" id="logo" />
                <h1 id="title">EcoLocate</h1>
            </div>
            <hr>
            <br>
            <h2>Admin Sign In</h2>
            <p class="subtitle">Welcome back</p>
            <form method="POST" action="signin.php">
                <input type="text" name="username" placeholder="Username" required />
                <input type="password" name="password" placeholder="Password" required />
                <button type="submit">Sign In</button>
            </form>
        </div>

        <div class="form-wrapper" id="signup" style="display:none;">
            <div style="display: flex; align-items: center;">
                <img src="images/EcoLocate Logo.png" alt="EcoLocate Logo" id="xlogo" />
                <h1 id="title">EcoLocate</h1>
            </div>
            <hr>
            <br>
            <h2>Admin Sign Up</h2>
            <p class="subtitle">Create your credentials</p>
            <form method="POST" action="signup.php">
                <input type="text" name="username" placeholder="Username" required />
                <input type="email" name="email" placeholder="Email Address" required />
                <input type="password" name="password" placeholder="Create Password" required />
                <button type="submit">Sign Up</button>
            </form>
        </div>
    </div>

  <script src="form.js"></script>
</body>
</html>

<?php
if (isset($_GET['error'])) {
  $message = match ($_GET['error']) {
    'unauthorized' => 'Access denied: Only @cvsu.edu.ph organization emails are allowed.',
    'invalid' => 'Invalid username or password. Please try again.',
    default => ''
  };
  echo "<script>alert('$message');</script>";
}
?>