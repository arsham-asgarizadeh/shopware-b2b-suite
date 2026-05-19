<?php

declare(strict_types=1);

namespace B2BSuite;

use Doctrine\DBAL\Connection;
use Shopware\Core\Framework\Plugin;
use Shopware\Core\Framework\Plugin\Context\ActivateContext;
use Shopware\Core\Framework\Plugin\Context\DeactivateContext;
use Shopware\Core\Framework\Plugin\Context\InstallContext;
use Shopware\Core\Framework\Plugin\Context\UninstallContext;
use Shopware\Core\Framework\Plugin\Context\UpdateContext;

final class B2BSuite extends Plugin
{
    public function install(InstallContext $installContext): void
    {
        parent::install($installContext);
    }

    public function update(UpdateContext $updateContext): void
    {
        parent::update($updateContext);
    }

    public function activate(ActivateContext $activateContext): void
    {
    }

    public function deactivate(DeactivateContext $deactivateContext): void
    {
    }

    public function uninstall(UninstallContext $uninstallContext): void
    {
        parent::uninstall($uninstallContext);

        if ($uninstallContext->keepUserData()) {
            return;
        }

        \assert($this->container !== null);
        $connection = $this->container->get(Connection::class);
        \assert($connection instanceof Connection);

        $connection->executeStatement('DROP TABLE IF EXISTS `b2b_erp_sync_log`');
        $connection->executeStatement('DROP TABLE IF EXISTS `b2b_quote_item`');
        $connection->executeStatement('DROP TABLE IF EXISTS `b2b_quote`');
        $connection->executeStatement('DROP TABLE IF EXISTS `b2b_pricing_rule`');
        $connection->executeStatement('DROP TABLE IF EXISTS `b2b_employee`');
        $connection->executeStatement('DROP TABLE IF EXISTS `b2b_role`');
        $connection->executeStatement('DROP TABLE IF EXISTS `b2b_company`');
    }
}
