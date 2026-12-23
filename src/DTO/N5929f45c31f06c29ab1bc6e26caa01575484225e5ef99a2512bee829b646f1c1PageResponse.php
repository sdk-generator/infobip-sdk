<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageResponseResults;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageResponse extends DTO
{
    #[Required]
    public N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageInfo $paging;

    #[Required]
    public N5929f45c31f06c29ab1bc6e26caa01575484225e5ef99a2512bee829b646f1c1PageResponseResults $results;
}
