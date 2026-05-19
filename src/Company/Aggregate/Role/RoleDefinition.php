<?php

declare(strict_types=1);

namespace B2BSuite\Company\Aggregate\Role;

use B2BSuite\Company\CompanyDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\JsonField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\ManyToOneAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;

class RoleDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'b2b_role';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return RoleEntity::class;
    }

    public function getCollectionClass(): string
    {
        return RoleCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required()),
            (new FkField('company_id', 'companyId', CompanyDefinition::class))->addFlags(new Required()),
            (new StringField('name', 'name', 255))->addFlags(new Required()),
            (new JsonField('permissions', 'permissions'))->addFlags(new Required()),
            new ManyToOneAssociationField('company', 'company_id', CompanyDefinition::class, 'id', false),
        ]);
    }
}
