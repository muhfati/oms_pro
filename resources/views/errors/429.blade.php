<!DOCTYPE html>
<html lang="en" data-layout="horizontal" data-topbar-color="dark">
<head>
    <meta charset="utf-8" />
    <title>eOpsEnter | Change Password</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
    <meta content="Coderthemes" name="author" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('includes.style')
    <style>
        :root {
            --primary-color: #015dc4;
            --secondary-color: #0be40b;
            --text-color-light: #6c757d;
            --border-color: #dee2e6;
            --background-light: #f8f9fa;
            --white: #ffffff;
            --dark-gray: #343a40;
            --red: red;
            --green: #28a745;
        }

        body {
            background-color: var(--background-light);
            font-family: 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            margin: 0;
            padding: 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        #wrapper {
            display: flex;
            flex-direction: column;
            flex: 1; /* Allows wrapper to take up available space */
        }
        .content-page {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 20px; /* Add padding for smaller screens */
            box-sizing: border-box; /* Include padding in element's total width and height */
        }
        .logo-box {
            padding: 10px 0;
            text-align: center;
        }
        .logo-box img {
            max-height: 50px;
            width: auto;
        }
        .navbar-custom {
            background-color: #fff;
            padding: 10px 20px;
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
            width: 100%; /* Ensure navbar spans full width */
            box-sizing: border-box;
        }
        .navbar-custom .logo-light img {
            max-width: 80px;
            max-height: 40px;
            object-fit: contain;
        }
        .button-toggle-menu {
            background: none;
            border: none;
            color: var(--white);
            font-size: 24px;
            cursor: pointer;
            padding: 0 10px;
        }
        .content {
            width: 100%;
            max-width: 600px;
            margin: auto;
            padding: 20px;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
            border-radius: 8px;
            background-color: var(--white);
            border: 1px solid var(--border-color);
            box-sizing: border-box; /* Include padding in element's total width and height */
        }
        .form-container-header {
            color: var(--primary-color);
            font-size: 1.6rem;
            font-weight: 600;
            margin-bottom: 20px;
            text-align: center;
        }
        .input-group {
            position: relative;
            display: flex; /* Use flexbox for input group */
            align-items: stretch; /* Stretch items to fill height */
            width: 100%;
        }
        .input-group .form-control {
            flex: 1 1 auto; /* Allow form control to grow and shrink */
            border-right: 1px solid var(--border-color);
            padding-right: 40px;
            height: calc(1.5em + .75rem + 2px);
            box-shadow: none; /* Remove focus shadow for consistency */
        }
        .input-group-text {
            background-color: #e9ecef;
            border: 1px solid var(--border-color);
            border-left: none;
            cursor: pointer;
            padding: .375rem .75rem;
            border-top-right-radius: .25rem;
            border-bottom-right-radius: .25rem;
            display: flex; /* Use flexbox for centering content */
            align-items: center; /* Vertically center icon */
            justify-content: center; /* Horizontally center icon */
        }
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(1, 93, 196, 0.25); /* Subtle focus ring */
        }
        .toggle-password {
            /* No need for absolute positioning here if input-group-text is used as the container for the icon */
            /* The flexbox properties on input-group-text will center the icon */
            color: var(--text-color-light);
            display: block; /* Ensure icon behaves as a block for centering */
        }
        .error {
            color: var(--red);
            font-size: 0.875em;
            margin-top: 5px;
            display: block;
        }
        .password-requirements {
            font-size: 0.875em;
            color: var(--text-color-light);
            margin-top: 10px;
            padding-left: 0; /* Remove default padding from ul */
            text-align: left;
        }
        .password-requirements li {
            list-style-type: none;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
        }
        .password-requirements li.valid {
            color: var(--green);
            text-decoration: line-through;
        }
        .password-requirements li.invalid {
            color: var(--red);
            text-decoration: none;
        }
        .password-requirements li i {
            margin-right: 8px;
            font-size: 1.1em;
            width: 16px;
            text-align: center;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #004d9c;
            border-color: #004d9c;
        }
        .btn-success {
            background-color: var(--secondary-color);
            border-color: var(--secondary-color);
            transition: all 0.3s ease;
        }
        .btn-success:hover {
            background-color: #0aab0a;
            border-color: #0aab0a;
        }
        footer {
            background: var(--dark-gray);
            color: var(--white);
            padding: 15px 0;
            text-align: center;
            margin-top: auto;
            width: 100%;
            box-sizing: border-box;
        }
        footer a {
            color: var(--secondary-color);
            text-decoration: none;
        }
        footer a:hover {
            text-decoration: underline;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .content {
                padding: 15px; /* More padding for mobile */
                margin: 10px; /* Some margin to prevent sticking to edges */
            }
            .form-container-header {
                font-size: 1.4rem;
            }
            .d-flex.justify-content-between.align-items-center {
                flex-direction: column;
                gap: 15px;
            }
            .d-flex.justify-content-between.align-items-center .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .content-page {
                padding: 10px;
            }
            .content {
                padding: 15px;
            }
            .form-container-header {
                font-size: 1.2rem;
            }
        }
    </style>
    <script type="text/javascript">
        history.pushState(null, null, '');
        window.addEventListener('popstate', function(event){
            history.pushState(null, null, '');
        });
    </script>
