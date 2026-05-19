<?php

declare(strict_types=1);

namespace B2BSuite\Company\Aggregate\Role;

use Shopware\Core\Framework\DataAbstractionLayer\EntityCollection;

/**
 * @extends EntityCollection<RoleEntity>
 */
class RoleCollection extends EntityCollection
{
    protected function getExpectedClass(): string
    {
        return RoleEntity::class;
    }
}
