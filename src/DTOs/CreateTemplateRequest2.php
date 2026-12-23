<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateTemplateRequest2Params;
use \SDKRuntime\Attributes\{Discriminator, Length, Required};
use \SDKRuntime\Models\DTO;

final class CreateTemplateRequest2 extends DTO
{
    #[Length(min: 0, max: 400)]
    public string $note;

    public CreateTemplateRequest2Params $params;

    #[Discriminator('type', ['AUTHENTICATION' => AuthenticationTemplate::class, 'CUSTOM' => CustomTemplate::class, 'PAYMENT_REQUEST' => PaymentRequestTemplate::class, 'SERVICE_REVIEW' => ServiceReviewTemplate::class, 'VOUCHER' => VoucherTemplate::class]), Required]
    public AuthenticationTemplate|CustomTemplate|PaymentRequestTemplate|ServiceReviewTemplate|VoucherTemplate $templateContent;

    #[Required, Length(min: 10, max: 60)]
    public string $templateName;

    #[Required, Length(min: 1, max: 200)]
    public string $trackingId;
}
