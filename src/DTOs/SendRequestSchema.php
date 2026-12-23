<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{SendRequestSchemaAttachment, SendRequestSchemaInlineImage, Strings};
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SendRequestSchema extends DTO
{
    public string $ampHtml;

    public string $applicationId;

    public SendRequestSchemaAttachment $attachment;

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

    public SendRequestSchemaInlineImage $inlineImage;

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
