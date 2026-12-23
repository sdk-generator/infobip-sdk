<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiDeliveryResult;
use \TypedArray\TypedCollection;

final class MessagesApiDeliveryReportResponseResults extends TypedCollection
{
    protected MessagesApiDeliveryResult $type;
}
