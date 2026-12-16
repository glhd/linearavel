<?php

namespace Glhd\Linearavel\Requests\Inputs;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/DocumentContentSubscriptionFilter */
class DocumentContentSubscriptionFilterInput
{
	public function __construct(public ?IDComparatorInput $id = null, public ?IDComparatorInput $documentId = null, public ?IDComparatorInput $issueId = null, public ?IDComparatorInput $projectId = null)
	{
	}
}
