<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RcsApiResponse;

use \InfobipSDK\DTOs\RcsApiResponse\SingleMessageInfo;
use \TypedArray\TypedCollection;

final class SingleMessageInfoArray extends TypedCollection
{
    protected SingleMessageInfo $type;
}
