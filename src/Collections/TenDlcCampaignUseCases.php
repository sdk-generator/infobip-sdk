<?php
declare(strict_types=1);

namespace InfobipSDK\Collections;

use \InfobipSDK\Enums\TenDlcUseCase;
use \TypedArray\TypedCollection;

final class TenDlcCampaignUseCases extends TypedCollection
{
    protected TenDlcUseCase $type;
}
