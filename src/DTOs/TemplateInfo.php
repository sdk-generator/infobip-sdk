<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{TemplateInfoTemplateButtons, TemplateInfoTemplateProperties};
use \InfobipSDK\Enums\TemplateTag;
use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class TemplateInfo extends DTO
{
    public string $displayName;

    public string $note;

    public string $previewUrl;

    public string $reason;

    public string $status;

    public TemplateInfoTemplateButtons $templateButtons;

    #[Discriminator('type', ['AUTHENTICATION' => AuthenticationTemplate::class, 'CUSTOM' => CustomTemplate::class, 'PAYMENT_REQUEST' => PaymentRequestTemplate::class, 'SERVICE_REVIEW' => ServiceReviewTemplate::class, 'VOUCHER' => VoucherTemplate::class])]
    public AuthenticationTemplate|CustomTemplate|PaymentRequestTemplate|ServiceReviewTemplate|VoucherTemplate $templateContent;

    public int $templateName;

    public TemplateInfoTemplateProperties $templateProperties;

    public TemplateTag $templateTag;

    public string $trackingId;
}
