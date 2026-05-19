<?php

declare(strict_types=1);

namespace B2BSuite\Tests\Integration\Company;

use PHPUnit\Framework\TestCase;

/**
 * Integration tests require a running Shopware kernel with a real database.
 *
 * To run: APP_ENV=test ./vendor/bin/phpunit --testsuite Integration
 *
 * These tests serve as a scaffold — implement the kernel bootstrap
 * following Shopware's KernelTestBehaviour trait once the plugin is
 * installed in a full Shopware project.
 */
final class CompanyRepositoryTest extends TestCase
{
    public function testPlaceholderUntilKernelIsBootstrapped(): void
    {
        $this->markTestSkipped('Integration tests require a full Shopware kernel.');
    }
}
