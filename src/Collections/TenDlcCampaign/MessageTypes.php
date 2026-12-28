<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\TenDlcCampaign;

use \InfobipSDK\Enums\MessageType;
use \TypedArray\TypedCollection;

final class MessageTypes extends TypedCollection
{
    protected MessageType $type;
}
