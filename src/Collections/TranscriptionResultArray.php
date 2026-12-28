<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TranscriptionResult;
use \TypedArray\TypedCollection;

final class TranscriptionResultArray extends TypedCollection
{
    protected TranscriptionResult $type;
}
