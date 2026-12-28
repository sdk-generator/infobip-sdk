<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\EmailMediaAttachmentArray;
use \InfobipSDK\Collections\EmailMessageContent\InlineImages;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class EmailMessageContent extends DTO
{
    public string $ampHtml;

    public EmailMediaAttachmentArray $attachments;

    public string $defaultPlaceholders;

    public string $headers;

    public string $html;

    public InlineImages $inlineImages;

    public string $landingPagePlaceholders;

    public string $optoutLandingPageId;

    #[Length(min: 1, max: 1000)]
    public string $subject;

    public string $templateId;

    public string $templateLanguageVersion;

    public string $text;
}
