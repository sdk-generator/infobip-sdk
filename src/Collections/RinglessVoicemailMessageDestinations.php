<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\RinglessVoicemailDestination;
use \TypedArray\TypedCollection;

final class RinglessVoicemailMessageDestinations extends TypedCollection
{
    protected RinglessVoicemailDestination $type;
}
