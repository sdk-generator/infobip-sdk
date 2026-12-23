<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Request\QueryParams;

final class FailOnLinkedResourcesQuery extends QueryParams
{
    public bool $failOnLinkedResources;
}
