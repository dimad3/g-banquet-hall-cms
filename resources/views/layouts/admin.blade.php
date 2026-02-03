<!DOCTYPE html>
<html lang="en">

<head>
    @include('partials._head')
    <style>

    </style>
</head>

<body>
    @include('partials._adminModals')
    <div class="wrapper" id="wrapper">

        <div class="container-fluid" style="padding-right: 0px; padding-left: 0px; ">
            <div class="row">
                <div class="col-sm-12">
                    @include('partials._navAdmin')
                    @include('partials._flash')
                    @yield('content')
                </div>
            </div>
        </div>

        <div class="push" id="push"></div>
    </div>
    <!-- INCLUDE JAVASCRIPT BLOCK -->
    @include('partials._javascript')
    {{-- YIELD SCRIPTS --}}
    <script src="https://unpkg.com/scrollreveal/dist/scrollreveal.min.js"></script>
    <script type="text/javascript">
        $(function() {
            console.log("Document loaded!");
            //SCROLL REVEAL
            window.sr = ScrollReveal({
                reset: true
            });
            sr.reveal('.scrollReveal1', {
                duration: 1000,
                scale: 0.3
            });
            sr.reveal('.scrollReveal2', {
                duration: 1500,
                scale: 0.7
            });
        });
    </script>
    @yield('scripts')
    <script></script>
</body>

</html>
