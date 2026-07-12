<?php

/**
 * The home manager controller for onlineChat.
 *
 */
class OnlinechatMgrHomeManagerController extends modExtraManagerController
{
    /** @var onlineChat $onlineChat */
    public $onlineChat;


    /**
     *
     */
    public function initialize()
    {
        $this->onlineChat = $this->modx->getService('onlineChat', 'onlineChat', MODX_CORE_PATH . 'components/onlinechat/model/');
        parent::initialize();
    }


    /**
     * @return array
     */
    public function getLanguageTopics()
    {
        return ['onlinechat:default'];
    }


    /**
     * @return bool
     */
    public function checkPermissions()
    {
        return true;
    }


    /**
     * @return null|string
     */
    public function getPageTitle()
    {
        return $this->modx->lexicon('onlinechat');
    }


    /**
     * @return void
     */
    public function loadCustomCssJs()
    {
        $this->addCss($this->onlineChat->config['cssUrl'] . 'mgr/main.css?ver=' . $this->onlineChat->version);
        $this->addCss($this->onlineChat->config['cssUrl'] . 'mgr/bootstrap.min.css?ver=' . $this->onlineChat->version);

        $this->addJavascript($this->onlineChat->config['jsUrl'] . 'mgr/jquery.min.js?ver=' . $this->onlineChat->version);
        $this->addJavascript($this->onlineChat->config['jsUrl'] . 'mgr/default.js?ver=' . $this->onlineChat->version);
        $this->addJavascript($this->onlineChat->config['jsUrl'] . 'mgr/bootstrap.min.js?ver=' . $this->onlineChat->version);

        $this->addHtml('<script type="text/javascript">
        onlineChat.config = ' . json_encode($this->onlineChat->config) . ';
        onlineChat.config.connector_url = "' . $this->onlineChat->config['connectorUrl'] . '";
        //Ext.onReady(function() {MODx.load({ xtype: "onlinechat-page-home"});});
        </script>
        ');
    }


    /**
     * @return string
     */
    public function getTemplateFile()
    {
        $this->content .= file_get_contents($this->onlineChat->config['controllersPath'] . 'mgr/home.tpl');

        return '';
    }
}

return 'OnlinechatMgrHomeManagerController';