<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IosPushNotificationConfig extends DTO
{
    #[Required]
    public string $apnsCertificateFileContent;

    #[Required]
    public string $apnsCertificateFileName;

    public string $apnsCertificatePassword;
}
