<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcAiReviewRequestUseCases, Strings
};
use \SDKRuntime\Attributes\{Items, Length, Required, Wire};
use \SDKRuntime\Models\DTO;

final class N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcAiReviewRequest extends DTO
{
    #[Required, Length(min: 1)]
    public string $brandName;

    #[Required, Length(min: 1)]
    public string $brandSupportEmail;

    #[Required, Length(min: 1)]
    public string $brandWebsite;

    #[Required, Length(min: 1)]
    public string $customerCareEmail;

    #[Required, Items(min: 1)]
    public Strings $messageExamples;

    public string $privacyPolicyUrl;

    #[Required, Length(min: 1)]
    public string $programDescription;

    #[Wire('reviewType')]
    public const string REVIEWTYPE = 'TEN_DIGIT_LONG_CODE';

    public string $termsAndConditionsUrl;

    public bool $ageGated;

    #[Length(min: 1)]
    public string $ctaWebsite;

    #[Items(min: 1)]
    public Strings $ctas;

    public bool $directLending;

    #[Length(min: 1)]
    public string $helpMessage;

    #[Length(min: 1)]
    public string $messageFlow;

    #[Length(min: 1)]
    public string $optInMessage;

    #[Length(min: 1)]
    public string $optOutMessage;

    #[Items(min: 1)]
    public N2700ea5ecfd0574f21019319e90eb63416ede8263eab67e466c718c51cd1a77aTenDlcAiReviewRequestUseCases $useCases;
}
