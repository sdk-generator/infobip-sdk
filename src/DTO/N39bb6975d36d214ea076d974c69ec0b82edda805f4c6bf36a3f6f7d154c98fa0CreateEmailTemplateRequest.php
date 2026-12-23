<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N39bb6975d36d214ea076d974c69ec0b82edda805f4c6bf36a3f6f7d154c98fa0CreateEmailTemplateRequest extends DTO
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
