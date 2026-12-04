<?php

namespace Glhd\Linearavel\Data;

use Glhd\Linearavel\Data\Wrappers\Connection;
use Illuminate\Support\Collection;
use Spatie\LaravelData\Optional;

/**
 * @extends Connection<UsageCreditGrant>
 * @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/objects/UsageCreditGrantConnection
 */
class UsageCreditGrantConnection extends Connection
{
	public function __construct(
		/** @var Collection<int, UsageCreditGrantEdge> */
		public Optional|Collection $edges,
		/** @var Collection<int, UsageCreditGrant> */
		public Optional|Collection $nodes,
		public Optional|PageInfo $pageInfo
	) {
	}
}
