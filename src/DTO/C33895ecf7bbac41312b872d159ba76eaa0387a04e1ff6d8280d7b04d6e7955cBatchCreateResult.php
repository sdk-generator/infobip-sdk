<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\C33895ecf7bbac41312b872d159ba76eaa0387a04e1ff6d8280d7b04d6e7955cBatchCreateResultErrors;
use \SDKRuntime\Attributes\Format;
use \SDKRuntime\Models\DTO;

final class C33895ecf7bbac41312b872d159ba76eaa0387a04e1ff6d8280d7b04d6e7955cBatchCreateResult extends DTO
{
    public C33895ecf7bbac41312b872d159ba76eaa0387a04e1ff6d8280d7b04d6e7955cBatchCreateResultErrors $errors;

    #[Format('int32')]
    public int $index;

    #[Format('int32')]
    public int $status;
}
