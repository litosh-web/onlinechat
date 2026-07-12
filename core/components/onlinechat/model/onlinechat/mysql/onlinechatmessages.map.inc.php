<?php
$xpdo_meta_map['onlineChatMessages']= array (
  'package' => 'onlinechat',
  'version' => '1.1',
  'table' => 'onlinechat_messages',
  'extends' => 'xPDOSimpleObject',
  'tableMeta' => 
  array (
    'engine' => 'InnoDB',
  ),
  'fields' => 
  array (
    'hash' => '',
    'message' => '',
    'time' => 0,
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
    'message' => 
    array (
      'dbtype' => 'text',
      'phptype' => 'string',
      'null' => false,
      'default' => '',
    ),
    'time' => 
    array (
      'dbtype' => 'int',
      'phptype' => 'integer',
      'null' => false,
      'default' => 0,
    ),
  ),
);
