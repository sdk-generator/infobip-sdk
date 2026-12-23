<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\CallLink;
use \TypedArray\TypedCollection;

final class CallLinkPageResults extends TypedCollection
{
    protected CallLink $type;
}
