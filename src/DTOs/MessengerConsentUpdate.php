<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\MessengerConsentUpdateResultArray;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class MessengerConsentUpdate extends DTO
{
    #[Required]
    public MessengerConsentUpdateResultArray $results;
}
