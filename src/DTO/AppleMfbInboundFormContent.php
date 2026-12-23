<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\AppleMfbInboundFormContentSelections;
use \InfobipSDK\Enums\AppleMfbInboundMessageContentType;
use \SDKRuntime\Attributes\{Items, Length};
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundFormContent extends DTO
{
    public AppleMfbInboundMessageContentType $type;

    public Context2 $context;

    public bool $privateForm;

    #[Length(min: 1)]
    public string $requestIdentifier;

    #[Items(min: 1, max: 2147483647)]
    public AppleMfbInboundFormContentSelections $selections;
}
