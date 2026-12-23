<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\AppleMfbInboundPayResponseContentLineItems;
use \InfobipSDK\Enums\AppleMfbInboundPayResponseContentType;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class AppleMfbInboundPayResponseContent extends DTO
{
    public AppleMfbInboundPayResponseContentType $type;

    public Context2 $context;

    public AppleMfbInboundPayResponseContentLineItems $lineItems;

    public bool $paid;

    #[Length(min: 1)]
    public string $requestIdentifier;

    public LineItem $total;
}
