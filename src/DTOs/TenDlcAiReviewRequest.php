<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\TenDlcAiReviewRequest\UseCases;
use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class TenDlcAiReviewRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $brandName;

    #[Required, Length(min: 1)]
    public string $brandSupportEmail;

    #[Required, Length(min: 1)]
    public string $brandWebsite;

    #[Required, Length(min: 1)]
    public string $customerCareEmail;

    #[Required, Length(min: 1)]
    public Strings $messageExamples;

    public string $privacyPolicyUrl;

    #[Required, Length(min: 1)]
    public string $programDescription;

    #[Wire('reviewType')]
    public const string REVIEWTYPE = 'TEN_DIGIT_LONG_CODE';

    public string $termsAndConditionsUrl;

    #[Required]
    public bool $ageGated;

    #[Required, Length(min: 1)]
    public string $ctaWebsite;

    #[Required, Length(min: 1)]
    public Strings $ctas;

    #[Required]
    public bool $directLending;

    #[Required, Length(min: 1)]
    public string $helpMessage;

    #[Required, Length(min: 1)]
    public string $messageFlow;

    #[Required, Length(min: 1)]
    public string $optInMessage;

    #[Required, Length(min: 1)]
    public string $optOutMessage;

    #[Required, Length(min: 1)]
    public UseCases $useCases;
}
