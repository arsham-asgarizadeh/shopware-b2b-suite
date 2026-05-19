<?php

declare(strict_types=1);

namespace B2BSuite\Company;

use B2BSuite\Company\Aggregate\Employee\EmployeeDefinition;
use Shopware\Core\Checkout\Customer\CustomerDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\EntityDefinition;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FkField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\PrimaryKey;
use Shopware\Core\Framework\DataAbstractionLayer\Field\Flag\Required;
use Shopware\Core\Framework\DataAbstractionLayer\Field\FloatField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\IdField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\OneToManyAssociationField;
use Shopware\Core\Framework\DataAbstractionLayer\Field\StringField;
use Shopware\Core\Framework\DataAbstractionLayer\FieldCollection;
use Shopware\Core\System\Currency\CurrencyDefinition;

class CompanyDefinition extends EntityDefinition
{
    public const ENTITY_NAME = 'b2b_company';

    public function getEntityName(): string
    {
        return self::ENTITY_NAME;
    }

    public function getEntityClass(): string
    {
        return CompanyEntity::class;
    }

    public function getCollectionClass(): string
    {
        return CompanyCollection::class;
    }

    protected function defineFields(): FieldCollection
    {
        return new FieldCollection([
            (new IdField('id', 'id'))->addFlags(new PrimaryKey(), new Required()),
            (new StringField('name', 'name', 255))->addFlags(new Required()),
            new StringField('registration_number', 'registrationNumber', 100),
            new StringField('vat_id', 'vatId', 50),
            (new StringField('status', 'status', 20))->addFlags(new Required()),
            new FloatField('credit_limit', 'creditLimit'),
            new FkField('currency_id', 'currencyId', CurrencyDefinition::class),
            new FkField('customer_id', 'customerId', CustomerDefinition::class),
            new OneToManyAssociationField('employees', EmployeeDefinition::class, 'company_id'),
        ]);
    }
}
