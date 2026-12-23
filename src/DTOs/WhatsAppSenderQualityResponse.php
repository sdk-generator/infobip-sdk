<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WhatsAppSenderQualityResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class WhatsAppSenderQualityResponse extends DTO
{
    #[Required]
    public WhatsAppSenderQualityResponseResults $results;
}
