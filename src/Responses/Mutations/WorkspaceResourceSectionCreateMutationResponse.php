<?php

namespace Glhd\Linearavel\Responses\Mutations;

use Glhd\Linearavel\Data\WorkspaceResourceSectionPayload;
use Glhd\Linearavel\Responses\LinearResponse;

class WorkspaceResourceSectionCreateMutationResponse extends LinearResponse
{
	public function resolve(): WorkspaceResourceSectionPayload
	{
		return WorkspaceResourceSectionPayload::from($this->json('data.workspaceResourceSectionCreate'));
	}
}
