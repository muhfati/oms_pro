<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title>eOpsEnter | eOpsEnter</title>
  <link rel="icon" type="image/ico" href="{{asset('assets/img/logotab.png')}}" />

  <link href="{{asset('assets/vendors/fontawesome-free/css/all.min.css')}}" rel="stylesheet" type="text/css">
  <link href="{{asset('assets/css/fonts.css')}}" rel="stylesheet">

  <link href="{{asset('assets/css/sb-admin-2.min.css')}}" rel="stylesheet">

</head>

<body style="background-image: url({{asset('assets/img/login-pattern.jpg')}}); background-repeat: no-repeat; background-position: center; background-size: cover; display: flex; align-items: center; min-height: 100vh;">
  <div class="container">
    <div class="row justify-content-center">

      <div class="col-xl-10 col-lg-12 col-md-9 mx-auto"> 

        <div class="card o-hidden border-0 shadow-lg my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-6">
                <div class="p-5">
                  <div class="text-center">
                    <h1 class="h4 text-gray-900 mb-4">Welcome Back !</h1>
                    
                  </div>
                  <form class="user" action="{{ route('login') }}" method="POST">
                      @csrf

                      <div class="form-group">
                        <input type="text"  name="email" class="form-control form-control-user @error('email') is-invalid @enderror" id="email" aria-describedby="emailHelp"
                        onclick="this.style.color='black'; this.style.borderColor='#0088ff';" onblur="this.style.borderColor='lightgray';"
                        required />
                        @error('email')
                          <span class="invalid-feedback col-sm-12" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                        @enderror
                      </div>
                      
                      <div class="form-group position-relative">
                        <input type="password" name="password"
                              class="form-control form-control-user @error('password') is-invalid @enderror"
                              id="exampleInputPassword" required />

                        <i class="toggle-password fa fa-eye-slash"
                          style="position: absolute; top: 50%; right: 15px; transform: translateY(-50%); cursor: pointer;"
                          data-target="#exampleInputPassword"></i>
                      </div>
                      @error('password')
                          <span class="invalid-feedback col-sm-12" role="alert">
                              <strong>{{ $message }}</strong>
                          </span>
                      @enderror
                    <div class="form-group">
                      <div class="custom-control custom-checkbox small">
                        <input type="checkbox" class="custom-control-input" id="customCheck">
                        <label class="custom-control-label" for="customCheck">Remember Me</label>
                      </div>
                    </div>
                    <input type="submit" class="btn btn-primary btn-user btn-block" value="Login" name="save" style="background-color: #015dc4;" />
                  </form>
                  <hr>
                  <div class="text-center">
                    </div>
                </div>
              </div>
              <div class="col-lg-6 d-none d-lg-block">
                <img src="{{asset('assets/img/logo.jpg')}}" alt="" width="380px" style="margin-top:20% !important;" />
                <b><p style="padding-top:13%;padding-right:5%;margin-top: -76%">.</p></b>
              </div>
            </div>
          </div>
          <footer class="sticky-footer" style="background-color: #015dc4;" >
              <div class="container my-auto">
                <div class="copyright text-center my-auto">
                <span style="color: white;"> &copy; {{date('Y')}}</span>
                <strong style="font-family: 'Playfair Display', serif; color:white;"><span>eOpsEntre</span></strong>.<span style="color: white;"> All Rights Reserved | Designed by</span>  <strong style="font-family: 'Playfair Display', serif; color:black;"><a style="color:white" href="https://www.haminass.com/">Haminass Group Limited</a></strong>
                </div>
              </div>
      </footer>
        </div>
      </div>
    </div>
  
  </div>

  <script src="{{asset('assets/vendors/jquery/jquery.min.js')}}"></script>
  <script src="{{asset('assets/vendors/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

  <script src="{{asset('assets/vendors/jquery-easing/jquery.easing.min.js')}}"></script>

  <script src="{{asset('assets/js/sb-admin-2.min.js')}}"></script>
 <script>
  document.addEventListener("DOMContentLoaded", function () {
    const toggleIcons = document.querySelectorAll('.toggle-password');

    toggleIcons.forEach(icon => {
      icon.addEventListener('click', function () {
        const input = document.querySelector(this.dataset.target);
        if (input.type === 'password') {
          input.type = 'text';
          this.classList.remove('fa-eye-slash');
          this.classList.add('fa-eye');
        } else {
          input.type = 'password';
          this.classList.remove('fa-eye');
          this.classList.add('fa-eye-slash');
        }
      });
    });
  });
  
  window.history.forward();
  function noBack() {
      window.history.forward();
  }

  $(document).ready(function() {
      $('body').on('contextmenu', function(e) {
          e.preventDefault();
      });
  });
</script>
</body>

</html>