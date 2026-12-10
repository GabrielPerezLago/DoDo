<?php
    if (!isset($_GET['proyect']) || $_GET['proyect'] === '')
    {
        header('Location: ?page=/');
        exit;
    }

    $proyectId = $_GET['proyect'];
?>
<section class="color-text container-fluid" id="kanvan_view" data-proyect="<?php echo $proyectId; ?>">
</section>
<script src="../modules/kanvan.module.js" type="module"></script>


