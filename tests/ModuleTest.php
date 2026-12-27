<?php

declare(strict_types=1);

namespace HiTechCloud\FOSSBilling\Module\Tests;

use HiTechCloud\FOSSBilling\Testing\ModuleTestCase;

/** Shared lifecycle suite (mock HTTP) run against this module's generated Service class. */
final class ModuleTest extends ModuleTestCase
{
    protected function serviceClass(): string
    {
        return \Box\Mod\Servicehitechcloudlicenses\Service::class;
    }

    public function testModuleFilesAreGenerated(): void
    {
        $dir = dirname(__DIR__) . '/src/Servicehitechcloudlicenses';
        $manifest = json_decode((string) file_get_contents($dir . '/manifest.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame('servicehitechcloudlicenses', $manifest['id']);
        foreach (['admin/mod_servicehitechcloudlicenses_settings', 'admin/mod_servicehitechcloudlicenses_config', 'admin/mod_servicehitechcloudlicenses_manage', 'client/mod_servicehitechcloudlicenses_manage'] as $tpl) {
            $content = (string) file_get_contents($dir . '/templates/' . $tpl . '.html.twig');
            self::assertStringNotContainsString('{{GROUP}}', $content);
            self::assertStringNotContainsString('{servicehitechcloudlicenses}', $content);
        }
        self::assertSame('licenses', \Box\Mod\Servicehitechcloudlicenses\Service::GROUP);
    }
}
