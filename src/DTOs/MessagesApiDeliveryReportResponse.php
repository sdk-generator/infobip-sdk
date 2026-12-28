<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessagesApiDeliveryResultArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessagesApiDeliveryReportResponse extends DTO
{
    #[Required]
    public MessagesApiDeliveryResultArray $results;
}
