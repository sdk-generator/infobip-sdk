<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Cc99cb7b0e48638be90df2dee94fb1aaadb95bcd09a6944a79bd00ca6a59df77AudienceUser extends DTO
{
    #[Length(min: 64, max: 64)]
    public string $email;

    #[Length(min: 64, max: 64)]
    public string $phone;
}
