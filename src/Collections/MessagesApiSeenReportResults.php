<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTOs\MessagesApiSeenResult;
use \TypedArray\TypedCollection;

final class MessagesApiSeenReportResults extends TypedCollection
{
    protected MessagesApiSeenResult $type;
}
