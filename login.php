<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CGV - Login</title>
    <link rel="stylesheet" href="style.css">

</head>
<body>
    <div class="tengah">
        <div class="card">
        <div>
            <h1>Welcome to CGV!</h1>
        </div>
        <div>
            <form action="dashboard.php" method="post">
                <div>
                <label for="username" style="color: #ffffff;">Username</label>
                <input type="text" class="input"id="username" name="username" required placeholder="Enter your username">
                </div>
                <div>
                <label for="password" style="color: #ffffff;">Password</label>
                <input type="password" class="input" id="password" name="password" required placeholder="Enter your password"> <br>
                </div>
                <button type="submit" class="Btn">Login</button>
            </form>
        </div>
    </div>
    
        
</body>
</html>