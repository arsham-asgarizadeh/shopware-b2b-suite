<?php

declare(strict_types=1);

namespace B2BSuite\Company\Aggregate\Employee;

use B2BSuite\Company\Aggregate\Role\RoleDefinition;
use B2BSuite\Company\CompanyDefinition;
use Shopware\Core\Checkout\Customer\CustomerDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\BoolField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;

class EmployeeDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'b2b_employee';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return EmployeeEntity::class;
    }

    public function getCollectionClass(): string
    {
        return EmployeeCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required()),
            (new FkField('company_id', 'companyId', CompanyDefinition::class))->addFlags(new Required()),
            (new FkField('customer_id', 'customerId', CustomerDefinition::class))->addFlags(new Required()),
            new FkField('role_id', 'roleId', RoleDefinition::class),
            new BoolField('is_admin', 'isAdmin'),
            new ManyToOneAssociationField('company', 'company_id', CompanyDefinition::class, 'id', false),
            new ManyToOneAssociationField('role', 'role_id', RoleDefinition::class, 'id', false),
        ]);
    }
}
