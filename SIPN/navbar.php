<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Website Sekolah</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
        crossorigin="anonymous">
</head>

<body>

    <!-- Awal Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">

            <!-- Brand -->
            <a class="navbar-brand" href="index.php">
                Website Sekolah
            </a>

            <!-- Tombol Mobile -->
            <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent"
                aria-controls="navbarSupportedContent"
                aria-expanded="false"
                aria-label="Toggle navigation">

                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">

                <!-- Menu -->
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                    <!-- HOME -->
                    <li class="nav-item">
                        <a class="nav-link active"
                            aria-current="page"
                            href="index.php">
                            Home
                        </a>
                    </li>

                    <!-- LINK -->
                    <li class="nav-item">
                        <a class="nav-link" href="link.php">
                            Link
                        </a>
                    </li>

                    <!-- DROPDOWN -->
                    <li class="nav-item dropdown">

                        <a class="nav-link dropdown-toggle"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false">
                            Data
                        </a>

                        <ul class="dropdown-menu">

                            <!-- Tabel Guru -->
                            <li>
                                <a class="dropdown-item"
                                    href="tabel_guru.php">
                                    Tabel Guru
                                </a>
                            </li>

                            <!-- Tabel Siswa -->
                            <li>
                                <a class="dropdown-item"
                                    href="tabel_siswa.php">
                                    Tabel Siswa
                                </a>
                            </li>

                        </ul>
                    </li>

                </ul>

                <!-- Search -->
                <form class="d-flex" role="search">
                    <input class="form-control me-2"
                        type="search"
                        placeholder="Search"
                        aria-label="Search">

                    <button class="btn btn-outline-success"
                        type="submit">
                        Search
                    </button>
                </form>

            </div>
        </div>
    </nav>
    <!-- Akhir Navbar -->


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
        crossorigin="anonymous">
    </script>

</body>

</html>