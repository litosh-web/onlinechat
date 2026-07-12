<?php
$xpdo_meta_map['onlineChatUsers']= array (
  'package' => 'onlinechat',
  'version' => '1.1',
  'table' => 'onlinechat_users',
  'extends' => 'xPDOSimpleObject',
  'tableMeta' => 
  array (
    'engine' => 'InnoDB',
  ),
  'fields' => 
  array (
    'hash' => '',
    'username' => '',
  ),
  'fieldMeta' => 
  array (
    'hash' => 
    array (
      'dbtype' => 'text',
      'phptype' => 'string',
      'null' => false,
      'default' => '',
    ),
    'username' => 
    array (
      'dbtype' => 'text',
      'phptype' => 'string',
      'null' => false,
      'default' => '',
    ),
  ),
);
