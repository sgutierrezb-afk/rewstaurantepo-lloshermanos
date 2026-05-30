
<?php
$scripts = ['app']; // JS global 
require 'include/funciones.php';
incluirTemplates('header');
// include 'include/templates/header.php'; 
?>

<body>
    
    <section class="hero">
        <div class="overlay"></div>
        <div class="hero-content">
            <h1>Los pollos hermanos</h1>
            <p id="secondarytext">The most loco chiken in the country!</p> 
            <button class="adm-buttons admin-btn"style="margin-left: 500px; margin-right: 500px;"><a href="<?php echo BASE_URL; ?>#menu">menu</a></button>

        </div>
    </section>
    <section class="menu container" id="menu">
        <h2>Our latest</h2>
        <div class="cards">
            <div class="card">
                <img src="assets/imagenes/img/latest1.png" alt="Food Item">
                <div class="card-body">
                    <h3>balde de poio</style></h3>
                    <p>poio fritio <span> sin meta</span> </p>
                </div>
            </div>
            <div class="card">
                <img src="assets/imagenes/img/latest2.png" alt="Food Item">
                <div class="card-body">
                    <h3>bandeja perrsonal</h3>
                    <p>a medida con menu para desppues</p>
                </div>
            </div>
            <div class="card">
                <img src="assets/imagenes/img/tudor.png" alt="Food Item">
                <div class="card-body">
                    <h3>nosotros</h3>
                    <p>un restaurante mas que familiar <span>(1485-1603) </span> aun que en transicion por problemas pasados los pollos hermanos ahora renovados (ahora sin meta) </p>
                </div>
            </div>
        </div>
    </section>
    <section class="gallery container" id="gallery">
        <h2 id="gallery_title">Gallery</h2>
        <div class="gallery-grid">
            <img src="assets/imagenes/img/imagen (1).png" alt="Gallery Image 6">
            <img src="assets/imagenes/img/imagen (2).png" alt="Gallery Image 7">
            <img src="assets/imagenes/img/imagen (3).png" alt="Gallery Image 8">
            <img src="assets/imagenes/img/imagen (4).png" alt="Gallery Image 9">
            <img src="assets/imagenes/img/imagen (5).png" alt="Gallery Image 10">
            <img src="assets/imagenes/img/imagen (6).png" alt="Gallery Image 11">
            <img src="assets/imagenes/img/imagen (7).png" alt="Gallery Image 12" id="plate12">
            <img src="assets/imagenes/img/imagen (8).png" alt="Gallery Image 13">
            <img src="assets/imagenes/img/imagen (9).png" alt="Gallery Image 14">
            <img src="assets/imagenes/img/imagen (10).png" alt="Gallery Image 15">
            <img src="assets/imagenes/img/imagen (11).png" alt="Gallery Image 16">
            <img src="assets/imagenes/img/imagen (12).png" alt="Gallery Image 17">
        </div>
    </section>
<?php include 'include/templates/footer.php'; ?>
    
<script src="js/app.js"></script>
</body>

</html>