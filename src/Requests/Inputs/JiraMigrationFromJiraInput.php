<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/JiraMigrationFromJiraInput */
class JiraMigrationFromJiraInput
{
	public function __construct(public string $jiraStatusName, public ?string $linearStatusId = null)
	{
	}
}
