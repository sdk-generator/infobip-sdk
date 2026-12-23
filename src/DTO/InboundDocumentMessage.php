<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\Type;
use \SDKRuntime\Attributes\RequestOnly;
use \SDKRuntime\Models\DTO;

final class InboundDocumentMessage extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    #[RequestOnly]
    public string $caption;

    #[RequestOnly]
    public string $url;
}
