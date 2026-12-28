<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\N2fa\Resource2\Applications\Get;

use \InfobipSDK\DTOs\N2fa\Resource2\Applications\Get\ApplicationResponse;
use \TypedArray\TypedCollection;

final class ApplicationResponseArray extends TypedCollection
{
    protected ApplicationResponse $type;
}
