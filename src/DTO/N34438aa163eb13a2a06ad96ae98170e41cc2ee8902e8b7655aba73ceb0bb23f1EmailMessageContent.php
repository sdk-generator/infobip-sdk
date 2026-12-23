<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailMessageContentAttachments,
    N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailMessageContentInlineImages
};
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailMessageContent extends DTO
{
    public string $ampHtml;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailMessageContentAttachments $attachments;

    public string $defaultPlaceholders;

    public string $headers;

    public string $html;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1EmailMessageContentInlineImages $inlineImages;

    public string $landingPagePlaceholders;

    public string $optoutLandingPageId;

    #[Length(min: 1, max: 1000)]
    public string $subject;

    public string $templateId;

    public string $templateLanguageVersion;

    public string $text;
}
