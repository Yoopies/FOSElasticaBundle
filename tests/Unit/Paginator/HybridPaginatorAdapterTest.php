<?php

/*
 * This file is part of the FOSElasticaBundle package.
 *
 * (c) FriendsOfSymfony <http://friendsofsymfony.github.com/>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace FOS\ElasticaBundleLegacy\Tests\Unit\Event;

use FOS\ElasticaBundleLegacy\Paginator\HybridPaginatorAdapter;
use Elastica\Query;
use Elastica\SearchableInterface;
use FOS\ElasticaBundleLegacy\Transformer\ElasticaToModelTransformerInterface;
use FOS\ElasticaBundleLegacy\Tests\Unit\UnitTestHelper;

class HybridPaginatorAdapterTest extends UnitTestHelper
{
    protected function mockHybridPaginatorAdapter($args)
    {
        $mock = $this
            ->getMockBuilder(HybridPaginatorAdapter::class)
            ->setConstructorArgs($args)
            ->setMethods(['getElasticaResults'])
            ->getMock();

        $resultSet = $this->mockResultSet();

        $mock
            ->expects($this->exactly(1))
            ->method('getElasticaResults')
            ->willReturn($resultSet);

        return $mock;
    }

    public function testGetResults()
    {
        $searchable = $this->mockSearchable();
        $query = new Query();
        $transformer = $this->mockElasticaToModelTransformer();

        $adapter = $this->mockHybridPaginatorAdapter([$searchable, $query, $transformer]);
        $adapter->getResults(0, 0);
    }
}
