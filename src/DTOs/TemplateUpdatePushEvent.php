<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\Whatsapp\Resource1\Senders\BySender\Templates\Get\Language;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class TemplateUpdatePushEvent extends DTO
{
    public int $applicationId;

    #[Discriminator('type', ['TEMPLATE_CATEGORY_UPDATE' => TemplateCategoryPushEventChange::class, 'TEMPLATE_QUALITY_UPDATE' => TemplateQualityPushEventChange::class, 'TEMPLATE_STATUS_UPDATE' => TemplateStatusPushEventChange::class]), Required]
    public TemplateCategoryPushEventChange|TemplateQualityPushEventChange|TemplateStatusPushEventChange $change;

    public int $entityId;

    #[Required]
    public string $messageTemplateId;

    #[Required]
    public Language $messageTemplateLanguage;

    #[Required]
    public string $messageTemplateName;

    #[Required]
    public string $timestamp;
}
