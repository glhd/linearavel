<?php

namespace Glhd\Linearavel\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/UsageCreditGrantEdge */
class UsageCreditGrantEdge extends Data
{
	public function __construct(public Optional|UsageCreditGrant $node, public Optional|string $cursor)
	{
	}
}
