<?

namespace Dynamic\Event\Crm;

use Bitrix\Crm\Item;
use Bitrix\Main\Result;
use Bitrix\Crm\Model\Dynamic\TypeTable;
class Dynamic
{
    public const DYNAMIC_NAME = null;
    protected $entity = null;
    public function __construct(int $entityTypeId) {
        $dynamicElement = TypeTable::getList([
            'filter' => ['=ENTITY_TYPE_ID' => $entityTypeId],
            'select' => ['ID', 'ENTITY_TYPE_ID', 'CODE', 'NAME', 'TITLE', 'TABLE_NAME'],
            'cache' => [
                'ttl' => 86400
            ]
        ])->fetchObject();

        if (!$dynamicElement) return throw new \Bitrix\Main\SystemException("Entity not found");
        
        $this->entity = $dynamicElement;
    }

    public function onBeforeAdd(Item $item): Result
    {
        $result = new Result();

        $event = new \Bitrix\Main\Event('dynamic.event', $this->entity->getName().__FUNCTION__, [
            'item' => &$item
        ]);
        $event->send();

        $errors = $this->getResultException($event);
        if (count($errors)>0) $result->addErrors($errors);

        return $result;
    }

    public function onAfterAdd(Item $item, Item $itemBeforeSave): Result
    {
        $result = new Result();
        
        $event = new \Bitrix\Main\Event('dynamic.event', $this->entity->getName().__FUNCTION__, [
            'item' => &$item,
            'itemBefore' => &$itemBeforeSave
        ]);
        $event->send();

        $errors = $this->getResultException($event);
        if (count($errors)>0) $result->addErrors($errors);

        return $result;
    }

    public function onBeforeUpdate(Item $item): Result
    {
        $result = new Result();
        
        $event = new \Bitrix\Main\Event('dynamic.event', $this->entity->getName().__FUNCTION__, [
            'item' => &$item
        ]);
        $event->send();

        $errors = $this->getResultException($event);
        if (count($errors)>0) $result->addErrors($errors);

        return $result;
    }

    public function onAfterUpdate(Item $item, Item $itemBeforeSave): Result
    {
        $result = new Result();
        
        $event = new \Bitrix\Main\Event('dynamic.event', $this->entity->getName().__FUNCTION__, [
            'item' => &$item,
            'itemBefore' => &$itemBeforeSave
        ]);
        $event->send();

        $errors = $this->getResultException($event);
        if (count($errors)>0) $result->addErrors($errors);

        return $result;
    }

    public function onBeforeDelete(Item $item): Result
    {
        $result = new Result();
        
        $event = new \Bitrix\Main\Event('dynamic.event', $this->entity->getName().__FUNCTION__, [
            'item' => &$item
        ]);
        $event->send();

        $errors = $this->getResultException($event);
        if (count($errors)>0) $result->addErrors($errors);

        return $result;
    }

    public function onAfterDelete(Item $item): Result
    {
        $result = new Result();
        
        $event = new \Bitrix\Main\Event('dynamic.event', $this->entity->getName().__FUNCTION__, [
            'item' => &$item
        ]);
        $event->send();

        $errors = $this->getResultException($event);
        if (count($errors)>0) $result->addErrors($errors);

        return $result;
    }

    protected function getResultException(\Bitrix\Main\Event $event) 
    {
        $result = [];
        foreach ($event->getResults() as $subscriber)
        {
            switch($subscriber->getType())
            {
                case \Bitrix\Main\EventResult::ERROR:
                    $errors = $subscriber->getParameters();
                    if (!$errors) $result[] = new \Bitrix\Main\Error('Dynamic handler call error');
                    else if (is_array($errors)) $result = array_merge($result, $errors);
                    else $result[] = $errors;
                break;
            }
        }
        return $result;
    }
} 