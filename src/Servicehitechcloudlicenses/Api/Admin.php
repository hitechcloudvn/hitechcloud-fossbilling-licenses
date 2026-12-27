<?php

declare(strict_types=1);

namespace Box\Mod\Servicehitechcloudlicenses\Api;

require_once dirname(__DIR__) . '/vendor/autoload.php';

/** Admin API: admin/servicehitechcloudlicenses/<method>. */
class Admin extends \FOSSBilling\Api\AbstractApi
{
    use \HiTechCloud\FOSSBilling\AdminApiTrait;

    protected const MODULE_ID = 'servicehitechcloudlicenses';
}
