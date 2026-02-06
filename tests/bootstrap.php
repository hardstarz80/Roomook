<?php
declare(strict_types=1);

$docRoot = getenv('DOCUMENT_ROOT') ?: dirname(__DIR__);
$_SERVER['DOCUMENT_ROOT'] = $docRoot;

require_once $docRoot . '/bitrix/modules/main/include/prolog_before.php';

\Bitrix\Main\Loader::includeModule('roomook.notes');
