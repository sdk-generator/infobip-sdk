<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, RequestOnly, Required};
use \SDKRuntime\Models\DTO;

final class N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488ViberVideoMessage extends DTO
{
    #[RequestOnly, Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 1, max: 4000)]
    public string $callbackData;

    #[Required]
    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488VideoContent $content;

    #[RequestOnly, Length(min: 0, max: 255)]
    public string $entityId;

    #[Required, Length(min: 2, max: 20)]
    public string $from;

    #[Length(min: 1, max: 50)]
    public string $messageId;

    #[Pattern(''), Length(min: 0, max: 2048)]
    public string $notifyUrl;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488SmsFailover $smsFailover;

    #[Required, Pattern('^[0-9]{1,15}$'), Length(min: 1)]
    public string $to;

    #[Length(min: 1, max: 100)]
    public string $trackingData;

    public N9389c24e0e9ed01ee6b8f8356a2a69457800d0649274de6f0e7a1954857d6488UrlOptions $urlOptions;
}
