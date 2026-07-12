<?php
/** @var xPDOTransport $transport */
/** @var array $options */
/** @var modX $modx */
if ($transport->xpdo) {
    $modx =& $transport->xpdo;

    $dev = MODX_BASE_PATH . 'Extras/onlineChat/';
    /** @var xPDOCacheManager $cache */
    $cache = $modx->getCacheManager();
    if (file_exists($dev) && $cache) {
        if (!is_link($dev . 'assets/components/onlinechat')) {
            $cache->deleteTree(
                $dev . 'assets/components/onlinechat/',
                ['deleteTop' => true, 'skipDirs' => false, 'extensions' => []]
            );
            symlink(MODX_ASSETS_PATH . 'components/onlinechat/', $dev . 'assets/components/onlinechat');
        }
        if (!is_link($dev . 'core/components/onlinechat')) {
            $cache->deleteTree(
                $dev . 'core/components/onlinechat/',
                ['deleteTop' => true, 'skipDirs' => false, 'extensions' => []]
            );
            symlink(MODX_CORE_PATH . 'components/onlinechat/', $dev . 'core/components/onlinechat');
        }
    }
}

return true;