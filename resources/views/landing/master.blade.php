<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->

<head>
    <base href="">
    <title>F-League</title>
    <link rel="shortcut icon" href="{{ asset('metronic/assets/media/head.png') }}" />
    <!--begin::Fonts-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(used by all pages)-->
    @include('global.css')
    <!--end::Global Stylesheets Bundle-->
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" style="background-image: url({{ asset('metronic/assets/media/bg/white-bg.jpg') }})"
    data-bs-spy="scroll" data-bs-target="#kt_landing_menu" data-bs-offset="200" class="bg-white position-relative">
    <!--begin::Main-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Header Section-->
        @include('landing.header')
        <!--end::Header Section-->

        <!--begin::Wrapper-->

 <!-- Supporting Committee Members -->
<section id="team" class="container my-5">
            <h2 class="text-center mb-5">Supporting Football Committee Members</h2>
            <div class="row">
                <div class="col-md-4">
                    <div class="card p-4">
                        <img src="{{ asset('metronic/assets/media/bg/user.jpg') }}" class="card-img-top mb-4">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">Football Club Treasurers</h5>
                            <p>✔ Membership payments<br>✔ Fundraising payments<br>✔ Club shop payments<br>✔ Full reporting</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4">
                        <img src="{{ asset('metronic/assets/media/bg/user.jpg') }}" class="card-img-top mb-4">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">Football Club Secretaries</h5>
                            <p>✔ Communication tools<br>✔ Fundraising platform<br>✔ Membership database<br>✔ E-commerce</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card p-4">
                        <img src="{{ asset('metronic/assets/media/bg/user.jpg') }}" class="card-img-top mb-4">
                        <div class="card-body text-center">
                            <h5 class="fw-bold">Football Club Players</h5>
                            <p>✔ Team tour fundraising<br>✔ Planning & scheduling<br>✔ Communication tools<br>✔ Camp booker</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
    <!-- Begin::Container -->
            <div class="mt-20 mb-n20 position-relative z-index-2">
            <!-- Begin::Container -->
            <div class="container-fluid">
                <!-- Begin::Highlight -->
                <div class="d-flex flex-stack flex-wrap flex-md-nowrap card-rounded shadow p-10 p-lg-14 mb-n5 mb-lg-n13"
                    style="background: linear-gradient(90deg, #20AA3E 0%, #03A588 100%);">
                    <!-- Begin::Content -->
                    <div class="my-2 me-5 text-center text-md-start">
                        <!-- Begin::Title -->
                        <h2 class="fs-2 fw-bold text-white mb-4">Be part of the club now, Speed Up Journey!</h2>
                        <!-- End::Title -->
                        <!-- Begin::Description -->
                        <p class="fs-5 text-white-75 mb-0">F-League: Your Path to Potential Management</p>
                        <!-- End::Description -->
                    </div>
                    <!-- End::Content -->
                    <!-- Begin::Link -->
                    <a href="{{ route('login') }}"
                        class="btn btn-light btn-lg px-5 py-3 shadow-sm rounded"
                        style="font-size: 1.2rem; font-weight: 600;">Register on F-League</a>
                    <!-- End::Link -->
                </div>
                <!-- End::Highlight -->
            </div>
            <!-- End::Container -->
        </div>



        <!-- Footer Section -->
        @include('landing.footer')

        <!-- Scroll to Top -->
        @include('landing.scroll2top')
    </div>

    <!-- Global Javascript -->
    @include('global.js')

    <!--begin::Javascript-->
    <!--begin::Global Javascript Bundle(used by all pages)-->
    @include('global.js')
    <!--end::Global Javascript Bundle-->
    <!--begin::Page Vendors Javascript(used by this page)-->
    <script type="text/javascript" src="{{ URL::asset('metronic/assets/plugins/custom/fslightbox/fslightbox.bundle.js') }}">
    </script>
      <script>
        const menuToggle = document.getElementById('menuToggle');
        const menuSidebar = document.getElementById('menuSidebar');
        const menuClose = document.getElementById('menuClose');

        menuToggle.addEventListener('click', () => {
            menuSidebar.classList.add('open');
        });

        menuClose.addEventListener('click', () => {
            menuSidebar.classList.remove('open');
        });

         // Smooth scroll for menu links
         document.querySelectorAll('.menu-link').forEach(link => {
            link.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({
                    behavior: 'smooth'
                });
                menuSidebar.classList.remove('open'); // Close the sidebar after navigation
            });
        });
    </script>
    <script type="text/javascript" src="{{ URL::asset('metronic/plugins/custom/typedjs/typedjs.bundle.js') }}"></script>
    <!--end::Page Vendors Javascript-->
    <!--begin::Page Custom Javascript(used by this page)-->
    <script type="text/javascript" src="{{ URL::asset('metronic/assets/js/custom/landing.js') }}"></script>
    <script type="text/javascript" src="{{ URL::asset('metronic/assets/js/custom/pages/company/pricing.js') }}"></script>
    <!--end::Page Custom Javascript-->
    <!--end::Javascript-->
</body>
<!--end::Body-->

</html>
