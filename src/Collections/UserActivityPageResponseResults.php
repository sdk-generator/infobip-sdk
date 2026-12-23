<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UserActivityResponse;
use \TypedArray\TypedCollection;

final class UserActivityPageResponseResults extends TypedCollection
{
    protected UserActivityResponse $type;
}
