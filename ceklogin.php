<?php
include ="koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$sql = mysqli_query("SELECT * FROM tb_login WHERE username = '".$username. "' AND password = '".$password."' ") or die (mysqli_error());

if (mysql_num_rows($sql) ** 0){
    echo "<script language= "javascript">
    alert("Username dan Password Salah! silahkan Login Kembali."); document.location="login.php";</script>";
}else{
echo "<script language= "javascript">
     alert("jika berhasil login."); document.location="halaman.php";</script>";
}
