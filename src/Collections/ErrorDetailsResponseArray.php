<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ErrorDetailsResponse;
use \TypedArray\TypedCollection;

final class ErrorDetailsResponseArray extends TypedCollection
{
    protected ErrorDetailsResponse $type;
}
