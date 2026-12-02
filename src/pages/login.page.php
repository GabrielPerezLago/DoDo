<?php
    if ($_SERVER['REQUEST_METHOD'] == 'POST')
    {
    }
?>

<section class="container d-flex flex-column justify-content-center align-items-center form-container">
    <form action="" method="post" class=" col-sm-12 col-md-8 col-lg-6 m-auto d-flex flex-column gap-3 h-75 bg-this-secondary p-4 justify-content-center align-items-center rounded-pill shadow-lg" id="login_form">
        <h2 class="h1 text-white p-1" id="form_ttl">
            Iniciar Sesión
        </h2>
        <input type="text" name="name" id="input_name" placeholder="Nombre" class="form-control p-2" style="display: none;">
        <input type="email" name="email" id="input_email" placeholder="Email" class="form-control p-2">
        <div class=" position-relative d-flex justify-content-between align-items-center w-100">
            <input type="password" name="password" id="input_password" placeholder="Contraseña" class="form-control p-2">
            <img id="password_icon" class="position-absolute end-0 start-90 px-1 pointer" src="../public/assets/icons/eye.svg" alt="view contraseña" width="30">
        </div>
        <input type="text" name="type" value="login" hidden="hidden" id="input_type">
        <input type="submit" class="btn btn-this-primary" >
        <button type="button" class="btn text-white" id="change_register">
            Registrarse
        </button>
    </form>
</section>
<script src="../modules/login.module.js"></script>