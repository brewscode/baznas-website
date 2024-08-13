<aside class="sidenav bg-white navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-4 " id="sidenav-main">
    <div class="sidenav-header">
        <i class="fas fa-times p-3 cursor-pointer text-secondary opacity-5 position-absolute end-0 top-0 d-none d-xl-none" aria-hidden="true" id="iconSidenav"></i>
        <a class="navbar-brand m-0 d-flex gap-2" href="{{ route('admin.dashboard.view') }}" target="_blank">
            <img src="{{ asset('assets/img/logo-baznas-sm.png') }}" class="navbar-brand-img h-100 w-25" width="80px" height="80px" style="max-height: 2.5rem" alt="main_logo">
            <div class="d-flex flex-column justify-content-center">
                <span class="font-weight-bold text-md text-wrap">Dashboard BAZNAS</span>
                <span class="font-weight-bold text-xs text-wrap">Lampung Utara</span>
            </div>
        </a>
    </div>
    <hr class="horizontal dark mt-0">
    <div class="collapse navbar-collapse w-auto h-100" id="sidenav-collapse-main">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('admin.dashboard.view') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-tv-2 text-primary text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#manajemenUser" class="nav-link " aria-controls="manajemenUser" role="button" aria-expanded="false">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-users text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Data Pengguna</span>
                </a>
                <div class="collapse" id="manajemenUser">
                    <ul class="nav ms-4">
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ route('admin.user.view') }}">
                                <span class="sidenav-normal">Pengguna</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ route('admin.role.view') }}">
                                <span class="sidenav-normal">Role</span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="../../pages/pages/rtl-page.html">
                                <span class="sidenav-normal">Permission</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Menu Master Data -->
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#postDropdownMenu" class="nav-link " aria-controls="postDropdownMenu" role="button" aria-expanded="false">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-ungroup text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Artikel</span>
                </a>
                <div class="collapse" id="postDropdownMenu">
                    <ul class="nav ms-4">
                        <li class="nav-item">
                            <a class="nav-link " data-bs-toggle="collapse" aria-expanded="false" href="#profileExample">
                                <span class="sidenav-mini-icon"> P </span>
                                <span class="sidenav-normal"> Profile <b class="caret"></b></span>
                            </a>
                            <div class="collapse " id="profileExample">
                                <ul class="nav nav-sm flex-column">
                                    <li class="nav-item">
                                        <a class="nav-link " href="../../pages/pages/profile/overview.html">
                                            <span class="sidenav-mini-icon text-xs"> P </span>
                                            <span class="sidenav-normal"> Profile Overview </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link " href="../../pages/pages/profile/teams.html">
                                            <span class="sidenav-mini-icon text-xs"> T </span>
                                            <span class="sidenav-normal"> Teams </span>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="nav-link " href="../../pages/pages/profile/projects.html">
                                            <span class="sidenav-mini-icon text-xs"> A </span>
                                            <span class="sidenav-normal"> All Projects </span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ route('admin.category.view') }}">
                                <span class="sidenav-mini-icon"> K </span>
                                <span class="sidenav-normal"> Kategori Artikel </span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ route('admin.post.view') }}">
                                <span class="sidenav-mini-icon"> A </span>
                                <span class="sidenav-normal"> Artikel </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Menu Posting -->
            <li class="nav-item">
                <a data-bs-toggle="collapse" href="#pageDropdownMenu" class="nav-link " aria-controls="pageDropdownMenu" role="button" aria-expanded="false">
                    <div class="icon icon-shape icon-sm text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-ungroup text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Halaman</span>
                </a>
                <div class="collapse" id="pageDropdownMenu">
                    <ul class="nav ms-4">
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ route('admin.page.create') }}">
                                <span class="sidenav-mini-icon"> B </span>
                                <span class="sidenav-normal"> Buat Halaman </span>
                            </a>
                        </li>
                        <li class="nav-item ">
                            <a class="nav-link " href="{{ route('admin.page.view') }}">
                                <span class="sidenav-mini-icon"> D </span>
                                <span class="sidenav-normal"> Daftar Halaman </span>
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
            <!-- Menu Halaman -->
            <li class="nav-item">
                <a class="nav-link " href="{{ route('admin.menu.view') }}">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="fas fa-list text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Pengaturan Menu</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="../pages/rtl.html">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-world-2 text-danger text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">RTL</span>
                </a>
            </li>
            <li class="nav-item mt-3">
                <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-6">Account pages</h6>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="../pages/profile.html">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-02 text-dark text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Profile</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="../pages/sign-in.html">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-single-copy-04 text-warning text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Sign In</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " href="../pages/sign-up.html">
                    <div class="icon icon-shape icon-sm border-radius-md text-center me-2 d-flex align-items-center justify-content-center">
                        <i class="ni ni-collection text-info text-sm opacity-10"></i>
                    </div>
                    <span class="nav-link-text ms-1">Sign Up</span>
                </a>
            </li>
        </ul>
    </div>
</aside>