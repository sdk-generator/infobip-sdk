<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InboundContactMessage\ContactArray;
use \InfobipSDK\DTOs\InboundMessage\{Context, Identity, Referral};
use \InfobipSDK\Enums\InboundMessage\Type;
use \SDKRuntime\Models\DTO;

final class InboundContactMessage extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    public ContactArray $contacts;
}
