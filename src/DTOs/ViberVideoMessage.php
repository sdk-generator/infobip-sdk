<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Viber\Resource1\Message\Video\Post\VideoContent;
use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class ViberVideoMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 1, max: 4000)]
    public string $callbackData;

    #[Required]
    public VideoContent $content;

    #[RequestOnly, Length(min: 0, max: 255)]
    public string $entityId;

    #[Required, Length(min: 2, max: 20)]
    public string $from;

    #[Length(min: 1, max: 50)]
    public string $messageId;

    #[Pattern(''), Length(min: 0, max: 2048)]
    public string $notifyUrl;

    public SmsFailover $smsFailover;

    #[Required, Pattern('^[0-9]{1,15}$'), Length(min: 1)]
    public string $to;

    #[Length(min: 1, max: 100)]
    public string $trackingData;

    public UrlOptions $urlOptions;
}
