<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\PegasusSipTrunkType;
use \SDKRuntime\Models\DTO;

final class SipTrunkAuthenticatedResetPasswordResponse extends DTO
{
    public PegasusSipTrunkType $type;

    public SipTrunkAuthenticationWithCredentials $authentication;
}
