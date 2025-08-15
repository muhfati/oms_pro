<!DOCTYPE html>
<html lang="en" data-layout="horizontal" data-topbar-color="dark">


<!-- Mirrored from coderthemes.com/ubold/layouts/default/layouts-horizontal.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 08 Mar 2023 23:19:00 GMT -->
    <head>
        <meta charset="utf-8" />
        <title>eOpsEnter| eOpsEnter</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta content="A fully featured admin theme which can be used to build CRM, CMS, etc." name="description" />
        <meta content="Coderthemes" name="author" />
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('includes.style')
        <script type="text/javascript">
            history.pushState(null, null, '');
            window.addEventListener('popstate', function(event){
            history.pushState(null, null, '');
            });

        </script>

    </head>

    <body>

        <!-- Begin page -->
        <div id="wrapper" >
            <!-- Start Page Content here -->
            <div class="content-page">

                <!-- ========== Topbar Start ========== -->
                <div class="navbar-custom">
                    <div class="topbar">
                        <div class="topbar-menu d-flex align-items-center gap-1">

                            <!-- Topbar Brand Logo -->
                            <div class="logo-box">
                                <!-- Brand Logo Light -->
                                <a href="{{route('/')}}" class="logo-light">
                                <   img src="{{asset('assets//adminAssets/img/logo.png')}}" alt="" width="80" height="85"/>
                                </a>
                            </div>

                            <!-- Sidebar Menu Toggle Button -->
                            <button class="button-toggle-menu">
                                <i class="mdi mdi-menu"></i>
                            </button>

                        </div>

                    </div>
                </div>
                <!-- ========== Topbar End ========== -->
                <div class="content" >
                    <!-- Start Content-->
                    <div class="container-fluid" style="border:2px solid #1880c9;margin-bottom: 5px;margin-top: 5px">

                        <div class="row justify-content-center">
                            <div class="col-lg-6 col-xl-4 mb-4">
                                <div class="error-text-box">
                                    <svg viewBox="0 0 600 200">
                                        <!-- Symbol-->
                                        <symbol id="s-text">
                                            <text text-anchor="middle" x="50%" y="50%" dy=".35em">401!</text>
                                        </symbol>
                                        <!-- Duplicate symbols-->
                                        <use class="text" xlink:href="#s-text"></use>
                                        <use class="text" xlink:href="#s-text"></use>
                                        <use class="text" xlink:href="#s-text"></use>
                                        <use class="text" xlink:href="#s-text"></use>
                                        <use class="text" xlink:href="#s-text"></use>
                                    </svg>
                                </div>
                                <div class="text-center">
                                    <h3 class="mt-0 mb-2">Whoops! Unauthorized </h3>
                                    <p class="text-muted mb-3">It's looking like you may have taken a wrong turn. Don't worry...
                                        it happens to the best of us. You might want to check your internet connection.
                                        Here's a little tip that might help you get back on track.</p>

                                    <a class="btn btn-success waves-effect waves-light" href="{{ route('logout') }}" onclick="event.preventDefault();document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                        {{ __('Back to Previous') }}</a>
                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                            @csrf
                                        </form>
                                    </a>
                                </div>
                                <!-- end row -->

                            </div> <!-- end col -->
                        </div>
                        <!-- end row -->

                    </div> <!-- container -->
                    <!-- container -->

                    <!-- Footer Start -->
                    <footer style="background: black;padding: 7px">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-6">
                                <div style="color: white"> © <script>document.write(new Date().getFullYear())</script> <strong style="font-family: 'Playfair Display', serif; color:white;">eOpsEntre</strong>  All Rights Reserved | Designed by <a style="color:white" target="_blank" href="https://www.haminass.com/">Haminass Group Limited</a></div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-none d-md-flex gap-4 align-item-center justify-content-md-end footer-links">
                                        <a href="javascript: void(0);">FAQ</a>
                                        <a href="javascript: void(0);">Help?</a>
                                        <a href="javascript: void(0);">Support</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </footer>
                    <!-- end Footer -->
                </div>
                <!-- container -->
            </div>
            <!-- content -->
        </div>
        <!-- End Page content -->


        <!-- End Modal zssf varification -->
        @include('includes.script')

    </body>
</html>
