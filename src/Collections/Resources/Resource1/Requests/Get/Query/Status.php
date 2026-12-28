<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Resources\Resource1\Requests\Get\Query;

use \InfobipSDK\Enums\ResourceOrderStatus;
use \TypedArray\TypedCollection;

final class Status extends TypedCollection
{
    protected ResourceOrderStatus $type;
}
