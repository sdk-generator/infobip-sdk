<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\DTO\SeenReport;
use \TypedArray\TypedCollection;

final class WhatsappDlrSeenReportsResponseResults extends TypedCollection
{
    protected SeenReport $type;
}
