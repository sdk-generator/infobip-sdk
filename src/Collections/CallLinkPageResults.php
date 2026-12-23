<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\CallLink;
use \TypedArray\TypedCollection;

final class CallLinkPageResults extends TypedCollection
{
    protected CallLink $type;
}
