<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RecordingResponse;
use \TypedArray\TypedCollection;

final class WebrtcRecordingPageResponseResults extends TypedCollection
{
    protected RecordingResponse $type;
}
