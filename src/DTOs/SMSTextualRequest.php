<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\SMSTextualRequestMessages;
use \SDKRuntime\Attributes\{Items, Required};
use \SDKRuntime\Models\DTO;

final class SMSTextualRequest extends DTO
{
    public string $bulkId;

    public bool $includeSmsCountInResponse;

    #[Required, Items(min: 1)]
    public SMSTextualRequestMessages $messages;

    public SendingSpeedLimit3 $sendingSpeedLimit;

    public Tracking2 $tracking;

    public UrlOptions $urlOptions;
}
