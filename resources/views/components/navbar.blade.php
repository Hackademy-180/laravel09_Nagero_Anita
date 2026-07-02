<nav class="navbar navbar-expand-md navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}">BLOG</a>
        <img src="/media/logo2.jpg" alt="logo" class="img-fluid" style="width:40px;">
        
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item">
                    
                    <a class=" nav-link active" aria-current="page" href="#"></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('home') }}">Homepage</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Dropdown
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('articles') }}" class="btn btn-light btn-sm">>Tutti gli articoli</a></li>
                        <li><a class="dropdown-item" href="{{ route('articles.create') }}" class="btn btn-light btn-sm">>Form accessibile/NUOVO POST</a></li>
                        
                    </ul>
                </li>
                <img src="/media/LOGO.jpg" alt="logo" class="img-fluid" style="width:40px;">
                
            </ul>
            <form class="d-flex" role="search">
                <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                <button class="btn btn-outline-success" type="submit">Search</button>
                <li class="nav-item">
                </form>
            </div>
        </div>
    </nav>