</head>
<body>
    <div id="wrapper">
        <div class="navbar-custom">
            <div class="topbar">
                <div class="topbar-menu d-flex align-items-center gap-1">
                    <div class="logo-box">
                        <a href="{{route('/')}}" class="logo-light">
                            <img src="{{asset('assets//adminAssets/img/logo.png')}}" alt="eOpsEnter Logo" />
                        </a>
                    </div>
                    <button class="button-toggle-menu">
                        <i class="mdi mdi-menu"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="content-page">
            <div class="content">
                <div class="container-fluid">
                    <div class="row justify-content-center">
                        <div class="col-lg-10 col-xl-8">
                            <div class="text-center">
                                <div class="modal-body p-4">
                                    <form role="form" id="changePasswordForm" enctype="multipart/form-data" method="POST" action="">
                                        <div class="form-container-header">
                                            <strong>Fill The Form To Change Your Password</strong>
                                            <strong id="errorMsg" class="d-block mt-2"></strong>
                                        </div>
                                        <hr class="mb-4">

                                        <div class="mb-3 position-relative">
                                            <label for="oldPassword" class="form-label visually-hidden">Old Password</label>
                                            <div class="input-group">
                                                <input type="password" name="oldPassword" class="form-control" id="oldPassword" placeholder="Enter Old Password">
                                                <span class="input-group-text">
                                                    <i class="toggle-password fa fa-eye" data-target="#oldPassword"></i>
                                                </span>
                                            </div>
                                            <div class="error" id="oldPasswordErr"></div>
                                            <div class="error" id="oldPasswordBackErr"></div>
                                        </div>

                                        <div class="mb-3 position-relative">
                                            <label for="newPassword" class="form-label visually-hidden">New Password</label>
                                            <div class="input-group">
                                                <input type="password" name="newPassword" class="form-control" id="newPassword" placeholder="Enter New Password">
                                                <span class="input-group-text">
                                                    <i class="toggle-password fa fa-eye" data-target="#newPassword"></i>
                                                </span>
                                            </div>
                                            <div class="error" id="newPasswordErr"></div>
                                            <div class="error" id="newPasswordBackErr"></div>
                                        </div>

                                        <div class="mb-4 position-relative">
                                            <label for="confirm" class="form-label visually-hidden">Confirm New Password</label>
                                            <div class="input-group">
                                                <input type="password" name="password_confirmation" class="form-control" id="confirm" placeholder="Confirm New Password">
                                                <span class="input-group-text">
                                                    <i class="toggle-password fa fa-eye" data-target="#confirm"></i>
                                                </span>
                                            </div>
                                            <div class="error" id="passwordConfirmationErr"></div>
                                            <div class="error" id="passwordConfirmationBackErr"></div>
                                            <ul class="password-requirements list-unstyled mt-2">
                                                <li id="req-length"><i class="fa-solid fa-circle-xmark"></i> At least 6 characters long</li>
                                                <li id="req-uppercase"><i class="fa-solid fa-circle-xmark"></i> At least one **capital letter** (A-Z)</li>
                                                <li id="req-lowercase"><i class="fa-solid fa-circle-xmark"></i> At least one **small letter** (a-z)</li>
                                                <li id="req-number"><i class="fa-solid fa-circle-xmark"></i> At least one **number** (0-9)</li>
                                                <li id="req-special"><i class="fa-solid fa-circle-xmark"></i> At least one **special character** (!@#$%^&*)</li>
                                            </ul>
                                        </div>

                                        <div class="d-flex justify-content-between align-items-center">
                                            <a href="{{route('destroySection')}}" class="btn btn-success waves-effect waves-light">
                                                Back to Previous
                                            </a>
                                            <button class="ladda-button btn btn-primary" id="changePasswordSubmit" type="submit" data-style="expand-left">
                                                <i class="fa fa-check-circle me-1"></i> Save Change
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <footer>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-6 text-md-start text-center mb-2 mb-md-0">
                        © <script>document.write(new Date().getFullYear())</script> <strong style="font-family: 'Playfair Display', serif; color:white;">eOpsEntre</strong> All Rights Reserved | Designed by <a target="_blank" href="https://www.haminass.com/">Haminass Group Limited</a>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex gap-4 align-item-center justify-content-md-end justify-content-center footer-links">
                            <a href="javascript: void(0);">FAQ</a>
                            <a href="javascript: void(0);">Help?</a>
                            <a href="javascript: void(0);">Support</a>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    @include('includes.script')
    <script type="text/javascript">
        function printError(elemId, hintMsg) {
            document.getElementById(elemId).innerHTML = hintMsg;
        }

        $.ajaxSetup({
            headers:{
                'X-CSRF-TOKEN':$('meta[name="csrf-token"]').attr('content')
            }
        });

        $(function() {
            $("i.toggle-password").click(function() {
                var $pwField = $($(this).data().target);
                this.classList.toggle("fa-eye-slash");
                var TorP = $pwField.attr('type') == 'password' ? 'text' : 'password';
                $pwField.attr('type', TorP);
            });

            $('#newPassword').on('keyup', function() {
                var password = $(this).val();

                var reqs = {
                    length: { regex: /.{6,}/, element: $('#req-length') },
                    uppercase: { regex: /[A-Z]/, element: $('#req-uppercase') },
                    lowercase: { regex: /[a-z]/, element: $('#req-lowercase') },
                    number: { regex: /[0-9]/, element: $('#req-number') },
                    special: { regex: /[!@#$%^&*]/, element: $('#req-special') }
                };

                for (var key in reqs) {
                    var req = reqs[key];
                    var isValid = req.regex.test(password);
                    req.element.toggleClass('valid', isValid).toggleClass('invalid', !isValid);
                    req.element.find('i')
                        .removeClass('fa-circle-xmark fa-circle-check')
                        .addClass(isValid ? 'fa-circle-check' : 'fa-circle-xmark');
                }
            }).trigger('keyup');

            $(document).on('focus', '#oldPassword', function(){
                printError("oldPasswordErr", "");
                printError("oldPasswordBackErr", "");
                document.getElementById("errorMsg").innerHTML = "";
            });

            $(document).on('focus', '#newPassword', function(){
                printError("newPasswordErr", "");
                printError("newPasswordBackErr", "");
                document.getElementById("errorMsg").innerHTML = "";
            });

            $(document).on('focus', '#confirm', function(){
                printError("passwordConfirmationErr", "");
                printError("passwordConfirmationBackErr", "");
                document.getElementById("errorMsg").innerHTML = "";
            });

            $(document).on('click', '#changePasswordSubmit', function(e){
                e.preventDefault();

                var oldPassword = document.getElementById("oldPassword").value;
                var newPassword = document.getElementById("newPassword").value;
                var passwordConfirmation = document.getElementById("confirm").value;

                printError("oldPasswordErr", "");
                printError("oldPasswordBackErr", "");
                printError("newPasswordErr", "");
                printError("newPasswordBackErr", "");
                printError("passwordConfirmationErr", "");
                printError("passwordConfirmationBackErr", "");
                document.getElementById("errorMsg").innerHTML = "";

                let flag1 = true;
                let flag2 = true;
                let flag3 = true;

                if(oldPassword === "") {
                    printError("oldPasswordErr", "Please enter your old password.");
                    flag1 = false;
                }

                if(newPassword === "") {
                    printError("newPasswordErr", "Please enter a new password.");
                    flag2 = false;
                } else if(newPassword.length < 6) {
                    printError("newPasswordErr", "Password must be at least 6 characters long.");
                    flag2 = false;
                } else if(!/[A-Z]/.test(newPassword)) {
                    printError("newPasswordErr", "Password must contain at least one capital letter.");
                    flag2 = false;
                } else if(!/[a-z]/.test(newPassword)) {
                    printError("newPasswordErr", "Password must contain at least one small letter.");
                    flag2 = false;
                } else if(!/\d/.test(newPassword)) {
                    printError("newPasswordErr", "Password must contain at least one number.");
                    flag2 = false;
                } else if(!/[!@#$%^&*]/.test(newPassword)) {
                    printError("newPasswordErr", "Password must contain at least one special character (!@#$%^&*).");
                    flag2 = false;
                }

                if(passwordConfirmation === "") {
                    printError("passwordConfirmationErr", "Please confirm your new password.");
                    flag3 = false;
                } else if (newPassword !== passwordConfirmation) {
                    printError("passwordConfirmationErr", "New password and confirmation do not match.");
                    flag3 = false;
                }


                if(flag1 && flag2 && flag3) {
                    let formData = new FormData($('#changePasswordForm')[0]);

                    $.ajax({
                        url: "{{ route('changePassword') }}",
                        type: "POST",
                        dataType: "json",
                        data: formData,
                        contentType:false,
                        processData:false,
                        success: function(response){
                            if(response['message'] === 'Change Password Successfuly') {
                                swal({
                                        title: "Good job!",
                                        text: "Password changed successfully!",
                                        type: "success"
                                    },function(isConfirm){
                                        if (isConfirm) {
                                            window.location.href='{{ route("home") }}';
                                        }
                                });
                            } else if(response['message'] === 'Invalid Old Password') {
                                printError("oldPasswordBackErr", "Incorrect Old Password. Please enter the correct old password.");
                            } else if(response['message'] === 'New Password and Old Password not Match') {
                                printError("newPasswordBackErr", "New Password cannot be the same as the Old Password.");
                            } else {
                                printError("errorMsg", "Password change failed. Please try again.");
                            }
                        },
                        error: function(response) {
                            if (response.responseJSON && response.responseJSON.errors) {
                                let errors = response.responseJSON.errors;
                                if (errors.oldPassword) {
                                    printError("oldPasswordBackErr", errors.oldPassword[0]);
                                }
                                if (errors.newPassword) {
                                    printError("newPasswordBackErr", errors.newPassword[0]);
                                }
                                if (errors.password_confirmation) {
                                    printError("passwordConfirmationBackErr", errors.password_confirmation[0]);
                                }
                            } else {
                                printError("errorMsg", "An unexpected error occurred. Please try again.");
                            }
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>