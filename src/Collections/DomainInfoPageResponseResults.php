<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DomainInfo;
use \TypedArray\TypedCollection;

final class DomainInfoPageResponseResults extends TypedCollection
{
    protected DomainInfo $type;
}
