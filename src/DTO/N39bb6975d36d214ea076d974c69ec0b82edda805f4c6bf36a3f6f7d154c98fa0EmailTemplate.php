<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N39bb6975d36d214ea076d974c69ec0b82edda805f4c6bf36a3f6f7d154c98fa0EmailTemplateAttachments;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N39bb6975d36d214ea076d974c69ec0b82edda805f4c6bf36a3f6f7d154c98fa0EmailTemplate extends DTO
{
    public N39bb6975d36d214ea076d974c69ec0b82edda805f4c6bf36a3f6f7d154c98fa0EmailTemplateAttachments $attachments;

    public string $createdAt;

    public string $from;

    #[Required]
    public string $html;

    #[Required]
    public int $id;

    public string $imagePreviewUrl;

    #[Required]
    public bool $isHtmlEditable;

    public string $landingPageId;

    public string $name;

    public string $preheader;

    public string $replyTo;

    public string $subject;

    public string $updatedAt;
}
