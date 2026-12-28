<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AuthenticatedSipTrunkRequest\Codecs;
use \InfobipSDK\Enums\{
    AnonymizationType, DtmfType, FaxType, NumberPresentationFormat, PegasusSipTrunkType, SipTrunkLocation
};
use \SDKRuntime\Attributes\{Format, Length, Range, Required};
use \SDKRuntime\Models\DTO;

final class AuthenticatedSipTrunkRequest extends DTO
{
    #[Required]
    public BillingPackage $billingPackage;

    #[Required, Format('int32'), Range(max: 1000)]
    public int $channelLimit;

    public bool $internationalCallsAllowed;

    public SipTrunkLocation $location;

    #[Required, Length(min: 0, max: 128)]
    public string $name;

    #[Required]
    public PegasusSipTrunkType $type;

    public AnonymizationType $anonymization;

    public SipTrunkAuthenticationRequest $authentication;

    public Codecs $codecs;

    public DtmfType $dtmf;

    public FaxType $fax;

    public NumberPresentationFormat $numberFormat;
}
