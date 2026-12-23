<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bApplication extends DTO
{
    #[Required, Length(max: 255)]
    public string $applicationId;

    #[Length(max: 255)]
    public string $applicationName;
}
