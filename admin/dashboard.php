<?php
// admin/dashboard.php

require_once 'session.php';
require_login();

$page_title = 'Dashboard - Admin';

include_once '../templates/header.php';

?>

<h1>Panel de Administración</h1>
<p>Bienvenido al panel de control de Frostbyte. Desde aquí podrás gestionar los clientes, cuartos fríos y configuraciones del sistema.</p>

<?php

include_once '../templates/footer.php';

?>
