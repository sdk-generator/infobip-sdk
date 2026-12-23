<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N2a46bdef7a59052adf56f3586860f3d5ab1636f1aff3d3f91907d1203b8dad63BatchUpdateResultErrors;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class N2a46bdef7a59052adf56f3586860f3d5ab1636f1aff3d3f91907d1203b8dad63BatchUpdateResult extends DTO
{
    public N2a46bdef7a59052adf56f3586860f3d5ab1636f1aff3d3f91907d1203b8dad63BatchUpdateResultErrors $errors;

    public bool $isModified;

    public N2a46bdef7a59052adf56f3586860f3d5ab1636f1aff3d3f91907d1203b8dad63BatchUpdateResultQuery $query;

    #[Format('int32')]
    public int $status;
}
