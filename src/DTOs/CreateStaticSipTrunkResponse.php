<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{CreateStaticSipTrunkResponseCodecs, Strings};
use \InfobipSDK\Enums\{
    AnonymizationType, DtmfType, FaxType, NumberPresentationFormat, PegasusSipTrunkType, SelectionStrategy,
    SipTrunkLocation
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class CreateStaticSipTrunkResponse extends DTO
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

    public CreateStaticSipTrunkResponseCodecs $codecs;

    public Strings $destinationHosts;

    public DtmfType $dtmf;

    public FaxType $fax;

    public NumberPresentationFormat $numberFormat;

    public SipOptions $sipOptions;

    public Strings $sourceHosts;

    public SelectionStrategy $strategy;

    public bool $tls;
}
