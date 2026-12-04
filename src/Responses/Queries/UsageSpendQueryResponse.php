<?php

namespace Glhd\Linearavel\Responses\Queries;

use Glhd\Linearavel\Data\UsageSpendConnection;
use Glhd\Linearavel\Responses\LinearResponse;

class UsageSpendQueryResponse extends LinearResponse
{
	public function resolve(): UsageSpendConnection
	{
		return UsageSpendConnection::from($this->json('data.usageSpend'));
	}
}
