<?php
namespace FOS\ElasticaBundleLegacy\Persister\Event;

use FOS\ElasticaBundleLegacy\Persister\ObjectPersisterInterface;
use FOS\ElasticaBundleLegacy\Provider\PagerInterface;

interface PersistEvent
{
    /**
     * @return PagerInterface
     */
    public function getPager();

    /**
     * @return array
     */
    public function getOptions();
    
    /**
     * @return ObjectPersisterInterface
     */
    public function getObjectPersister();
}
