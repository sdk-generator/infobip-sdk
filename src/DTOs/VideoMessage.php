<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\DTOs\Whatsapp\Resource1\Message\Video\Post\VideoContent;
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class VideoMessage extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $applicationId;

    #[Length(min: 0, max: 4000)]
    public string $callbackData;

    #[Required]
    public VideoContent $content;

    public MessageContext $context;

    #[Length(min: 0, max: 255)]
    public string $entityId;

    #[Required, Length(min: 1, max: 24)]
    public string $from;

    #[Length(min: 0, max: 200)]
    public string $messageId;

    #[Pattern(''), Length(min: 0, max: 2048)]
    public string $notifyUrl;

    #[Required, Length(min: 1, max: 150)]
    public string $to;

    public UrlOptions $urlOptions;
}
