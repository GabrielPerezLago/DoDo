<?php
    if (!isset($_GET['proyect']) || $_GET['proyect'] === '')
    {
        header('Location: ?page=/');
        exit;
    }

    $proyectId = $_GET['proyect'];
?>
<section class="color-text row p-3 gap-2" id="kanvan_view" data-proyect="<?php echo $proyectId; ?>">
</section>
<script src="../modules/kanvan.module.js" type="module"></script>


