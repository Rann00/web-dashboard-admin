<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta http-equiv="x-ua-compatible" content="ie=edge" />
  <title>Form | Registrasi</title>
  <!-- MDB icon -->
  <link rel="icon" href="img/mdb-favicon.ico" type="image/x-icon" />
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.2/css/all.css" />
  <!-- Google Fonts Roboto -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" />
  <!-- MDB -->
  <link rel="stylesheet" href="css/bootstrap-login-form.min.css" />
</head>

<body>
  <!-- Start your project here-->
  <section class="vh" style="background-color: #508bfc;">
    <div class="container py-5 h-100">
      <div class="row d-flex justify-content-center align-items-center h-100">
        <div class="col-12 col-md-8 col-lg-6 col-xl-5">
          <div class="card shadow-2-strong" style="border-radius: 1rem;">
            <div class="card-body p-5 text-center">
  
            <img src="img/logobj.jpg" alt="logo bina jaya" width="100px">
            <h3 class="mb-2">LKP BINA JAYA</h3>
            <p class="mb-3">Registrasi Akun</p>
  
            <form action="login.php" method="POST">
                <div class="form-outline mb-4">
                    <input type="text" id="nama" name="nama" class="form-control form-control-lg" />
                    <label class="form-label" for="nama">Nama Lengkap</label>
                </div>
                
                <div class="form-outline mb-4">
                    <input type="email" id="email" name="email" class="form-control form-control-lg" />
                    <label class="form-label" for="email">Email</label>
                </div>
                
                <div class="form-outline mb-4">
                    <input type="password" id="password" name="password" class="form-control form-control-lg" />
                    <label class="form-label" for="password">Password</label>
                </div>
                
                <button class="btn btn-primary btn-lg btn-block" type="submit">Daftar</button>
            </form>

              <p class="mt-3 text-center">Sudah punya akun? <a href="index.php">Login di sini</a></p>
              <hr class="my-4">
              <p class="mt-3 text-center"> Copyright By Reni Agustina</p>
  
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!-- End your project here-->

  <!-- MDB -->
  <script type="text/javascript" src="js/mdb.min.js"></script>
  <!-- Custom scripts -->
  <script type="text/javascript"></script>
</body>

</html>