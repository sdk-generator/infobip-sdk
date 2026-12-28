<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Calls\Resource1\SipTrunks\ServiceAddresses\Countries\Regions;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $countryCode;
}
