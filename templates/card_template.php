<?php
// templates/card_template.php

/**
 * @param string $title El tÃ­tulo de la card (ej. 'EQUIPO 1')
 * @param string $temperature La temperatura a mostrar (ej. '22.5')
 * @param string $last_update La fecha de la Ãºltima actualizaciÃ³n
 * @param string $color El color de fondo para el Ã¡rea de la temperatura (ej. '#A9D08E')
 */
?>

<div class="card card-report h-100 smart-widget-header text-center">
    <div class="card-header card-header-icon card-report-header text-center">
        <span class="text-card-temperature text-center"><?php echo htmlspecialchars($title ?? 'Sin TÃ­tulo'); ?></span>
    </div>
    <div class="card-body card-body-temperature">
        <!-- Temperatura -->
        <div class="row card-temperature text-center" style="background-color: <?php echo htmlspecialchars($color ?? '#cccfd4'); ?>;">
            <div class="col-12">
                <span class="text-temperature">
                    Temperatura Â°C
                </span>
                <div class="body-temperature">
                    <?php echo htmlspecialchars($temperature ?? 'N/A'); ?><span class="degrees">Â°C</span>
                </div>
            </div>
        </div>

        <!-- Fecha -->
        <div class="row card-date">
            <div class="col-10">
                <b><?php echo htmlspecialchars($last_update ?? 'Nunca'); ?></b>
                <p class="card-text">Ãšltima actualizaciÃ³n</p>
            </div>
        </div>
    </div>
</div>
