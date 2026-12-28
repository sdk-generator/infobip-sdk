<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSBinaryMessageArray;
use \InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post\SendingSpeedLimit;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SMSAdvancedBinaryRequest extends DTO
{
    public string $bulkId;

    #[Required, Length(min: 1)]
    public SMSBinaryMessageArray $messages;

    public SendingSpeedLimit $sendingSpeedLimit;
}
