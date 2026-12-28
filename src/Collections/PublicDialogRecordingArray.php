<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\PublicDialogRecording;
use \TypedArray\TypedCollection;

final class PublicDialogRecordingArray extends TypedCollection
{
    protected PublicDialogRecording $type;
}
