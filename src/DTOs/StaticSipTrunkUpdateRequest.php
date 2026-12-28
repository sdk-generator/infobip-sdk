<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\Strings;
use \InfobipSDK\Collections\StaticSipTrunkUpdateRequest\Codecs;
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

    #[Required]
    public PegasusSipTrunkType $type;

    public AnonymizationType $anonymization;

    public Codecs $codecs;

    public Strings $destinationHosts;

    public DtmfType $dtmf;

    public FaxType $fax;

    public NumberPresentationFormat $numberFormat;

    public SipOptions $sipOptions;

    public Strings $sourceHosts;

    public SelectionStrategy $strategy;
}
