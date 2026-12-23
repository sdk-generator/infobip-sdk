<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\CreateAuthenticatedSipTrunkResponseCodecs;
use \InfobipSDK\Enums\{
    AnonymizationType, DtmfType, FaxType, NumberPresentationFormat, PegasusSipTrunkType, SipTrunkLocation
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CreateAuthenticatedSipTrunkResponse extends DTO
{
    public BillingPackage $billingPackage;

    #[Format('int32')]
    public int $channelLimit;

    public string $id;

    public bool $internationalCallsAllowed;

    public SipTrunkLocation $location;

    public string $name;

    public SbcHosts $sbcHosts;

    public PegasusSipTrunkType $type;

    public AnonymizationType $anonymization;

    public SipTrunkAuthenticationWithCredentials $authentication;

    public CreateAuthenticatedSipTrunkResponseCodecs $codecs;

    public DtmfType $dtmf;

    public FaxType $fax;

    public NumberPresentationFormat $numberFormat;

    public bool $tls;
}
