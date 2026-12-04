<?php

namespace Glhd\Linearavel\Requests\Pending\Mutations;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\WorkspaceResourceSectionPayload;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Mutations\WorkspaceResourceSectionCreateMutationResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingWorkspaceResourceSectionCreateMutationRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['lastSyncId', 'success'];

	protected const ARGUMENT_TYPES = ['input' => 'WorkspaceResourceSectionCreateInput!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('mutation', 'workspaceResourceSectionCreate', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): WorkspaceResourceSectionPayload
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): WorkspaceResourceSectionCreateMutationResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(WorkspaceResourceSectionCreateMutationResponse::class, $query))->throw();
		
		assert($response instanceof WorkspaceResourceSectionCreateMutationResponse);
		
		return $response;
	}
}
