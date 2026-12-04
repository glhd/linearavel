<?php

namespace Glhd\Linearavel\Requests\Pending\Mutations;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\TeamPinnedResourcePayload;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Mutations\TeamPinnedResourceUpdateMutationResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingTeamPinnedResourceUpdateMutationRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['lastSyncId', 'success'];

	protected const ARGUMENT_TYPES = ['input' => 'TeamPinnedResourceUpdateInput!', 'id' => 'String!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('mutation', 'teamPinnedResourceUpdate', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): TeamPinnedResourcePayload
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): TeamPinnedResourceUpdateMutationResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(TeamPinnedResourceUpdateMutationResponse::class, $query))->throw();
		
		assert($response instanceof TeamPinnedResourceUpdateMutationResponse);
		
		return $response;
	}
}
