<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TikTokMessage;
use \TypedArray\TypedCollection;

final class TikTokRequestMessages extends TypedCollection
{
    protected TikTokMessage $type;
}
