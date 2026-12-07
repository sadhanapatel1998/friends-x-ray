<?php
ob_start();
include 'includes/data.php';
include_once 'includes/seo.php';
?>






<?php
$content = ob_get_clean();
require 'layout.php';
?>