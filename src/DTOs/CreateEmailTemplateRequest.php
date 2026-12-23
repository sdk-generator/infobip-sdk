<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateEmailTemplateRequest extends DTO
{
    public string $attachments;

    public string $from;

    #[Required, Length(min: 1)]
    public string $html;

    public string $landingPage;

    public string $name;

    #[Length(min: 0, max: 75)]
    public string $preheader;

    public string $replyTo;

    #[Length(min: 0, max: 200)]
    public string $subject;
}
