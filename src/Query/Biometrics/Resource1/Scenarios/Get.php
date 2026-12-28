<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Biometrics\Resource1\Scenarios;

use \InfobipSDK\Collections\Strings;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public Strings $applicationTypes;
}
