<?

// Загрузка пространства Eatonline
require_once __DIR__ . '/classes/AutoLoader.php';

// Регистрация автозагрузки
\spl_autoload_register('\Eatonline\AutoLoader::autoLoad');

include_once sprintf('include/config/%s', CEnvironment::getConfigInitializerFileNameForSite(SITE_ID));

?>