<?php

namespace Glhd\Linearavel\Requests\Inputs;

use DateTimeInterface;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/DocumentCreateInput */
class DocumentCreateInput
{
	public function __construct(public string $title, public ?string $id = null, public ?string $icon = null, public ?string $color = null, public ?string $content = null, public ?string $projectId = null, public ?string $initiativeId = null, public ?string $teamId = null, public ?string $issueId = null, public ?string $releaseId = null, public ?string $cycleId = null, public ?string $parentOrganizationId = null, public ?string $parentDocumentId = null, public ?float $subDocumentSortOrder = null, public ?string $lastAppliedTemplateId = null, public ?string $ownerId = null, public ?float $sortOrder = null, public ?string $personalUserId = null, public ?DateTimeInterface $createdAt = null, public ?DateTimeInterface $updatedAt = null)
	{
	}
}
