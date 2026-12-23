<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\ZbsTemplateType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AuthenticationTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    public Logo $logo;

    public Otp $otp;

    public Paragraph $securityWarning;
}
