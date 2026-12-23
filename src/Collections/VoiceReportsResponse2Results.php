<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\VoiceReport3;
use \TypedArray\TypedCollection;

final class VoiceReportsResponse2Results extends TypedCollection
{
    protected VoiceReport3 $type;
}
