<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\PublicHiyaBusinessStatus;
use \TypedArray\TypedCollection;

final class GetBusinessesQueryStatus extends TypedCollection
{
    protected PublicHiyaBusinessStatus $type;
}
