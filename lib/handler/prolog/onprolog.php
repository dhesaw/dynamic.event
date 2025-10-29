<?
namespace Dynamic\Event\Handler\Prolog;

use Dynamic\Event\Crm\Factory;

class OnProlog {
    public static function initCrmDynamicEntities()
    {
        Factory::create();
    }
}