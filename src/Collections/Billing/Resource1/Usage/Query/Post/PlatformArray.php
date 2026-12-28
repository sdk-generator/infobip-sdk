<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Billing\Resource1\Usage\Query\Post;

use \InfobipSDK\DTOs\Billing\Resource1\Usage\Query\Post\Platform;
use \TypedArray\TypedCollection;

final class PlatformArray extends TypedCollection
{
    protected Platform $type;
}
