<?php
declare(strict_types=1);

namespace InfobipSDK\Query\NumberRegistration\Resource1\Documents;

use \SDKRuntime\Request\QueryParams;

final class Post extends QueryParams
{
    public string $applicationId;

    public string $entityId;
}
