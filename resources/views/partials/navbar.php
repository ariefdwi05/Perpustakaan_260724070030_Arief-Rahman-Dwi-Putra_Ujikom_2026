<nav class="app-header navbar navbar-expand bg-body">

<div class="container-fluid">


    <!-- LEFT -->

    <ul class="navbar-nav">


        <!-- TOGGLE SIDEBAR -->

        <li class="nav-item">

            <a
                class="nav-link"
                data-lte-toggle="sidebar"
                href="#"
                role="button"
            >

                <i class="bi bi-list"></i>

            </a>

        </li>


        <!-- HOME -->

        <!-- <li class="nav-item d-none d-md-block">

            <a
                href="dashboard.php"
                class="nav-link"
            >

                <i class="bi bi-grid-1x2 me-1"></i>

                Home

            </a>

        </li> -->


        <!-- DOKUMENTASI -->

        <!-- <li class="nav-item d-none d-md-block">

            <a
                href="#"
                class="nav-link"
            >

                <i class="bi bi-book me-1"></i>

                Dokumentasi

            </a>

        </li> -->


    </ul>


    <!-- RIGHT -->

    <ul class="navbar-nav ms-auto">


        <!-- SEARCH -->

        <!-- <li class="nav-item">

            <button
                type="button"
                class="btn btn-sm border rounded-pill m-2"
                onclick="alert('Fitur pencarian segera tersedia')"
            >

                <i class="bi bi-search"></i>

                <span class="d-none d-lg-inline">

                    Search...

                </span>

            </button>

        </li> -->


        <!-- NOTIFICATION -->

        <!-- <li class="nav-item dropdown">

            <a
                class="nav-link"
                href="#"
                data-bs-toggle="dropdown"
            >

                <i class="bi bi-bell"></i>

            </a>


            <div class="dropdown-menu dropdown-menu-end">

                <span class="dropdown-item-text">

                    Tidak ada notifikasi

                </span>

            </div>

        </li> -->


        <!-- FULLSCREEN -->

        <li class="nav-item">

            <a
                class="nav-link"
                href="#"
                data-lte-toggle="fullscreen"
            >

                <i class="bi bi-arrows-fullscreen"></i>

            </a>

        </li>


        <!-- USER -->

        <li class="nav-item dropdown">

            <a
                class="nav-link dropdown-toggle"
                href="#"
                data-bs-toggle="dropdown"
            >

                <i class="bi bi-person-circle me-1"></i>

                <?= htmlspecialchars($namaUser); ?>

            </a>


            <ul class="dropdown-menu dropdown-menu-end">


                <!-- USER INFO -->

                <li>

                    <div class="dropdown-item-text">

                        <strong>

                            <?= htmlspecialchars($namaUser); ?>

                        </strong>

                        <br>

                        <small class="text-muted">

                            <?= htmlspecialchars($username); ?>

                        </small>

                    </div>

                </li>


                <li>

                    <hr class="dropdown-divider">

                </li>


                <!-- PROFIL -->

                <li>

                    <a
                        href="#"
                        class="dropdown-item"
                    >

                        <i class="bi bi-person me-2"></i>

                        Profil

                    </a>

                </li>


                <!-- LOGOUT -->

                <li>

                    <a
                        href="logout.php"
                        class="dropdown-item"
                    >

                        <i class="bi bi-box-arrow-right me-2"></i>

                        Logout

                    </a>

                </li>


            </ul>

        </li>


    </ul>

</div>

</nav>
