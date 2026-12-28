<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\Webhooks\ReceiveWhatsappSeenReports\Post;

use \InfobipSDK\DTOs\Webhooks\ReceiveWhatsappSeenReports\Post\SeenReport;
use \TypedArray\TypedCollection;

final class SeenReportArray extends TypedCollection
{
    protected SeenReport $type;
}
