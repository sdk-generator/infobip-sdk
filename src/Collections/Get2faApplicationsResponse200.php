<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ApplicationResponse;
use \TypedArray\TypedCollection;

final class Get2faApplicationsResponse200 extends TypedCollection
{
    protected ApplicationResponse $type;
}
