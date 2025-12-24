<?php
namespace FOS\ElasticaBundleLegacy\Tests\Unit\Mocks;

use Doctrine\ODM\MongoDB\DocumentRepository;

class DoctrineMongoDBCustomRepositoryMock extends DocumentRepository
{
    public function createCustomQueryBuilder() {}
}
