<!DOCTYPE html>
<html lang="en">
    @include('layout.head')

    <body id="page-top">

        <div id="wrapper">

            @include('layout.sidebar')

            <div id="content-wrapper" class="d-flex flex-column">
                <div id="content">

                    <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                        <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                            <i class="fa fa-bars"></i>
                        </button>
                        <span class="ml-3 h5 text-gray-800">@yield('title', 'Admin Panel')</span>
                    </nav>

                    <div class="container-fluid">
                        @yield('content')
                    </div>

                </div>

                @include('layout.footer')
            </div>

        </div>

    </body>
</html>