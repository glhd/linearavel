<?php

namespace Glhd\Linearavel\Responses\Queries;

use Glhd\Linearavel\Data\UsageCreditBalance;
use Glhd\Linearavel\Responses\LinearResponse;

class UsageCreditBalanceQueryResponse extends LinearResponse
{
	public function resolve(): UsageCreditBalance
	{
		return UsageCreditBalance::from($this->json('data.usageCreditBalance'));
	}
}
