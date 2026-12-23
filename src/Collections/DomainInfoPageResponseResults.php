<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\DomainInfo;
use \TypedArray\TypedCollection;

final class DomainInfoPageResponseResults extends TypedCollection
{
    protected DomainInfo $type;
}
