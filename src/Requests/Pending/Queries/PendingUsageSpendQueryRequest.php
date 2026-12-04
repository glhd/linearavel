<?php

namespace Glhd\Linearavel\Requests\Pending\Queries;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\UsageSpendConnection;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Queries\UsageSpendQueryResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingUsageSpendQueryRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['nodes.startsAt', 'nodes.endsAt', 'nodes.amountUsd', 'nodes.sessionCount', 'nodes.feature', 'nodes.teamId', 'nodes.userId', 'nodes.loopId', 'totalAmountUsd', 'totalSessionCount'];

	protected const ARGUMENT_TYPES = ['first' => 'Int', 'after' => 'String', 'last' => 'Int', 'before' => 'String', 'startsAt' => 'DateTime!', 'endsAt' => 'DateTime!', 'groupBy' => '[UsageSpendDimension!]', 'interval' => 'UsageSpendInterval', 'timeZone' => 'String', 'filter' => 'UsageSpendFilter'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('query', 'usageSpend', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): UsageSpendConnection
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): UsageSpendQueryResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(UsageSpendQueryResponse::class, $query))->throw();
		
		assert($response instanceof UsageSpendQueryResponse);
		
		return $response;
	}
}
