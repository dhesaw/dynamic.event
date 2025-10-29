<?
namespace Dynamic\Event\Crm;

use Bitrix\Crm\Item;
use Bitrix\Main\Loader;
use Bitrix\Main\DI;
use Bitrix\Main\Result;
use Bitrix\Crm\Service;
use Bitrix\Crm\Service\Operation;
use CCrmOwnerType;
use Exception;

class Factory
{
    protected static $dynamic = Dynamic::class;

    public static function create()
    {
        if (!Loader::includeModule('crm')) {
            return null;
        }
        $container = new class extends Service\Container {
            public function getFactory(int $entityTypeId): ?Service\Factory
            {
                $type = $this->getTypeByEntityTypeId($entityTypeId);
                if (!$type) {
                    return parent::getFactory($entityTypeId);
                }

                $factory = new class($type) extends Service\Factory\Dynamic
                {
                    public function getAddOperation(Item $item, Service\Context $context = null): Operation\Add
                    {
                        $operation = parent::getAddOperation($item, $context);
                        $operation->addAction(
                            Operation::ACTION_BEFORE_SAVE,
                            new class extends Operation\Action {
                                public function process(Item $item): Result
                                {
                                    return Factory::callHandler('onBeforeAdd', $item);
                                }
                            }
                        );
                        $operation->addAction(
                            Operation::ACTION_AFTER_SAVE,
                            new class extends Operation\Action {
                                public function process(Item $item): Result
                                {
                                    $itemBeforeSave = $this->getItemBeforeSave();
                                    return Factory::callHandler('onAfterAdd', $item, $itemBeforeSave);
                                }
                            }
                        );
                        return $operation;
                    }

                    public function getUpdateOperation(Item $item, Service\Context $context = null): Operation\Update
                    {
                        $operation = parent::getUpdateOperation($item, $context);
                        $operation->addAction(
                            Operation::ACTION_BEFORE_SAVE,
                            new class extends Operation\Action {

                                public function process(Item $item): Result
                                {
                                    return Factory::callHandler('onBeforeUpdate', $item);
                                }
                            }
                        );
                        $operation->addAction(
                            Operation::ACTION_AFTER_SAVE,
                            new class extends Operation\Action {
                                public function process(Item $item): Result
                                {
                                    $itemBeforeSave = $this->getItemBeforeSave();
                                    return Factory::callHandler('onAfterUpdate', $item, $itemBeforeSave);
                                }
                            }
                        );
                        return $operation;
                    }

                    public function getDeleteOperation(Item $item, Service\Context $context = null): Operation\Delete
                    {
                        $operation = parent::getDeleteOperation($item, $context);
                        $operation->addAction(
                            Operation::ACTION_BEFORE_SAVE,
                            new class extends Operation\Action {
                                public function process(Item $item): Result
                                {
                                    return Factory::callHandler('onBeforeDelete', $item);
                                }
                            }
                        );
                        $operation->addAction(
                            Operation::ACTION_AFTER_SAVE,
                            new class extends Operation\Action {
                                public function process(Item $item): Result
                                {
                                    return Factory::callHandler('onAfterDelete', $item);
                                }
                            }
                        );
                        return $operation;
                    }
                };

                return $factory;
            }
        };

        DI\ServiceLocator::getInstance()->addInstance('crm.service.container', $container);
    }

    public static function callHandler($eventName, Item $item, Item $itemBeforeSave = null) :Result
    {
        if (!$item->getEntityTypeId()) return new Result();

        $object = new static::$dynamic($item->getEntityTypeId());
    
        if (!method_exists($object, $eventName)) return new Result();
        
        return call_user_func_array([$object, $eventName], [$item, $itemBeforeSave]);
    }
}