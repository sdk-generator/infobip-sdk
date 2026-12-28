<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RequestDetailsResponse;
use \TypedArray\TypedCollection;

final class RequestDetailsResponseArray extends TypedCollection
{
    protected RequestDetailsResponse $type;
}
