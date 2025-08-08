<?php
$conexion = new mysqli('34.130.151.63', 'admin1', 'XuT789nyH', 'farmacia');
$medicamento = $conexion->query('SELECT * FROM medicamento');
?>
<html>
    <head>
        <meta charset="utf-8">
        <title>SIMIFREDS</title>
        <meta content="width=device-width, initial-scale=1.0" name="viewport">

        <!-- Favicon -->
        <link href="img/favicon.ico" rel="icon">

        <!-- Google Web Fonts -->
        <link rel="preconnect" href="https://fonts.gstatic.com">
        <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">  

        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

        <!-- Libraries Stylesheet -->
        <link href="lib/animate/animate.min.css" rel="stylesheet">
        <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">

        <!-- Customized Bootstrap Stylesheet -->
        <link href="css/style.css" rel="stylesheet">
    </head>
    <body>
        <!-- Topbar Start -->
        <div class="container-fluid">
            <div class="row bg-secondary py-1 px-xl-5">
                <div class="col-lg-6 d-none d-lg-block">
                    <div class="d-inline-flex align-items-center h-100">
                        <p1>Nombre</p1>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <div class="btn-group">
                            <form class="d-flex" role="search" action="salir.php" method="POST">
                                <button class="btn btn-outline-info" style="margin: 7px" type="submit">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                    <div class="d-inline-flex align-items-center d-block d-lg-none">
                        <a href="" class="btn px-0 ml-2">
                            <i class="fas fa-heart text-dark"></i>
                            <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;">0</span>
                        </a>
                        <a href="" class="btn px-0 ml-2">
                            <i class="fas fa-shopping-cart text-dark"></i>
                            <span class="badge text-dark border border-dark rounded-circle" style="padding-bottom: 2px;">0</span>
                        </a>
                    </div>
                </div>
            </div>
            <div class="row align-items-center bg-light py-3 px-xl-5 d-none d-lg-flex">
                <div class="col-lg-4">
                    <a href="" class="text-decoration-none">
                        <img width="200" src="img/logo.png" class="logo-img">
                    </a>
                </div>
            </div>        
        </div>
        <!-- Topbar End -->

        <!-- Navbar Start -->
        <div class="container-fluid bg-dark mb-30">
            <div class="row px-xl-5">
                <div class="col-lg-9">
                    <nav class="navbar navbar-expand-lg bg-dark navbar-dark py-3 py-lg-0 px-0">
                        <a href="" class="text-decoration-none d-block d-lg-none">
                            <span class="h1 text-uppercase text-dark bg-light px-2">Multi</span>
                            <span class="h1 text-uppercase text-light bg-primary px-2 ml-n1">Shop</span>
                        </a>
                        <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                            <span class="navbar-toggler-icon"></span>
                        </button>
                        <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                            <div class="navbar-nav mr-auto py-0">
                                <a class="nav-item nav-link active">Productos</a>
                                <a href="apempleados.php" class="nav-item nav-link">Apartados</a>
                            </div>
                        </div>
                    </nav>
                </div>
            </div>
        </div>
        <!-- Navbar End -->

                <!-- Cart Start -->
    <div class="container-fluid">
        <div class="row px-xl-5">
            <div class="col-lg-8 table-responsive mb-5">
                <table class="table table-light table-borderless table-hover text-center mb-0">
                    <thead class="thead-dark">
                        <tr>
                            <th>Produucto</th>
                            <th>Compuesto</th>
                            <th>Laboratorio</th>
                            <th>Stock</th>
                            <th>Reporte</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                    <?php
                        if ($medicamento->num_rows > 0) {
                            while ($row = $medicamento->fetch_assoc()) {
                                ?>
                                    <tr>
                                        <td class="align-middle"><img src="img/<?php echo $row['nombre'] . '.png'; ?>" alt="" style="width: 50px;"><?php echo $row['nombre'] ?></td>
                                        <td class="align-middle"><?php echo $row['compuesto'] ?></td>
                                        <td class="align-middle"><?php echo $row['laboratorio'] ?></td>
                                        <td class="align-middle">stock</td>
                                        <td class="align-middle"><a href="pdf.php" class="btn btn-info"><i class="fa-regular fa-file-circle-plus"></i></a></td>
                                    </tr>
                                    </tr>
                                <?php
                            }
                        }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <!-- Cart End -->