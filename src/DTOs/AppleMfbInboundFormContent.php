<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbInboundFormContentSelections;
use \InfobipSDK\Enums\AppleMfbInboundFormContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundFormContent extends DTO
{
    public AppleMfbInboundFormContentType $type;

    public Context2 $context;

    public bool $privateForm;

    #[Length(min: 1)]
    public string $requestIdentifier;

    #[Items(min: 1, max: 2147483647)]
    public AppleMfbInboundFormContentSelections $selections;
}
