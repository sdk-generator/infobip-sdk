<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSAdvancedBinaryRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class SMSAdvancedBinaryRequest extends DTO
{
    public string $bulkId;

    #[Required, Items(min: 1)]
    public SMSAdvancedBinaryRequestMessages $messages;

    public SendingSpeedLimit3 $sendingSpeedLimit;
}
