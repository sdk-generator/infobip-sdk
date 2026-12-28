<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\WebsiteWebAddressArray;
use \InfobipSDK\Collections\Rcs\Resource1\Senders\Post\{EmailArray, PhoneArray};
use \InfobipSDK\Enums\{HostingRegion, RcsSenderBillingCategory, RcsSenderStatus, RcsUseCase};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class RcsSender extends DTO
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

    public EmailArray $emails;

    public string $googleAgentId;

    #[Required]
    public HostingRegion $hostingRegion;

    #[Required, Length(max: 2048)]
    public string $logoUrl;

    public PhoneArray $phones;

    public PlatformParameters $platform;

    #[Required]
    public PrivacyWebAddress $privacy;

    #[Required]
    public string $senderName;

    #[Required]
    public RcsSenderStatus $senderStatus;

    #[Required]
    public TermsWebAddress $termsOfService;

    #[Required]
    public string $updatedAt;

    #[Required]
    public RcsUseCase $useCase;

    public WebsiteWebAddressArray $websites;
}
