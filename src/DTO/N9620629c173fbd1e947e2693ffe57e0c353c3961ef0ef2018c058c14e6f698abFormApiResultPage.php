<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResultPageItems;
use \SDKRuntime\Models\DTO;

final class N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResultPage extends DTO
{
    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abFormApiResultPageItems $items;

    public N9620629c173fbd1e947e2693ffe57e0c353c3961ef0ef2018c058c14e6f698abPagination $pagination;
}
