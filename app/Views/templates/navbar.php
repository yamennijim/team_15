<?php $uri = service('uri')->getSegment(1); ?>

<header>
    <nav class="navbar navbar-expand-lg navbar-dark we-navbar">
        <div class="container-fluid">

            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
                <img src="<?= base_url('logo.svg') ?>" alt="WEB Entwicklung Logo" style="height:32px;">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#weNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="weNav">
                <ul class="navbar-nav ms-3">
                    <li class="nav-item">
                        <a class="nav-link <?= ($uri === 'tasks' || $uri === '') ? 'active' : '' ?>"
                           href="<?= base_url('tasks') ?>">
                            Tasks
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($uri === 'boards' || $uri === '') ? 'active' : '' ?>"
                           href="<?= base_url('boards') ?>">
                            Boards
                        </a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link <?= ($uri === 'spalten' || $uri === '') ? 'active' : '' ?>"
                           href="<?= base_url('spalten') ?>">
                            Spalten
                        </a>
                    </li>
                </ul>
            </div>

        </div>
    </nav>
</header>