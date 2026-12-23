<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{AuthenticatedSipTrunkResponseCodecs, Strings};
use \InfobipSDK\Enums\{
    AnonymizationType, DtmfType, FaxType, NumberPresentationFormat, PegasusSipTrunkType, SelectionStrategy,
    SipTrunkLocation
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class StaticSipTrunkResponse extends DTO
{
    public AnonymizationType $anonymization;

    public BillingPackage $billingPackage;

    #[Format('int32')]
    public int $channelLimit;

    public AuthenticatedSipTrunkResponseCodecs $codecs;

    public DtmfType $dtmf;

    public FaxType $fax;

    public string $id;

    public bool $internationalCallsAllowed;

    public SipTrunkLocation $location;

    public string $name;

    public NumberPresentationFormat $numberFormat;

    public SbcHosts $sbcHosts;

    public SipOptions $sipOptions;

    public bool $tls;

    public PegasusSipTrunkType $type;

    public Strings $destinationHosts;

    public Strings $sourceHosts;

    public SelectionStrategy $strategy;
}
