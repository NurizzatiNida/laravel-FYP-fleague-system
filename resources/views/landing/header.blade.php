<div class="mb-0" id="home">
    <!-- Begin::Wrapper -->
    <div class="bgi-no-repeat bgi-size-cover bgi-position-x-center bgi-position-y-top"
        style="background-image: url('{{ asset('metronic/assets/media/bg/landing.svg') }}'); min-height: 50vh; background-size: cover; background-position: center; position: relative; box-shadow: 0 6px 15px rgba(0, 0, 0, 0.4);">

        <!-- Begin::Header -->
        <div class="header py-3 px-5 d-flex justify-content-between align-items-center"
            style="position: sticky; top: 0; z-index: 999; background: rgba(255, 255, 255, 0.9); box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);">
            <!-- Logo -->
            <div class="d-flex align-items-center gap-4">
                <a href="/">
                    <img src="{{ URL::asset('metronic/assets/media/bawah1.png') }}" alt="Logo" class="h-150px">
                </a>
            </div>

            <!-- Menu Button -->
            <button class="btn btn-gradient-primary px-4" id="menuToggle"
                style="background: linear-gradient(to right, #32a852, #50d980); color: white; border-radius: 20px;">
                Menu & Sign In
            </button>
        </div>
        <!-- End::Header -->

        <!-- Begin::Sidebar Menu -->
        <div id="sidebarMenu" class="position-fixed top-0 end-0 vh-100 bg-dark text-white p-5"
            style="width: 300px; transform: translateX(100%); transition: transform 0.3s ease; z-index: 1000;">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <h4 class="text-white">Menu & Sign In</h4>
                <button class="btn btn-icon btn-light" id="menuClose" style="border-radius: 50%;">
                    <span class="material-icons">close</span>
                </button>
            </div>
            <nav class="d-flex flex-column gap-4">
                <a class="text-white fw-bold fs-5" href="#home" onclick="smoothScroll('#home')">Home</a>
                <a class="text-white fw-bold fs-5" href="#team" onclick="smoothScroll('#team')">Team</a>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ Auth::user()->role == 'player' ? route('player.home') : (Auth::user()->role == 'admin' ? route('admin.index') : route('userindex')) }}"
                            class="btn btn-primary w-100 mt-4">Home</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-success w-100 mt-4">Sign In</a>
                    @endauth
                @endif
            </nav>
        </div>
        <!-- End::Sidebar Menu -->

        <!-- Begin::Hero Section -->
        <div class="hero-section text-center text-white d-flex flex-column justify-content-center align-items-center"
            style="min-height: calc(100vh - 70px); padding-top: 70px;">
            <!-- Title -->
            <h1 class="fw-bolder mb-4" style="font-size: 3rem; line-height: 1.2;">
                Manage your Football Club<br>
                with
                <span style="background: linear-gradient(to right, #daa520, #f8e067); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                    F-LEAGUE
                </span>
            </h1>
            <!-- Subheading -->
            <p class="fs-5 mb-4" style="max-width: 700px;">
                Take charge of your football management journey with ease. Experience the game like never before!
            </p>
            <!-- Action Buttons -->
            <div class="d-flex justify-content-center gap-3">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ Auth::user()->role == 'player' ? route('player.home') : (Auth::user()->role == 'admin' ? route('admin.index') : route('userindex')) }}"
                            class="btn btn-primary btn-lg px-5 py-3">Get Started</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 py-3">Sign In</a>
                    @endauth
                @endif
            </div>
        </div>
        <!-- End::Hero Section -->
    </div>
    <!-- End::Wrapper -->
</div>

<!-- Script to Handle Menu Toggle and Smooth Scrolling -->
<script>
    document.getElementById('menuToggle').addEventListener('click', () => {
        document.getElementById('sidebarMenu').style.transform = 'translateX(0)';
    });

    document.getElementById('menuClose').addEventListener('click', () => {
        document.getElementById('sidebarMenu').style.transform = 'translateX(100%)';
    });

    function smoothScroll(target) {
        document.querySelector(target).scrollIntoView({
            behavior: 'smooth'
        });
        document.getElementById('sidebarMenu').style.transform = 'translateX(100%)';
    }
</script>
