<?php
declare(strict_types=1);

namespace InfobipSDK\DTO;

use \InfobipSDK\Enums\N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class N1d16d22c7f4e0b1058057e585daf7edad21174e9b497e154a3270b3a39cc630aAgentStatus extends DTO
{
    public N59fee77911b10cc32daa4aa3591d8ca0b6f5fe540a80b499aee90c38ff11a187AgentStatusGroup $group;

    #[Required]
    public string $id;

    public string $name;
}
