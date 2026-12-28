<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveMessagesAppleMfbIncomingMessages\Post\Parameter;
use \TypedArray\TypedCollection;

final class ParameterArray extends TypedCollection
{
    protected Parameter $type;
}
