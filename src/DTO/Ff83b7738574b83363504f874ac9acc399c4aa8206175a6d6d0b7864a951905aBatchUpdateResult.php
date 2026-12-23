<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    Ff83b7738574b83363504f874ac9acc399c4aa8206175a6d6d0b7864a951905aBatchUpdateResultErrors,
    Ff83b7738574b83363504f874ac9acc399c4aa8206175a6d6d0b7864a951905aBatchUpdateResultQuery
};
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class Ff83b7738574b83363504f874ac9acc399c4aa8206175a6d6d0b7864a951905aBatchUpdateResult extends DTO
{
    public Ff83b7738574b83363504f874ac9acc399c4aa8206175a6d6d0b7864a951905aBatchUpdateResultErrors $errors;

    public Ff83b7738574b83363504f874ac9acc399c4aa8206175a6d6d0b7864a951905aBatchUpdateResultQuery $query;

    #[Format('int32')]
    public int $status;
}
