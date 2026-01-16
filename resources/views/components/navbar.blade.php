<header>
    <nav class="navbar navbar-expand-lg navbar-light bg-white ps-lg-5 sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('assets/image/logo.jpg') }}" alt="" width="120" height="24"
                    class="d-inline-block align-text-top">
            </a>
        </div>
        <div class="container-fluid">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavDropdown">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" aria-current="page" href="/tentang">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/struktur">Struktur Organisasi</a>
                    </li>
                    {{-- <li class="nav-item">
                        <a class="nav-link" href="/news">News</a>
                    </li> --}}
                    <li class="nav-item">
                        <a class="nav-link" href="/struktur#visi">Visi Misi</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/galeri">Galeri</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>