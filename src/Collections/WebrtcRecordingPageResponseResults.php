<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RecordingResponse;
use \TypedArray\TypedCollection;

final class WebrtcRecordingPageResponseResults extends TypedCollection
{
    protected RecordingResponse $type;
}
