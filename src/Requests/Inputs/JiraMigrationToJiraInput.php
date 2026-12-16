<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/JiraMigrationToJiraInput */
class JiraMigrationToJiraInput
{
	public function __construct(public string $linearStatusId, public ?string $jiraStatusName = null)
	{
	}
}
