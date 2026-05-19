<?php

declare(strict_types=1);

namespace B2BSuite\Company;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @extends EntityCollection<CompanyEntity>
 */
class CompanyCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return CompanyEntity::class;
    }
}
