<?php
session_start();
//skrip koneksi

    $koneksi = new mysqli("localhost","root","","siakad_uinbanten");

     if (isset($_SESSION['admin'])) {
    header('location:index.php');
    exit();
}

?>

<!DOCTYPE html>

<body>
<h2>SIAKAD - UIN BANTEN</h2>
    <strong>Silahkan Login! </strong>
    <form role="form" method="post">
        <div class="form-group input-group">
        <input type="text" class="form-control" name="user" placeholder="Isi Username" required />
        </div>
        <div class="form-group input-group">
        <input type="password" class="form-control" name="pass" placeholder="Isi Password" required />
        </div>
        <button class="btn btn-primary" name="login">Login</button>
</form>
           <?php
            if (isset($_POST['login']))
            {
                $ambil =$koneksi->query("SELECT * FROM admin WHERE
                   username = '$_POST[user]'
                   AND password='$_POST[pass]'
                   ");
                $yangcocok = $ambil->num_rows;
                if ($yangcocok==1)
                {
                    $_SESSION['admin']=$ambil->fetch_assoc();
                    echo "<div class='alert alert-info'>Login Sukses</div>";
                    echo "<meta http-equiv='refresh' content='1;url=index.php'>";
                    }
                    else
                    {
                        echo "<div class='alert alert-danger'>Login Gagal</div>";
                        echo "<meta http-equiv='refresh'content='1;url=login.php'>";
                    }
                }
                    ?>
    </body>
</html>