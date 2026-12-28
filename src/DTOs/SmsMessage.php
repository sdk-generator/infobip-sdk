<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \stdClass;
use \InfobipSDK\Collections\Sms\Resource3\Messages\Post\SmsToDestinationArray;
use \InfobipSDK\DTOs\Sms\Resource3\Messages\Post\Webhooks;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class SmsMessage extends DTO
{
    #[Required]
    public stdClass $content;

    #[Required, Length(min: 1)]
    public SmsToDestinationArray $destinations;

    public SmsMessageOptions $options;

    public string $sender;

    public Webhooks $webhooks;
}
