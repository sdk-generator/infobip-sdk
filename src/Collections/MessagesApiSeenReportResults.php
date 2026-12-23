<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\MessagesApiSeenResult;
use \TypedArray\TypedCollection;

final class MessagesApiSeenReportResults extends TypedCollection
{
    protected MessagesApiSeenResult $type;
}
