<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AuthenticatedSipTrunkUpdateRequestCodecs;
use \InfobipSDK\Enums\{AnonymizationType, DtmfType, FaxType, NumberPresentationFormat, PegasusSipTrunkType};
use \SDKRuntime\Attributes\{Format, Range, Required};
use \SDKRuntime\Models\DTO;

final class AuthenticatedSipTrunkUpdateRequest extends DTO
{
    #[Format('int32'), Range(max: 1000)]
    public int $channelLimit;

    public bool $internationalCallsAllowed;

    #[Required]
    public string $name;

    public PegasusSipTrunkType $type;

    public AnonymizationType $anonymization;

    public SipTrunkAuthentication $authentication;

    public AuthenticatedSipTrunkUpdateRequestCodecs $codecs;

    public DtmfType $dtmf;

    public FaxType $fax;

    public NumberPresentationFormat $numberFormat;
}
