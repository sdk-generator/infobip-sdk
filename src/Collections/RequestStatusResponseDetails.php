<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RequestDetailsResponse;
use \TypedArray\TypedCollection;

final class RequestStatusResponseDetails extends TypedCollection
{
    protected RequestDetailsResponse $type;
}
