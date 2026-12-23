<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\{StaticSipTrunkUpdateRequestCodecs, Strings};
use \InfobipSDK\Enums\{
    AnonymizationType, DtmfType, FaxType, NumberPresentationFormat, PegasusSipTrunkType, SelectionStrategy
};
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class StaticSipTrunkUpdateRequest extends DTO
{
    #[Format('int32'), Range(max: 1000)]
    public int $channelLimit;

    public bool $internationalCallsAllowed;

    #[Required]
    public string $name;

    public PegasusSipTrunkType $type;

    public AnonymizationType $anonymization;

    public StaticSipTrunkUpdateRequestCodecs $codecs;

    public Strings $destinationHosts;

    public DtmfType $dtmf;

    public FaxType $fax;

    public NumberPresentationFormat $numberFormat;

    public SipOptions $sipOptions;

    public Strings $sourceHosts;

    public SelectionStrategy $strategy;
}
