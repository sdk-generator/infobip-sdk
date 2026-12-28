<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSTextualMessageArray;
use \InfobipSDK\DTOs\Sms\Resource2\Binary\Advanced\Post\SendingSpeedLimit;
use \InfobipSDK\DTOs\Sms\Resource2\Text\Advanced\Post\Tracking;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SMSTextualRequest extends DTO
{
    public string $bulkId;

    public bool $includeSmsCountInResponse;

    #[Required, Length(min: 1)]
    public SMSTextualMessageArray $messages;

    public SendingSpeedLimit $sendingSpeedLimit;

    public Tracking $tracking;

    public UrlOptions $urlOptions;
}
