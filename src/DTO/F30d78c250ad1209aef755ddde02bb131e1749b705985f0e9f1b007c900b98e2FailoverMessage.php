<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2FailoverMessage extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    #[Required]
    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2TemplateContent $content;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2MessageContext $context;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required, Length(min: 1, max: 24)]
    public string $from;

    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Pattern(''), Length(min: 0, max: 2048)]
    public string $notifyUrl;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2Failover $smsFailover;

    #[Required, Length(min: 1, max: 150)]
    public string $to;

    public F30d78c250ad1209aef755ddde02bb131e1749b705985f0e9f1b007c900b98e2UrlOptions $urlOptions;
}
