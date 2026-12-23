<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditRcsSenderApiRequestEmails,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditRcsSenderApiRequestPhones,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditRcsSenderApiRequestWebsites
};
use \InfobipSDK\Enums\{
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderBillingCategory,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsUseCase
};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditRcsSenderApiRequest extends DTO
{
    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $bannerUrl;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderBillingCategory $billingCategory;

    #[Required, Pattern('^#?([A-Fa-f0-9]{6})$')]
    public string $color;

    #[Required, Length(min: 1, max: 100)]
    public string $description;

    #[Required, Length(min: 1, max: 40)]
    public string $displayName;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditRcsSenderApiRequestEmails $emails;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $logoUrl;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditRcsSenderApiRequestPhones $phones;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913PlatformParameters $platform;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913PrivacyWebAddress $privacy;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913TermsWebAddress $termsOfService;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsUseCase $useCase;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913EditRcsSenderApiRequestWebsites $websites;
}
