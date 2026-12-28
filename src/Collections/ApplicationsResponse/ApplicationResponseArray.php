<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\ApplicationsResponse;

use \InfobipSDK\DTOs\ApplicationsResponse\ApplicationResponse;
use \TypedArray\TypedCollection;

final class ApplicationResponseArray extends TypedCollection
{
    protected ApplicationResponse $type;
}
