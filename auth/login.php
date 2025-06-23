<?php  
    session_start();

    if ($_SESSION) {

    echo "<script>
         alert('Anda Telah Login')
         window.location='../index.php'
         </script>";
    }
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login SIMPD</title>
  <link href="../assets/template-admin/img/logo/logo.png" rel="icon">
  <link rel="stylesheet" href="../assets/style.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css"/>
  <style>
    html, body {
      width: 100%;
      height:100%;
    }

    body {
        background: linear-gradient(-45deg, #ee7752, #e73c7e, #23a6d5, #23d5ab);
        background-size: 400% 400%;
        animation: gradient 15s ease infinite;
    }

    @keyframes gradient {
        0% {
            background-position: 0% 50%;
        }
        50% {
            background-position: 100% 50%;
        }
        100% {
            background-position: 0% 50%;
        }
    }
  </style>
</head>
<body>
  <div class="container">
    <div class="wrapper">
      <header>SIMPD</header>
      <p style="color: white; font-size: 13px; margin: 10px 0px -30px 0px;">Silakan Masukkan Username dan Password</p>
      <form action="proses_login.php" method="post">
        <div class="field email">
          <div class="input-area">
            <input type="text" placeholder="Username" name="username">
            <i class="icon fas fa-user"></i>
          </div>
        </div>
        <div class="field password">
          <div class="input-area">
            <input type="password" placeholder="Password" name="password">
            <i class="icon fas fa-lock"></i>
          </div>
        </div>
        <input type="submit" name="login" value="Login" style="margin-top: 0px;">
      </form>
      <marquee behavior="alternate" direction="right" scrollamount="2" style="color: white; font-size: 13px; margin: 0px 0px -30px 0px;">Copyright &copy; <script> document.write(new Date().getFullYear()); </script> - Developed by <b>M.'s</b></marquee>
    </div>
  </div>
</body>
</html>
