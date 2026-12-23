<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\ErrorDetailsItemResponse;
use \TypedArray\TypedCollection;

final class ErrorDetailsResponseDetails extends TypedCollection
{
    protected ErrorDetailsItemResponse $type;
}
