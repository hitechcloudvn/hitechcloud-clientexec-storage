<?php

declare(strict_types=1);

namespace HiTechCloud\ClientExec\Plugin\Tests;

use HiTechCloud\ClientExec\Testing\ServerPluginTestCase;

final class PluginTest extends ServerPluginTestCase
{
    protected function pluginClass(): string
    {
        return \PluginHitechcloudstorage::class;
    }
}
