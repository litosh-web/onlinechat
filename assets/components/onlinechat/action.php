<?php
header("Content-type: application/json; charset=utf-8");

require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/config.core.php';
require_once MODX_CORE_PATH.'model/modx/modx.class.php';

$properties = array();

$modx = new modX();
$modx->initialize('web');
$modx->getService('error','error.modError', '', '');

$onlineChat = $modx->getService('onlineChat', 'onlineChat', $modx->getOption('onlineChat_core_path', null,
        $modx->getOption('core_path') . 'components/onlinechat/') . 'model/', $properties);

$path = MODX_CORE_PATH . 'components/onlinechat/processors/web/';

$response = $modx->runProcessor($_REQUEST['action'], $_REQUEST, array(
    'processors_path' => $path
));

$json = is_array($response->response) ? $modx->toJSON($response->response) : $response->response;

echo $json;

@session_write_close();
exit();