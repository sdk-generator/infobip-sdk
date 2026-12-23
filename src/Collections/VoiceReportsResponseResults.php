<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\VoiceReport2;
use \TypedArray\TypedCollection;

final class VoiceReportsResponseResults extends TypedCollection
{
    protected VoiceReport2 $type;
}
