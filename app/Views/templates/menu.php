<header>
    <nav class="navbar navbar-expand-lg navbar-dark we-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('/') ?>">
                <img src="<?= base_url('logo.svg') ?>" alt="WEB Entwicklung Logo"
                     style="height:32px;">
            </a>


            <div class="collapse navbar-collapse show">
                <ul class="navbar-nav ms-3">
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('tasks') ?>">Tasks</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('/?page=boards') ?>">Boards</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= base_url('spalten') ?>">Spalten</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</header>