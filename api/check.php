<?php
// Setup check for the /parentswords page. Shows only yes/no answers – never the password.
require __DIR__ . '/common.php';
$root = dirname(__DIR__);
$cfgFile = __DIR__ . '/config.php';
$cfg = is_file($cfgFile) ? (include $cfgFile) : null;
$pw = is_array($cfg) ? (string)($cfg['password'] ?? '') : '';
reply(200, [
  'ok' => true,
  'php' => PHP_VERSION,
  'phpOk' => version_compare(PHP_VERSION, '7.4', '>='),
  'configFile' => is_file($cfgFile),
  'configExample' => is_file(__DIR__ . '/config.example.php'),
  'passwordSet' => $pw !== '' && $pw !== 'change-me',
  'passwordIsDefault' => $pw === 'change-me',
  'canWriteWords' => is_writable($root . '/words.csv') || (!is_file($root . '/words.csv') && is_writable($root)),
  'canWriteData' => is_dir(DATA_DIR) ? is_writable(DATA_DIR) : is_writable($root),
]);
