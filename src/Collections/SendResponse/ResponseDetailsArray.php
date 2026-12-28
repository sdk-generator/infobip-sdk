<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\SendResponse;

use \InfobipSDK\DTOs\SendResponse\ResponseDetails;
use \TypedArray\TypedCollection;

final class ResponseDetailsArray extends TypedCollection
{
    protected ResponseDetails $type;
}
