<?php
declare(strict_types=1);

namespace InfobipSDK\Query\Camara\NumberVerification\V0\Authorize;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class Get extends QueryParams
{
    #[Required]
    public string $clientId;

    public string $login_hint;

    #[Required]
    public string $redirectUrl;

    public string $state;
}
