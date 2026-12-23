<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\FormApiResultPageItems;
use \SDKRuntime\Models\DTO;

final class FormApiResultPage extends DTO
{
    public FormApiResultPageItems $items;

    public Pagination $pagination;
}
