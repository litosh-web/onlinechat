<?php

class GetListOnlineChat extends modObjectGetListProcessor
{
    public $objectType = 'onlineChatMessages';
    public $classKey = 'onlineChatMessages';
    public $defaultSortField = 'id';  // поле по которому будет происходить сортировка
    public $defaultSortDirection = 'desc'; // направление для сортировки

    public function initialize() {
        $this->setProperty('limit', 30);

        return parent::initialize();
    }

    public function outputArray(array $array, $count = false)
    {
        if ($count === false) {
            $count = count($array);
        }
        $output = json_encode(array(
            'success' => true,
            'total' => $count,
            'results' => array_reverse($array)
        ));
        if ($output === false) {
            $this->modx->log(modX::LOG_LEVEL_ERROR, 'Processor failed creating output array due to JSON error ' . json_last_error());
            return json_encode(array('success' => false));
        }
        return $output;
    }

    public function prepareRow(xPDOObject $object)
    {
        $arr = $object->toArray();

        if ($arr['hash'] == $_COOKIE["onlinechat_hash"] && !empty($arr['hash'])) {
            $arr['lighting'] = true;
        }

        if ($user = $this->modx->getObject('onlineChatUsers', [
            'hash' => $arr['hash']
        ])) {
            $arr['username'] = $user->username;
        }

        unset($arr['hash']);

        return $arr;
    }

}

return 'GetListOnlineChat';