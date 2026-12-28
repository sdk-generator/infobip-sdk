<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Vocalize\Resource2\Campaigns\Me;

use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    public bool $activeOnly;

    public bool $hasScores;
}
