<?php

namespace Glhd\Linearavel\Responses\Mutations;

use Glhd\Linearavel\Data\WorkspacePinnedResourcePayload;
use Glhd\Linearavel\Responses\LinearResponse;

class WorkspacePinnedResourceCreateMutationResponse extends LinearResponse
{
	public function resolve(): WorkspacePinnedResourcePayload
	{
		return WorkspacePinnedResourcePayload::from($this->json('data.workspacePinnedResourceCreate'));
	}
}
