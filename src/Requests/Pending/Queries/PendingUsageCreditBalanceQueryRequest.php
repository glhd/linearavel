<?php

namespace Glhd\Linearavel\Requests\Pending\Queries;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\UsageCreditBalance;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Queries\UsageCreditBalanceQueryResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingUsageCreditBalanceQueryRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['balanceUsd'];

	protected const ARGUMENT_TYPES = [];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('query', 'usageCreditBalance', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): UsageCreditBalance
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): UsageCreditBalanceQueryResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(UsageCreditBalanceQueryResponse::class, $query))->throw();
		
		assert($response instanceof UsageCreditBalanceQueryResponse);
		
		return $response;
	}
}
