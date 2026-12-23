<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\MessagesApiTrafficType;
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class ViberTextMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $applicationId;

    public bool $applySessionRate;

    #[Length(min: 1, max: 4000)]
    public string $callbackData;

    #[Required]
    public TextContent2 $content;

    #[RequestOnly, Length(min: 0, max: 255)]
    public string $entityId;

    #[Required, Length(min: 2, max: 20)]
    public string $from;

    public MessagesApiTrafficType $label;

    #[Length(min: 1, max: 50)]
    public string $messageId;

    #[Pattern(''), Length(min: 0, max: 2048)]
    public string $notifyUrl;

    public SmsFailover $smsFailover;

    #[Required, Pattern('^[0-9]{1,15}$'), Length(min: 1)]
    public string $to;

    public bool $toPrimaryDeviceOnly;

    #[Length(min: 1, max: 100)]
    public string $trackingData;

    public UrlOptions $urlOptions;
}
