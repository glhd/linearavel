<?php

namespace Glhd\Linearavel\Requests\Pending\Mutations;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\WorkspacePinnedResourcePayload;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Mutations\WorkspacePinnedResourceUpdateMutationResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingWorkspacePinnedResourceUpdateMutationRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['lastSyncId', 'success'];

	protected const ARGUMENT_TYPES = ['input' => 'WorkspacePinnedResourceUpdateInput!', 'id' => 'String!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('mutation', 'workspacePinnedResourceUpdate', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): WorkspacePinnedResourcePayload
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): WorkspacePinnedResourceUpdateMutationResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(WorkspacePinnedResourceUpdateMutationResponse::class, $query))->throw();
		
		assert($response instanceof WorkspacePinnedResourceUpdateMutationResponse);
		
		return $response;
	}
}
