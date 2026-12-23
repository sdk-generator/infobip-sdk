<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Collections\N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517ScenarioFlow;
use \SDKRuntime\Attributes\ResponseOnly;
use \SDKRuntime\Models\DTO;

final class N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517Scenario extends DTO
{
    public bool $default;

    public N9ac20aaa973a4193ff0ca88a25f8778624dcef15967a470e5d05a9222eb15517ScenarioFlow $flow;

    #[ResponseOnly]
    public int $key;

    public string $name;
}
