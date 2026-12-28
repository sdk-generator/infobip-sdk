<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\SubdomainResponse;
use \TypedArray\TypedCollection;

final class SubdomainPage extends TypedCollection
{
    protected SubdomainResponse $type;
}
