<?php

class onlineChat
{
    /** @var modX $modx */
    public $modx;
    public $version = '1.0.0';
    public $delay = 5;

    /**
     * @param modX $modx
     * @param array $config
     */
    function __construct(modX &$modx, array $config = [])
    {
        $this->modx =& $modx;

        $corePath = $this->modx->getOption('onlinechat_core_path', $config, $this->modx->getOption('core_path') . 'components/onlinechat/');
        $assetsUrl = $this->modx->getOption('onlinechat_assets_url', $config, $this->modx->getOption('assets_url') . 'components/onlinechat/');
        $connectorUrl = $assetsUrl . 'connector.php';

        $this->config = array_merge([
            'color' => '#44bd32',
            'delay' => $this->delay,

            'assetsUrl' => $assetsUrl,
            'actionUrl' => $assetsUrl . 'action.php',
            'cssUrl' => $assetsUrl . 'css/',
            'jsUrl' => $assetsUrl . 'js/',
            'imagesUrl' => $assetsUrl . 'images/',
            'connectorUrl' => $connectorUrl,

            'controllersPath' => $corePath . 'controllers/',
            'corePath' => $corePath,
            'modelPath' => $corePath . 'model/',
            'chunksPath' => $corePath . 'elements/chunks/',
            'templatesPath' => $corePath . 'elements/templates/',
            'chunkSuffix' => '.chunk.tpl',
            'snippetsPath' => $corePath . 'elements/snippets/',
            'processorsPathMgr' => $corePath . 'processors/mgr/',
            'frontend_js' => '[[+assetsUrl]]js/web/default.js',
        ], $config);

        $this->modx->addPackage('onlinechat', $this->config['modelPath']);
        $this->modx->lexicon->load('onlinechat:default');

    }

    public function loadController($controller)
    {
        $classPath = $this->config['controllersPath'] . 'web/' . $controller . '.php';
        $className = $controller . 'onlineChatController';

        if (file_exists($classPath)) {
            if (!class_exists($className)) {
                $className = require_once $classPath;
            }
            if (class_exists($className)) {
                $this->controller = new $className($this, $this->config);
            } else {
                $this->modx->log(modX::LOG_LEVEL_ERROR, '[onlineChat] Could not load controller: ' . $className . ' at ' . $classPath);
            }
        } else {
            $this->modx->log(modX::LOG_LEVEL_ERROR, '[onlineChat] Could not load controller file: ' . $classPath);
        }
        return $this->controller;
    }

    public function loadJsCssWeb($objectName = 'onlineChat')
    {
        //CSS
        $this->modx->regClientCSS($this->config['cssUrl'] . 'web/default.css');

        //JS
        $this->modx->regClientScript($this->config['jsUrl'] . 'web/moment-with-locales.js');

        if ($js = trim($this->config['frontend_js'])) {
            if (preg_match('/\.js/i', $js)) {
                $this->modx->regClientScript(str_replace('[[+assetsUrl]]', $this->config['assetsUrl'], $js));
            }
        }

        $hash = $_COOKIE["onlinechat_hash"];
        $auth = isset($hash) ? true : false;
        if ($auth) {
            $user = $this->modx->getObject('onlineChatUsers', [
                'hash' => $hash
            ]);
            $username = $user->username;
        }

        $delay = $this->config['delay'];

        if ($delay == 0) {
            $delay = $this->delay;
        }

        $config = $this->modx->toJSON(array(
            'color' => $this->config['color'],
            'delay' => $delay,
            'auth' => $auth,
            'username' => $username,
            'actionUrl' => str_replace('[[+assetsUrl]]', $this->config['assetsUrl'], $this->config['actionUrl']),
        ));

        $objectName = trim($objectName);
        $this->modx->regClientScript(
            "<script type=\"text/javascript\">{$objectName}.initialize({$config});</script>", true
        );
    }

    public function loadJsCssMgr()
    {
        $this->modx->controller->addHTML("
                <script>
                    onlineChat['config'] = {$this->modx->toJSON($this->config)};
                </script>
            ");
        $this->modx->controller->addJavascript(MODX_ASSETS_URL . 'components/loginup/js/mgr/default.js');
    }

    public function loadLexicon()
    {
        $lexicons = $this->config['lexicons'];

        if ($lexicons) {
            $lexicons = explode(',', $lexicons);
            $lexicons = array_map('trim', $lexicons);
            foreach ($lexicons as $lexicon) {
                $this->modx->lexicon->load($lexicon);
            }
        }
    }

}