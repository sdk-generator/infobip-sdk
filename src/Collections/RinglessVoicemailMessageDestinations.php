<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\RinglessVoicemailDestination;
use \TypedArray\TypedCollection;

final class RinglessVoicemailMessageDestinations extends TypedCollection
{
    protected RinglessVoicemailDestination $type;
}
