<?php
declare(strict_types=1);

namespace InfobipSDK\Collections\TenDlcAiReviewRequest;

use \InfobipSDK\Enums\TenDlcUseCase;
use \TypedArray\TypedCollection;

final class UseCases extends TypedCollection
{
    protected TenDlcUseCase $type;
}
