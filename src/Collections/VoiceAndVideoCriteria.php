<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\ApplicationEntityPair;
use \TypedArray\TypedCollection;

final class VoiceAndVideoCriteria extends TypedCollection
{
    protected ApplicationEntityPair $type;
}
