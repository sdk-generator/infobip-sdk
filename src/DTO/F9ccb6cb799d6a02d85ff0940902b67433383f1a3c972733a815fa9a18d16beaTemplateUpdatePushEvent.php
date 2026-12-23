<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage;
use \SDKRuntime\Attributes\{Discriminator, Required};
use \SDKRuntime\Models\DTO;

final class F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateUpdatePushEvent extends DTO
{
    public int $applicationId;

    #[Discriminator('type', ['TEMPLATE_CATEGORY_UPDATE' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateCategoryPushEventChange::class, 'TEMPLATE_QUALITY_UPDATE' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateQualityPushEventChange::class, 'TEMPLATE_STATUS_UPDATE' => F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateStatusPushEventChange::class]), Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateCategoryPushEventChange|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateQualityPushEventChange|F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaTemplateStatusPushEventChange $change;

    public int $entityId;

    #[Required]
    public string $messageTemplateId;

    #[Required]
    public F9ccb6cb799d6a02d85ff0940902b67433383f1a3c972733a815fa9a18d16beaLanguage $messageTemplateLanguage;

    #[Required]
    public string $messageTemplateName;

    #[Required]
    public string $timestamp;
}
