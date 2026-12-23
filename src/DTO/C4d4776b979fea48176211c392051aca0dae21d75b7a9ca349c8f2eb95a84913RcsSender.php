<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderEmails,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderPhones,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderWebsites
};
use \InfobipSDK\Enums\{
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913HostingRegion,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderBillingCategory,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderStatus,
    C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsUseCase
};
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSender extends DTO
{
    #[Required, Length(max: 2048)]
    public string $bannerUrl;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderBillingCategory $billingCategory;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsBrand $brand;

    #[Required]
    public string $color;

    #[Required]
    public string $description;

    #[Required]
    public string $displayName;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderEmails $emails;

    public string $googleAgentId;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913HostingRegion $hostingRegion;

    #[Required, Length(max: 2048)]
    public string $logoUrl;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderPhones $phones;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913PlatformParameters $platform;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913PrivacyWebAddress $privacy;

    #[Required]
    public string $senderName;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderStatus $senderStatus;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913TermsWebAddress $termsOfService;

    #[Required]
    public string $updatedAt;

    #[Required]
    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsUseCase $useCase;

    public C4d4776b979fea48176211c392051aca0dae21d75b7a9ca349c8f2eb95a84913RcsSenderWebsites $websites;
}
