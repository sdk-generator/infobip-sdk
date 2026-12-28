<?php
declare(strict_types=1);

namespace InfobipSDK\Query\N2fa\Resource2\Applications\ByAppId\Verifications;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $msisdn;

    public bool $sent;

    public bool $verified;
}
