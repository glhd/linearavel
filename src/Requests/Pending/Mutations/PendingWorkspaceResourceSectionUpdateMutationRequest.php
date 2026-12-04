<?php

namespace Glhd\Linearavel\Requests\Pending\Mutations;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\WorkspaceResourceSectionPayload;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Mutations\WorkspaceResourceSectionUpdateMutationResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingWorkspaceResourceSectionUpdateMutationRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['lastSyncId', 'success'];

	protected const ARGUMENT_TYPES = ['input' => 'WorkspaceResourceSectionUpdateInput!', 'id' => 'String!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('mutation', 'workspaceResourceSectionUpdate', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): WorkspaceResourceSectionPayload
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): WorkspaceResourceSectionUpdateMutationResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(WorkspaceResourceSectionUpdateMutationResponse::class, $query))->throw();
		
		assert($response instanceof WorkspaceResourceSectionUpdateMutationResponse);
		
		return $response;
	}
}
