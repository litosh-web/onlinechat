<?php
require_once $modx->getOption('onlinechat_core_path', null, $modx->getOption('core_path') . 'components/onlinechat/') . 'model/onlinechat.class.php';
$onlineChat = new onlineChat($modx, $scriptProperties);
if (!is_object($onlineChat) || !($onlineChat instanceof onlineChat)) return '';

$onlineChat->loadJsCssWeb();

$controller = $onlineChat->loadController('onlineChat');

$output = $controller->run($scriptProperties);
return $output;