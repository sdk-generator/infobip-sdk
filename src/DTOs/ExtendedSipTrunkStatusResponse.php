<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\{SipTrunkAdminStatus, SipTrunkRegistrationStatus};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class ExtendedSipTrunkStatusResponse extends DTO
{
    public SipTrunkActionStatusResponse $actionStatus;

    #[Format('int32')]
    public int $activeCalls;

    public SipTrunkAdminStatus $adminStatus;

    public SipTrunkRegistrationStatus $registrationStatus;
}
