<?php
namespace FOS\ElasticaBundleLegacy\Provider;

interface PagerProviderInterface
{
    /**
     * @param array    $options
     *
     * @return PagerInterface
     */
    public function provide(array $options = array());
}
