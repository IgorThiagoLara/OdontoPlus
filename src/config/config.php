<?php
date_default_timezone_set('America/Sao_Paulo');
setlocale(LC_TIME, 'pt_BR.utf-8', 'portuguese');

//Pastas
define('MODEL_PATH', realpath(dirname(__FILE__) . '/../model'));
define('VIEW_PATH', realpath(dirname(__FILE__) . '/../view'));
define('CONTROLLER_PATH', realpath(dirname(__FILE__) . '/../controller'));
define('TEMPLATE_PATH', realpath(dirname(__FILE__) . '/../view/template'));

require_once(realpath(dirname(__FILE__) . '/Database.php'));
require_once(realpath(dirname(__FILE__) . '/session.php'));
require_once(realpath(dirname(__FILE__) . '/loader.php'));