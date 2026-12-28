<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Push\Resource1\Applications\Get;

use \InfobipSDK\DTOs\Push\Resource1\Applications\Get\ApplicationResponse;
use \TypedArray\TypedCollection;

final class ApplicationResponseArray extends TypedCollection
{
    protected ApplicationResponse $type;
}
