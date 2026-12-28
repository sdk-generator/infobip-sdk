<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Vocalize\Resource2\Scores\Stats;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $campaignId;

    #[Required, Length(min: 1)]
    public string $userId;
}
