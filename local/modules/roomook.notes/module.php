<?php
use Bitrix\Main\Loader;

class roomook_notes extends CModule
{
    public $MODULE_ID = 'roomook.notes';
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME = 'Roomook: Notes API';
    public $MODULE_DESCRIPTION = 'Mini notes service: REST API + D7 ORM table.';
    public $PARTNER_NAME = 'Roomook Test';
    public $PARTNER_URI = '';

    public function __construct()
    {
        $arModuleVersion = [];
        include(__DIR__.'/install/version.php');
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
    }

    public function DoInstall()
    {
        global $APPLICATION;
        if (!Loader::includeModule('main'))
        {
            $APPLICATION->ThrowException('Main module not found');
            return false;
        }

        $this->InstallDB();
        RegisterModule($this->MODULE_ID);

        return true;
    }

    public function DoUninstall()
    {
        $this->UnInstallDB();
        UnRegisterModule($this->MODULE_ID);
        return true;
    }

    public function InstallDB()
    {
        global $DB;
        $DB->RunSQLBatch(__DIR__.'/install/db/mysql/install.sql');
    }

    public function UnInstallDB()
    {
        global $DB;
        $DB->RunSQLBatch(__DIR__.'/install/db/mysql/uninstall.sql');
    }
}
