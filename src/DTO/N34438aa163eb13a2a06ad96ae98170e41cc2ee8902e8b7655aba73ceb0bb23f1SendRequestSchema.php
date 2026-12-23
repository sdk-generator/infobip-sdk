<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SendRequestSchemaAttachment,
    N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SendRequestSchemaInlineImage, Strings
};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SendRequestSchema extends DTO
{
    public string $ampHtml;

    public string $applicationId;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SendRequestSchemaAttachment $attachment;

    public Strings $bcc;

    public string $bulkId;

    public string $callbackData;

    public string $campaignReferenceId;

    public Strings $cc;

    public string $clientPriority;

    public string $defaultPlaceholders;

    public string $entityId;

    public string $from;

    public string $headers;

    public string $html;

    public N34438aa163eb13a2a06ad96ae98170e41cc2ee8902e8b7655aba73ceb0bb23f1SendRequestSchemaInlineImage $inlineImage;

    public bool $intermediateReport;

    public string $ipPoolId;

    public string $landingPageId;

    public string $landingPagePlaceholders;

    public string $messageId;

    public string $notifyContentType;

    public string $notifyUrl;

    public bool $preserveRecipients;

    public string $replyTo;

    public string $sendAt;

    public bool $skipActiveStorage;

    public bool $skipPassiveStorage;

    public string $subject;

    public int $templateId;

    public string $templateLanguageVersion;

    public string $text;

    #[Required]
    public Strings $to;

    public bool $track;

    public bool $trackClicks;

    public bool $trackOpens;

    public string $trackingPixelPosition;

    public string $trackingUrl;
}
