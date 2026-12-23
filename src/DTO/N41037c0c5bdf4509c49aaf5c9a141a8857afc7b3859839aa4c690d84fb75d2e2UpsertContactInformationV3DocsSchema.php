<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2ContactInformationTypeV3Upsert;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2UpsertContactInformationV3DocsSchema extends DTO
{
    #[Length(min: 0, max: 255)]
    public string $identifier;

    public bool $primary;

    #[Length(min: 0, max: 255)]
    public string $sender;

    public N41037c0c5bdf4509c49aaf5c9a141a8857afc7b3859839aa4c690d84fb75d2e2ContactInformationTypeV3Upsert $type;
}
