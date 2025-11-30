<?php include 'header.php'; ?>
<?php include 'navbar.php'; ?>
<?php
$anio_nacimiento = $_POST['anio_nacimiento'];
$residuo = ($anio_nacimiento - 4) % 10;
$elemento = '';
if ($residuo == 0 || $residuo == 1) {
    $elemento = 'Madera';
}elseif ($residuo == 2 || $residuo == 3) {
    $elemento = 'Fuego';    
}elseif ($residuo == 4 || $residuo == 5) {
    $elemento = 'Tierra';
}elseif ($residuo == 6 || $residuo == 7) {
    $elemento = 'Metal';
}else {
    $elemento = 'Agua';
}
                        ?>
?>
<div class="col text-center mt-5">
    <h1 style="color: #fff; text-shadow: 2px 2px 4px #000;">
        ¿Qué elemento eres según el ciclo celestial?
    </h1>

</div>
<div class="container mt-5">   
    <div class="row justify-content-center">
        <div class="col-md-4 mb-4">
            <div class="card elemento-card">
                <img src="media/<?php echo strtolower($elemento)?>.png" alt="Elemento">
                <div class="card-body text-center">
                    <h4 class="card-title">Tu elemento es</h4>
                    <div class="d-flex justify-content-center">
                        <h2 style="color: #ffffffff;"><?php echo $elemento; ?></h2>
                </div>
            </div>
        </div>
    </div>
</div>
</div>
<?php include 'footer.php'; ?>