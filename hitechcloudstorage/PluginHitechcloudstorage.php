<?php

/**
 * HiTechCloud Storage & Backup for ClientExec — generated from hitechcloud/clientexec-core 0.1.0.
 */
if (!class_exists('ServerPlugin')) {
    require_once 'modules/admin/models/ServerPlugin.php';
}
require_once __DIR__ . '/vendor/autoload.php';

class PluginHitechcloudstorage extends \HiTechCloud\ClientExec\BaseServerPlugin
{
    public const GROUP = 'storage';
    public const TITLE = 'Storage & Backup';
}
