<?php
declare(strict_types=1);

namespace InfobipSDK\DTOs;

use \InfobipSDK\Enums\ZbsTemplateType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class AuthenticationTemplate extends DTO
{
    #[Required]
    public ZbsTemplateType $type;

    #[Required]
    public Logo $logo;

    #[Required]
    public Otp $otp;

    #[Required]
    public Paragraph $securityWarning;
}
