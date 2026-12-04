<?php

namespace Glhd\Linearavel\Requests\Pending\Queries;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\TeamPinnedResource;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Queries\TeamPinnedResourcesQueryResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;
use Illuminate\Support\Collection;

class PendingTeamPinnedResourcesQueryRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['id', 'createdAt', 'updatedAt', 'sortOrder', 'showAsCard', 'archivedAt', 'cardSortOrder'];

	protected const ARGUMENT_TYPES = ['teamId' => 'String!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('query', 'teamPinnedResources', $args, static::ARGUMENT_TYPES));
	}

	/** @returns Collection<int, TeamPinnedResource> */
	public function get(string ...$fields): Collection
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): TeamPinnedResourcesQueryResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(TeamPinnedResourcesQueryResponse::class, $query))->throw();
		
		assert($response instanceof TeamPinnedResourcesQueryResponse);
		
		return $response;
	}
}
