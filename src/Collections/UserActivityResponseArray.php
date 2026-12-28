<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\UserActivityResponse;
use \TypedArray\TypedCollection;

final class UserActivityResponseArray extends TypedCollection
{
    protected UserActivityResponse $type;
}
