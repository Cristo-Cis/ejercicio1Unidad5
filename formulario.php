<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>

<div class="col text-center mt-5">
    <h1 style="color: #fff; text-shadow: 2px 2px 4px #000;">
        ¿Qué elemento eres según el ciclo celestial?
    </h1>
</div>
<div class="container mt-5">
    <div class="row justify-content-center">

       
        <div class="col-md-4 mb-4">
            <div class="card elemento-card">
                <img src="media/signo.png" alt="Elemento Madera">
                <div class="card-body text-center">
                    <h4 class="card-title">Escribe tu año de nacimiento</h4>
                    <div class="d-flex justify-content-center">
                        <form action="calcular.php" method="post">
                            <input type="number" name="anio_nacimiento" placeholder="Año de nacimiento" class="form-control mb-3" required>
                            <button type="submit" class="btn btn-outline-light btn-rounded">Enviar</button>
                        </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>



<?php include 'footer.php'; ?>
