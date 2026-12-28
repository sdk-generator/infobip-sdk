<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\FlowParticipant;

use \InfobipSDK\DTOs\FlowParticipant\CommonPushContact;
use \TypedArray\TypedCollection;

final class CommonPushContactArray extends TypedCollection
{
    protected CommonPushContact $type;
}
