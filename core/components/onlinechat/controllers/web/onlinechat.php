<?php

class onlineChatonlineChatController
{

    /** @var modX $modx */
    public $modx;
    protected $scriptProperties = [];

    function __construct(onlinechat &$onlinechat, array $config = array())
    {
        $this->modx =& $onlinechat->modx;

        //$this->mc = $this->modx->getService('onlinechatchunks', 'onlinechatchunks', MODX_CORE_PATH . 'components/onlinechat/model/');
    }


    public function process()
    {
        //$color = $this->getProperty('color');
        //$this->modx->log(1, $color);

        $tplOuterName = $this->modx->getOption('tplOuter', $this->scriptProperties, 'tpl.onlinechat.Outer');
        $tplOuter = $this->modx->getChunk($tplOuterName);
        $output = $tplOuter;

        return $output;
    }

    public function run($scriptProperties)
    {
        return $this->process();
    }

    public function setProperty($key, $value)
    {
        $this->scriptProperties[$key] = $value;
    }

    public function getProperty($key)
    {
        return $this->scriptProperties[$key];
    }

}

return 'onlineChatonlineChatController';