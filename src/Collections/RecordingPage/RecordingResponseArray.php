<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\RecordingPage;

use \InfobipSDK\DTOs\RecordingPage\RecordingResponse;
use \TypedArray\TypedCollection;

final class RecordingResponseArray extends TypedCollection
{
    protected RecordingResponse $type;
}
