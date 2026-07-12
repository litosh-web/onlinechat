<?php

class onlineChatMessagesAuthProcessor extends modObjectCreateProcessor
{
    public $objectType = 'onlineChatUsers';
    public $classKey = 'onlineChatUsers';

    public function beforeSet()
    {
        if (!empty($this->getProperty('email'))) {
            $this->failure('Спам проверка не пройдена');
        }

        $required = ['username'];

        foreach ($required as $require) {
            $name = trim($this->getProperty($require));

            if (empty($name)) {
                $this->modx->error->addField($require, 'Поле не заполнено');
            }
        }

        //если ошибки - вернуть
        if ($this->hasErrors()) {
            return $this->failure();
        }

        if (!isset($_COOKIE["onlinechat_hash"])) {
            $hash = $this->createHash();
            setcookie('onlinechat_hash', $hash, time() + (10 * 365 * 24 * 60 * 60), '/');
            $this->setProperty('hash', $hash);
        } else {
            return $this->failure('Hash уже есть');
        }

        $this->setProperty('time', time());

        return parent::beforeSet();
    }

    public function randomPassword()
    {
        $alphabet = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
        $pass = array(); //remember to declare $pass as an array
        $alphaLength = strlen($alphabet) - 1; //put the length -1 in cache
        for ($i = 0; $i < 8; $i++) {
            $n = rand(0, $alphaLength);
            $pass[] = $alphabet[$n];
        }
        return implode($pass); //turn the array into a string
    }

    public function createHash()
    {
        return md5($this->randomPassword());
    }
}

return 'onlineChatMessagesAuthProcessor';