<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{WebhookBrandVetStatus, WebhookBrandVettingType};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class BrandVetStatusWebhookContent extends DTO
{
    public string $brandId;

    public WebhookBrandVetStatus $brandVettingStatus;

    public string $vetId;

    public WebhookBrandVettingType $vetType;

    #[Format('int32')]
    public int $vettingScore;
}
