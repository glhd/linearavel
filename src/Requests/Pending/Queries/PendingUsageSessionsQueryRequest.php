<?php

namespace Glhd\Linearavel\Requests\Pending\Queries;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\UsageSessionSpendConnection;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Queries\UsageSessionsQueryResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingUsageSessionsQueryRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['nodes.id', 'nodes.startedAt', 'nodes.lastActivityAt', 'nodes.feature', 'nodes.amountUsd', 'nodes.totalAmountUsd', 'nodes.teamId', 'nodes.userId', 'nodes.loopId', 'nodes.issueId', 'nodes.agentSessionId'];

	protected const ARGUMENT_TYPES = ['first' => 'Int', 'after' => 'String', 'last' => 'Int', 'before' => 'String', 'startsAt' => 'DateTime!', 'endsAt' => 'DateTime!', 'filter' => 'UsageSpendFilter'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('query', 'usageSessions', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): UsageSessionSpendConnection
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): UsageSessionsQueryResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(UsageSessionsQueryResponse::class, $query))->throw();
		
		assert($response instanceof UsageSessionsQueryResponse);
		
		return $response;
	}
}
