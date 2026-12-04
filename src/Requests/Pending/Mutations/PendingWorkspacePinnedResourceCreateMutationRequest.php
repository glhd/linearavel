<?php

namespace Glhd\Linearavel\Requests\Pending\Mutations;

use Glhd\Linearavel\Connectors\LinearConnector;
use Glhd\Linearavel\Data\WorkspacePinnedResourcePayload;
use Glhd\Linearavel\Requests\LinearRequest;
use Glhd\Linearavel\Requests\PendingLinearRequest;
use Glhd\Linearavel\Responses\Mutations\WorkspacePinnedResourceCreateMutationResponse;
use Glhd\Linearavel\Support\GraphQueryBuilder;

class PendingWorkspacePinnedResourceCreateMutationRequest extends PendingLinearRequest
{
	protected const DEFAULT_ATTRIBUTES = ['lastSyncId', 'success'];

	protected const ARGUMENT_TYPES = ['input' => 'WorkspacePinnedResourceCreateInput!'];

	public function __construct(LinearConnector $connector, public array $args = [])
	{
		parent::__construct($connector, GraphQueryBuilder::make('mutation', 'workspacePinnedResourceCreate', $args, static::ARGUMENT_TYPES));
	}

	public function get(string ...$fields): WorkspacePinnedResourcePayload
	{
		return $this->response(...$fields)->resolve();
	}

	public function response(string ...$fields): WorkspacePinnedResourceCreateMutationResponse
	{
		$query = $this->query->withFields($this->normalizeFields($fields));
		
		$response = $this->connector->send(new LinearRequest(WorkspacePinnedResourceCreateMutationResponse::class, $query))->throw();
		
		assert($response instanceof WorkspacePinnedResourceCreateMutationResponse);
		
		return $response;
	}
}
