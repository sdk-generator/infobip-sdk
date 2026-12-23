<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiSeenReportResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiSeenReport extends DTO
{
    #[Required]
    public MessagesApiSeenReportResults $results;
}
