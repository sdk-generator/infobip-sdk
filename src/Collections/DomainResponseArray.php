<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DomainResponse;
use \TypedArray\TypedCollection;

final class DomainResponseArray extends TypedCollection
{
    protected DomainResponse $type;
}
