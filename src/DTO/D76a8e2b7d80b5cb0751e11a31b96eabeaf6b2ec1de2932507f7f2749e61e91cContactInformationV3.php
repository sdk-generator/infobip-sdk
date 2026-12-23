<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2ContactInformationTypeV3;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class D76a8e2b7d80b5cb0751e11a31b96eabeaf6b2ec1de2932507f7f2749e61e91cContactInformationV3 extends DTO
{
    #[Required, Length(min: 0, max: 255)]
    public string $identifier;

    public bool $primary;

    #[Length(min: 0, max: 255)]
    public string $sender;

    #[Required]
    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2ContactInformationTypeV3 $type;
}
