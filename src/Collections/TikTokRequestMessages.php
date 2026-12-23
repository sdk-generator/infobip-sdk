<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\TikTokMessage;
use \TypedArray\TypedCollection;

final class TikTokRequestMessages extends TypedCollection
{
    protected TikTokMessage $type;
}
