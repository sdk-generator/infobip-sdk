<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class N2be764ef53499e28cc8da8dff3890f0787860aba10984e520352c73612c0342bModifyEntity extends DTO
{
    #[Length(max: 255)]
    public string $entityName;
}
