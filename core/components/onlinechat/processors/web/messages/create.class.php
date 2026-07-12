<?php

class onlineChatMessagesCreateProcessor extends modObjectCreateProcessor
{
    public $objectType = 'onlineChatMessages';
    public $classKey = 'onlineChatMessages';


    /**
     * @return bool
     */
    public function beforeSet()
    {
        $required = ['message'];

        foreach ($required as $require) {
            $name = trim($this->getProperty($require));

            if (empty($name)) {
                $this->modx->error->addField($require, 'Поле не заполнено');
            }
        }

        if (isset($_COOKIE["onlinechat_hash"])) {
            $hash = $_COOKIE["onlinechat_hash"];
            $this->setProperty('hash', $hash);
        }
        else {
            return $this->failure('hash отсутствует');
        }

        $this->setProperty('time', time());

        return parent::beforeSet();
    }

}

return 'onlineChatMessagesCreateProcessor';