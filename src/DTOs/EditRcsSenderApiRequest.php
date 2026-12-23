<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{
    EditRcsSenderApiRequestEmails, EditRcsSenderApiRequestPhones, EditRcsSenderApiRequestWebsites
};
use \InfobipSDK\Enums\{RcsSenderBillingCategory, RcsUseCase};
use \SDKRuntime\Attributes\{Length, Pattern, Required};
use \SDKRuntime\Models\DTO;

final class EditRcsSenderApiRequest extends DTO
{
    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $bannerUrl;

    #[Required]
    public RcsSenderBillingCategory $billingCategory;

    #[Required, Pattern('^#?([A-Fa-f0-9]{6})$')]
    public string $color;

    #[Required, Length(min: 1, max: 100)]
    public string $description;

    #[Required, Length(min: 1, max: 40)]
    public string $displayName;

    public EditRcsSenderApiRequestEmails $emails;

    #[Required, Pattern('(http|https)://(\\w+:?\\w*@)?(\\S+)(:[0-9]+)?(/|/([\\w#!:.?+=&%@!\\-/]))?'), Length(min: 1, max: 2048)]
    public string $logoUrl;

    public EditRcsSenderApiRequestPhones $phones;

    public PlatformParameters $platform;

    #[Required]
    public PrivacyWebAddress $privacy;

    #[Required]
    public TermsWebAddress $termsOfService;

    #[Required]
    public RcsUseCase $useCase;

    public EditRcsSenderApiRequestWebsites $websites;
}
