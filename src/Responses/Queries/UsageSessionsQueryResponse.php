<?php

namespace Glhd\Linearavel\Responses\Queries;

use Glhd\Linearavel\Data\UsageSessionSpendConnection;
use Glhd\Linearavel\Responses\LinearResponse;

class UsageSessionsQueryResponse extends LinearResponse
{
	public function resolve(): UsageSessionSpendConnection
	{
		return UsageSessionSpendConnection::from($this->json('data.usageSessions'));
	}
}
