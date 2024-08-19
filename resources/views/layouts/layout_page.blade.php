<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - BAZNAS</title>
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.7.0/css/all.min.css" integrity="sha512-gRH0EcIcYBFkQTnbpO8k0WlsD20x5VzjhOA1Og8+ZUAhcMUCvd+APD35FJw3GzHAP3e+mP28YcDJxVr745loHw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite('resources/css/app.css')

    @stack('styles')
</head>

<body>

    <div class="w-full h-full min-h-screen flex flex-col bg-white">

        <div id="navbar-wrapper" class="w-full
            h-full
            relative
			">
            <div class="container mx-auto">

                @include('partials.navbar_content')

                <!-- Top Navbar -->
            </div>

        </div>
        <!-- Section Hero -->

        <div id="section-breadcrumb" class="w-full bg-gradient-to-r from-hijaubaznas to-kuningbaznas1">
            <div class="container mx-auto">
                <div class="mx-auto px-4 sm:px-6 lg:px-8 py-4">
                    <div class="breadcrumb text-white">
                        <ul>
                            <li class="inline-block">
                                <a href="{{ route('web.home') }}" class="inactive">Home</a>
                            </li>

                            <?php $link = "" ?>
                            @for($i = 1; $i <= count(Request::segments()); $i++)
                                @if($i < count(Request::segments()) & $i> 0)
                                <?php $link .= "/" . request()->segment($i); ?>
                                @if ($i == 1)
                                <a href="<?= $link ?>" class="inactive">/ {{ ucwords(str_replace('-',' ',request()->segment($i)))}}</a>
                                @else
                                <a href="<?= $link ?>" class="inactive">{{ ucwords(str_replace('-',' ',request()->segment($i)))}}</a>
                                @endif
                                @else
                                <a class="active">/ {{ucwords(str_replace('-',' ',request()->segment($i)))}}</a>
                                @endif
                                @endfor
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- BreadCrumb -->

        <div id="section-content" class="flex-1 w-full h-full">
            <div class="container mx-auto">
                <div class="mx-auto px-4 sm:px-6 lg:px-8 py-14">
                    @yield('content')
                </div>
            </div>
        </div>
        <!-- Content -->

        @include('partials.footer')
        <!-- Footer -->

    </div>
    <!-- Outer Wrapper -->

    @vite('resources/js/app.js')

    @stack('scripts')

</body>

</html>