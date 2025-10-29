<?
defined('B_PROLOG_INCLUDED') || die;

use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Bitrix\Main\EventManager;

class dynamic_event extends CModule
{
    const MODULE_ID = 'dynamic.event';

    public $MODULE_ID = self::MODULE_ID;
    public $MODULE_VERSION;
    public $MODULE_VERSION_DATE;
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;

    function __construct()
    {
        $arModuleVersion = array();
        include(dirname(__FILE__) . '/version.php');
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];

        $this->MODULE_NAME = Loc::getMessage('DYNAMIC_EVENT_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('DYNAMIC_EVENT_MODULE_DESCRIPTION');

        $this->PARTNER_NAME = Loc::getMessage('DYNAMIC_EVENT_PARTNER_NAME');
        $this->PARTNER_URI = Loc::getMessage('DYNAMIC_EVENT_PARTNER_URI');
    }

    public function DoInstall()
    {   
        $this->InstallEvents();
        ModuleManager::registerModule(self::MODULE_ID);
    }

    public function DoUninstall()
    {
        $this->UnInstallEvents();
        ModuleManager::unRegisterModule(self::MODULE_ID);
    }

    public function InstallEvents()
    {
        $eventManager = \Bitrix\Main\EventManager::getInstance();
        $eventManager->registerEventHandler('main','OnProlog', 'dynamic.event', '\Dynamic\Event\Handler\Prolog\OnProlog', 'initCrmDynamicEntities');
    }

    public function UnInstallEvents()
    {
        $eventManager = \Bitrix\Main\EventManager::getInstance();
        $eventManager->unregisterEventHandler('main','OnProlog', 'dynamic.event', '\Dynamic\Event\Handler\Prolog\OnProlog', 'initCrmDynamicEntities');
    }
}