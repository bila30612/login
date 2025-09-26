<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HALAMAN FORM LOGIN</title>
    <link rel = "stylesheet" type = "text/css" href = "style.css">
</head>
<body>
    <div class="kotak_login">
        <p class="tulisan_login">Silahkan Login</p>
        <form action="cek_login.php" method="post" role="form">
            <label>Username</label>
            <input type="text" name="username" class="form_login" placeholder="Username" autocomplate="off">
            <label>Password</label>
            <input type="text" name="Password" class="form_login" placeholder="Password" autocomplate="off">
            <input type="submit" class="tombol_login" value="LOGIN">
            
        </form>
</body>
</html>