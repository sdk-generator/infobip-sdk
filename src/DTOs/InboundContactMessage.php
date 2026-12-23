<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Collections\InboundContactMessageContacts;
use \InfobipSDK\Enums\Type;
use \SDKRuntime\Models\DTO;

final class InboundContactMessage extends DTO
{
    public Context $context;

    public Identity $identity;

    public Referral $referral;

    public Type $type;

    public InboundContactMessageContacts $contacts;
}
