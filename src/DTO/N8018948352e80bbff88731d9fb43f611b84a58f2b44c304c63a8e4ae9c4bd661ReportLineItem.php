<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661DeactivationType;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661ReportLineItem extends DTO
{
    #[Required]
    public string $date;

    #[Required]
    public string $destination;

    public string $newDestination;

    #[Required]
    public N8018948352e80bbff88731d9fb43f611b84a58f2b44c304c63a8e4ae9c4bd661DeactivationType $type;
}
