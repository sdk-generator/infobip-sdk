<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\TranscriptionResult;
use \TypedArray\TypedCollection;

final class TranscriptionPropertiesResults extends TypedCollection
{
    protected TranscriptionResult $type;
}
