<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ProfileResponse;
use \TypedArray\TypedCollection;

final class ProfileResponseArray extends TypedCollection
{
    protected ProfileResponse $type;
}
