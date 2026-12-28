<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Provisioning\Resource1\Entities\ByEntityId;

use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    public bool $failOnLinkedResources;
}
