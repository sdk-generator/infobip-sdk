<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ErrorDetailsResponse;
use \TypedArray\TypedCollection;

final class ProblemDetailsResponseErrors extends TypedCollection
{
    protected ErrorDetailsResponse $type;
}
