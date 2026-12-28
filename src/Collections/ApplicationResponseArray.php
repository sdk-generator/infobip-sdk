<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApplicationResponse;
use \TypedArray\TypedCollection;

final class ApplicationResponseArray extends TypedCollection
{
    protected ApplicationResponse $type;
}
