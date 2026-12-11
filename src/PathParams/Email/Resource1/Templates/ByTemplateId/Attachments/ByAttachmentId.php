<?php

declare(strict_types=1);

namespace InfobipSDK\PathParams\Email\Resource1\Templates\ByTemplateId\Attachments;

final class ByAttachmentId extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'attachmentId',
        'templateId',
    ];

    public string $attachmentId;
    public int $templateId;

    public function __construct(string $attachmentId, int $templateId)
    {
        $this->attachmentId = $attachmentId;
        $this->templateId = $templateId;
        $this->validateLevel('request');
    }
}
