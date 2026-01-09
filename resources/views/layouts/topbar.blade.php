@php
    $user = Auth::user();

    $namaLengkap = $user?->NamaLengkap;
    $email = $user?->Email;
    $foto = $user?->Foto;

    $titleMenu = $title ?? $menu ?? '';

    $avatarURL = $foto
        ? asset('assets/foto-profil/' . $foto)
        : asset('assets/admin-page/images/default-avatar.jpg');
@endphp


<nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row shadow-sm">
    <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
            <span class="mdi mdi-chevron-double-left"></span>
        </button>

        <ul class="navbar-nav h4">
            {{ $titleMenu }}
        </ul>

        <ul class="navbar-nav navbar-nav-right">
            <li class="nav-item nav-profile dropdown d-none d-md-block">
                <a class="nav-link dropdown-toggle font-13" id="profileDropdown" href="#" data-toggle="dropdown" aria-expanded="false">
                    <div class="nav-profile-text pr-2 font-weight-normal" style="line-height: 16px;">
                        <div>{{ $namaLengkap }}</div>
                        <div>{{ $email }}</div>
                    </div>
                    <div class="nav-profile-image">
                        <div class="bg-cover rounded-circle" style="width: 40px; height:40px; background-image:url('{{ $avatarURL }}')"></div>
                    </div>
                </a>
                <div class="dropdown-menu center navbar-dropdown" aria-labelledby="profileDropdown">
                    <a class="dropdown-item" href="{{ url('auth/logout') }}">
                        <i class="fa fa-sign-out mr-3"></i> Keluar
                    </a>
                </div>
            </li>
        </ul>

        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="mdi mdi-menu"></span>
        </button>
    </div>
</nav>
