<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \SDKRuntime\Attributes\Discriminator;
use \SDKRuntime\Models\DTO;

final class Template extends DTO
{
    public string $createdTime;

    public string $displayName;

    public string $reason;

    public string $status;

    #[Discriminator('type', ['AUTHENTICATION' => AuthenticationTemplate::class, 'CUSTOM' => CustomTemplate::class, 'PAYMENT_REQUEST' => PaymentRequestTemplate::class, 'SERVICE_REVIEW' => ServiceReviewTemplate::class, 'VOUCHER' => VoucherTemplate::class])]
    public AuthenticationTemplate|CustomTemplate|PaymentRequestTemplate|ServiceReviewTemplate|VoucherTemplate $templateContent;

    public int $templateName;
}
