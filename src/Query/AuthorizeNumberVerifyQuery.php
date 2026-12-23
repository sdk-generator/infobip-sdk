<?php
declare(strict_types=1);

namespace InfobipSDK\Query;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Request\QueryParams;

final class AuthorizeNumberVerifyQuery extends QueryParams
{
    #[Required]
    public string $clientId;

    public string $login_hint;

    #[Required]
    public string $redirectUrl;

    public string $state;
}
