<?php
    if (!isset($_GET['proyect']) || $_GET['proyect'] === '')
    {
        header('Location: ?page=/');
        exit;
    }

    $proyectId = $_GET['proyect'];
    $proyectName = $_GET['p-name'] ?? 'Proyecto';
    $mail = $_SESSION['email'];
?>
<section class="position-relative">
    <aside class="d-flex justify-content-between align-items-center p-5">
    <h1 class="text-title italic"> <?php echo $proyectName ; ?></h1>
    <div class="d-flex justify-content-end align-items-center">
        <a class="btn-eclipse d-flex align-items-center gap-1" href="?page=/share&proyect=<?php echo $proyectId; ?>" >
            <img src="./../public/assets/icons/share.svg" width="20">
            Compartir Proyecto
        </a>
    </div>
    </aside>
    <section class="color-text container-fluid" id="kanvan_view" data-proyect="<?php echo $proyectId; ?>" data-mail="<?php echo $mail; ?>">
    </section>
    <script src="../modules/kanvan.module.js" type="module"></script>
</section>



