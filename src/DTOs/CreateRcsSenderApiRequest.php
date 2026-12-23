<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    CreateRcsSenderApiRequestEmails, CreateRcsSenderApiRequestPhones, CreateRcsSenderApiRequestWebsites
};
use \InfobipSDK\Enums\{HostingRegion, RcsSenderBillingCategory, RcsUseCase};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class CreateRcsSenderApiRequest extends DTO
{
    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $bannerUrl;

    #[Required]
    public RcsSenderBillingCategory $billingCategory;

    #[Required]
    public RcsBrand $brand;

    #[Required, Pattern('^#?([A-Fa-f0-9]{6})$')]
    public string $color;

    #[Required, Length(min: 1, max: 100)]
    public string $description;

    #[Required, Length(min: 1, max: 40)]
    public string $displayName;

    public CreateRcsSenderApiRequestEmails $emails;

    #[Required]
    public HostingRegion $hostingRegion;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $logoUrl;

    public CreateRcsSenderApiRequestPhones $phones;

    public PlatformParameters $platform;

    #[Required]
    public PrivacyWebAddress $privacy;

    #[Required, Pattern('^(?=.*[a-zA-Z])[a-zA-Z0-9_-]+$'), Length(min: 3, max: 40)]
    public string $senderName;

    #[Required]
    public TermsWebAddress $termsOfService;

    #[Required]
    public RcsUseCase $useCase;

    public CreateRcsSenderApiRequestWebsites $websites;
}
