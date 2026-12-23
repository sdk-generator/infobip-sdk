<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\{
    N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponseOperators, Strings
};
use \InfobipSDK\Enums\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldTypeApiModel;
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponse extends DTO
{
    public string $createdAt;

    public string $id;

    public bool $isDefault;

    public bool $isEnabled;

    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldApiResponseOperators $operators;

    public Strings $options;

    public string $regex;

    public string $title;

    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFieldTypeApiModel $type;

    public string $updatedAt;
}
