<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get2faVerificationStatusQuery extends QueryParams
{
    #[Required]
    public string $msisdn;

    public bool $sent;

    public bool $verified;
}
