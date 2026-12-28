<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\VoiceDestination;
use \TypedArray\TypedCollection;

final class VoiceDestinationArray extends TypedCollection
{
    protected VoiceDestination $type;
}
