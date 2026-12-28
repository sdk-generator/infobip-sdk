<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{HostingRegion, RcsSenderBillingCategory, RcsSenderStatus, RcsUseCase};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsSenderBaseData extends DTO
{
    #[Required, Length(max: 2048)]
    public string $bannerUrl;

    #[Required]
    public RcsSenderBillingCategory $billingCategory;

    #[Required]
    public RcsBrand $brand;

    #[Required]
    public string $color;

    #[Required]
    public string $description;

    #[Required]
    public string $displayName;

    public string $googleAgentId;

    #[Required]
    public HostingRegion $hostingRegion;

    #[Required, Length(max: 2048)]
    public string $logoUrl;

    #[Required]
    public string $senderName;

    #[Required]
    public RcsSenderStatus $senderStatus;

    #[Required]
    public string $updatedAt;

    #[Required]
    public RcsUseCase $useCase;
}
