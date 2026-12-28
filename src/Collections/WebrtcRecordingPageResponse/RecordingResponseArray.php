<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\WebrtcRecordingPageResponse;

use \InfobipSDK\DTOs\WebrtcRecordingPageResponse\RecordingResponse;
use \TypedArray\TypedCollection;

final class RecordingResponseArray extends TypedCollection
{
    protected RecordingResponse $type;
}
