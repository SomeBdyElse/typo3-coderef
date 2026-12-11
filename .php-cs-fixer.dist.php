<?php
require_once __DIR__ . '/.Build/vendor/autoload.php';

$config = \TYPO3\CodingStandards\CsFixerConfig::create();
$config->getFinder()
    ->in(__DIR__)
    ->exclude('.Build')
;

return $config;
