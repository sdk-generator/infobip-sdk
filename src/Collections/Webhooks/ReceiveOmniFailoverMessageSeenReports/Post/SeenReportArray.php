<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveOmniFailoverMessageSeenReports\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveOmniFailoverMessageSeenReports\Post\SeenReport;
use \TypedArray\TypedCollection;

final class SeenReportArray extends TypedCollection
{
    protected SeenReport $type;
}
