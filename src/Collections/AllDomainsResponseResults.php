<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\DomainResponse;
use \TypedArray\TypedCollection;

final class AllDomainsResponseResults extends TypedCollection
{
    protected DomainResponse $type;
}
