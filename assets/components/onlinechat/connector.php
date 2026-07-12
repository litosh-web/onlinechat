<?php
if (file_exists(dirname(dirname(dirname(dirname(__FILE__)))) . '/config.core.php')) {
    /** @noinspection PhpIncludeInspection */
    require_once dirname(dirname(dirname(dirname(__FILE__)))) . '/config.core.php';
} else {
    require_once dirname(dirname(dirname(dirname(dirname(__FILE__))))) . '/config.core.php';
}
/** @noinspection PhpIncludeInspection */
require_once MODX_CORE_PATH . 'config/' . MODX_CONFIG_KEY . '.inc.php';
/** @noinspection PhpIncludeInspection */
require_once MODX_CONNECTORS_PATH . 'index.php';
/** @var onlineChat $onlineChat */
$onlineChat = $modx->getService('onlineChat', 'onlineChat', MODX_CORE_PATH . 'components/onlinechat/model/');
$modx->lexicon->load('onlinechat:default');

// handle request
$corePath = $modx->getOption('onlinechat_core_path', null, $modx->getOption('core_path') . 'components/onlinechat/');
$path = $modx->getOption('processorsPathMgr', $onlineChat->config, $corePath . 'processors/mgr/');
$modx->getRequest();

/** @var modConnectorRequest $request */
$request = $modx->request;
$request->handleRequest([
    'processors_path' => $path,
    'location' => '',
]);