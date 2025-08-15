
        <!-- Vendor js -->
        <script src="{{asset('assets/adminAssets/js/vendor.min.js')}}"></script>

        <!-- App js -->
        <script src="{{asset('assets/adminAssets/js/app.min.js')}}"></script>
          <!-- custom dmeo js-->
        <script src="{{asset('assets/adminAssets/js/pages/fontawesome.init.js')}}"></script>
        
         <!-- Loading buttons js -->
        <script src="{{asset('assets/adminAssets/libs/ladda/spin.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/ladda/ladda.min.js')}}"></script>

        <!-- Buttons init js-->
        <script src="{{asset('assets/adminAssets/js/pages/loading-btn.init.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/select2/js/select2.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/selectize/js/selectize.min.js')}}"></script>

        <!-- chart -->
        <script src="{{asset('assets/adminAssets/js/pages/dashboard-3.init.js')}}"></script>
        <script src="{{asset('assets/adminAssets/libs/chart.js/Chart.bundle.min.js')}}"></script>
        <script src="{{asset('assets/adminAssets/js/pages/dashboard-3.init.js')}}"></script>

        
        @yield('datatable-js')
        <script type="text/javascript">
          $('.select2').each(function () {
              $(this).select2({
                  dropdownParent: $(this).parent(),
              });
          });

           $(document).ready(function() {
                $('body').on('contextmenu', function(e) {
                    e.preventDefault();
                });
            });
        </script>

        <!-- 
          nalink online first then tuangalie code za app.js zina effect gani if kama nitazilink hapa kwa ajili ya kuinstall alpine js
        -->

        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

       
        
