<?php
session_start();
include 'koneksi.php';

if(isset($_SESSION['login']))
{
    header("Location: index.php");
    exit;
}

$error="";

if(isset($_POST['login']))
{
    $user = mysqli_real_escape_string($koneksi,trim($_POST['user']));
    $pass = mysqli_real_escape_string($koneksi, trim($_POST['pass']));
    $cek = mysqli_query($koneksi,"SELECT * FROM user WHERE KU='$user' AND PSW='$pass'");

    if(mysqli_num_rows($cek)>0){
        $d = mysqli_fetch_assoc($cek);
        $_SESSION['login'] = true;
        $_SESSION['KU'] = $d['KU'];
        $_SESSION['NU'] = $d['NU'];
        header("Location: index.php");
        exit;
    }
    else
    {$error = "User atau Password salah";}
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login Indosoft Retail</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

<style>
body{
    background:#000000;
    height:100vh;
}

.login-box{
    width:400px;
    max-width:95%;
}

.card{
    border:none;
    border-radius:20px;
}

.logo{
    font-size:60px;
    color:#0d6efd;
}
</style>
</head>

<body>

<div class="d-flex justify-content-center align-items-center h-100">
<div class="card shadow login-box">
<div class="card-body p-4">
<div class="text-center mb-4">
    <div class="logo">
        <img src="Uploads/logo.png"
             alt="Indosoft Retail"
             class="img-fluid rounded-circle shadow"
             style="width:120px;height:120px;object-fit:cover;">
    </div>
</div>

<?php if($error!=""){ ?>

<div class="alert alert-danger">
<?= $error ?>
</div>

<?php } ?>

<form method="post">

<div class="mb-3">

<label>User</label>

<input
type="text"
name="user"
class="form-control"
required
autocomplete="username">

</div>

<div class="mb-3">

<label>Password</label>

<input
type="password"
name="pass"
class="form-control"
required
autocomplete="current-password">

</div>

<button
type="submit"
name="login"
class="btn btn-primary w-100">

<i class="fa fa-sign-in-alt"></i>

LOGIN

</button>

</form>

</div>

</div>

</div>

</body>
</html>