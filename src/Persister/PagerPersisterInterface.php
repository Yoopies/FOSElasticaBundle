<?php
namespace FOS\ElasticaBundleLegacy\Persister;

use FOS\ElasticaBundleLegacy\Provider\PagerInterface;

interface PagerPersisterInterface
{
    /**
     * @param PagerInterface $pager
     * @param array $options
     *
     * @return void
     */
    public function insert(PagerInterface $pager, array $options = array());
}
