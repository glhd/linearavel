<?php

namespace Glhd\Linearavel\Requests\Pending\Mutations;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\TeamResourceSectionPayload;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Mutations\TeamResourceSectionUpdateMutationResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingTeamResourceSectionUpdateMutationRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['lastSyncId', 'success'];

	protected const ARGUMENT_TYPES = ['input' => 'TeamResourceSectionUpdateInput!', 'id' => 'String!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('mutation', 'teamResourceSectionUpdate', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): TeamResourceSectionPayload
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): TeamResourceSectionUpdateMutationResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(TeamResourceSectionUpdateMutationResponse::class, $query))->throw();
		
		assert($response instanceof TeamResourceSectionUpdateMutationResponse);
		
		return $response;
	}
}
