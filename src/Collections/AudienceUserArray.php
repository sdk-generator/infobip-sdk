<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\AudienceUser;
use \TypedArray\TypedCollection;

final class AudienceUserArray extends TypedCollection
{
    protected AudienceUser $type;
}
