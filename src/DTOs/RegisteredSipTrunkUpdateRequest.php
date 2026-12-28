<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\RegisteredSipTrunkUpdateRequest\Codecs;
use \InfobipSDK\Enums\{AnonymizationType, DtmfType, FaxType, NumberPresentationFormat, PegasusSipTrunkType};
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class RegisteredSipTrunkUpdateRequest extends DTO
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

    public DtmfType $dtmf;

    public FaxType $fax;

    public bool $inviteAuthentication;

    public NumberPresentationFormat $numberFormat;
}
