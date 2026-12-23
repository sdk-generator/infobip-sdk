<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingResponse2;
use \TypedArray\TypedCollection;

final class RecordingPageResults extends TypedCollection
{
    protected RecordingResponse2 $type;
}
