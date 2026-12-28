<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\CardRcsApiMtContent;

use \InfobipSDK\DTOs\CardRcsApiMtContent\CardContent;
use \TypedArray\TypedCollection;

final class CardContentArray extends TypedCollection
{
    protected CardContent $type;
}
