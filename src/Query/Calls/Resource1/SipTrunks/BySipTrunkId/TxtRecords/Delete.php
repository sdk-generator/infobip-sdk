<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Calls\Resource1\SipTrunks\BySipTrunkId\TxtRecords;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Delete extends QueryParams
{
    #[Required]
    public string $fqdn;
}
