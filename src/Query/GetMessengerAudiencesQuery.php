<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class GetMessengerAudiencesQuery extends QueryParams
{
    #[Required]
    public string $adAccountId;
}
