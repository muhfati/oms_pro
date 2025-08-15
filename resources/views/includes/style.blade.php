        <!-- App favicon -->
        <script type = "text/javascript">
            window.history.forward();
            function noBack() {
                window.history.forward();
            }
        </script>
        <link rel="shortcut icon" href="{{asset('assets/img/logotab.png')}}">
        <script src="https://cdn.jsdelivr.net/npm/@mdi/font@7.1.96/scripts/verify.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/@mdi/font@7.1.96/css/materialdesignicons.min.css" rel="stylesheet">

        <script src="{{asset('assets/adminAssets/js/sweet-alert/sweet-alert.min.js')}}"></script>
        <link rel="stylesheet" type="text/css" href="{{asset('assets/adminAssets/js/sweet-alert/sweet-alert.css')}}">

        @yield('datatable-css')
        <link href="{{asset('assets/adminAssets/libs/select2/css/select2.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets/adminAssets/libs/selectize/css/selectize.bootstrap3.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets/adminAssets/fonts/fontawesome/css/all.css')}}" rel="stylesheet" type="text/css"/>
        <link href="{{asset('assets/adminAssets/fonts/material-design-icons/material-icon.css')}}" rel="stylesheet" type="text/css"/>
        <!-- Loading button css -->
        <link href="{{asset('assets/adminAssets/libs/ladda/ladda.min.css')}}" rel="stylesheet" type="text/css" />
        <link href="{{asset('assets/adminAssets/libs/ladda/ladda-themeless.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- Theme Config Js -->
        <script src="{{asset('assets/adminAssets/js/head.js')}}"></script>
        <!-- Bootstrap css -->
        <link href="{{asset('assets/adminAssets/css/bootstrap.min.css')}}" rel="stylesheet" type="text/css" id="app-style" />
        <!-- App css -->
        <link href="{{asset('assets/adminAssets/css/app.min.css')}}" rel="stylesheet" type="text/css" />
        <!-- Icons css -->
        <link href="{{asset('assets/adminAssets/css/icons.min.css')}}" rel="stylesheet" type="text/css" />
        <style>

        body {
            font-family: 'Poppins', sans-serif;
            font-size: 12px;
        }

        tr { 
            /* border: 1px solid black;  */
            border-bottom: 1px solid black;
        }


        #closedModal {
            background-color:#D3D3D3;
            color: black; /* Adjust text color if needed */
            border:0px;
        }
        
        
        .logoutmenu{
            display: block;
            background-color: red;
            color: white;
            margin-top: 10%;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .logoutmenu:hover{
            background-color: #c82333;
        }

        </style>


