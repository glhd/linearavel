<?php

namespace Glhd\Linearavel\Requests\Pending\Mutations;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\TeamPinnedResourcePayload;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Mutations\TeamPinnedResourceCreateMutationResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingTeamPinnedResourceCreateMutationRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['lastSyncId', 'success'];

	protected const ARGUMENT_TYPES = ['input' => 'TeamPinnedResourceCreateInput!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('mutation', 'teamPinnedResourceCreate', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): TeamPinnedResourcePayload
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): TeamPinnedResourceCreateMutationResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(TeamPinnedResourceCreateMutationResponse::class, $query))->throw();
		
		assert($response instanceof TeamPinnedResourceCreateMutationResponse);
		
		return $response;
	}
}
