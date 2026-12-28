<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\LineNotificationContainer;

use \InfobipSDK\DTOs\LineNotificationContainer\BubbleContainer;
use \TypedArray\TypedCollection;

final class BubbleContainerArray extends TypedCollection
{
    protected BubbleContainer $type;
}
