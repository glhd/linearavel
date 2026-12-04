<?php

namespace Glhd\Linearavel\Requests\Inputs;

use Glhd\Linearavel\Data\Enums\UsageFeature;
use Illuminate\Support\Collection;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/inputs/UsageFeatureComparator */
class UsageFeatureComparatorInput
{
	public function __construct(
		public ?UsageFeature $eq = null,
		public ?UsageFeature $neq = null,
		/** @var iterable<UsageFeature>|Collection<int, UsageFeature> */
		public ?iterable $in = null,
		/** @var iterable<UsageFeature>|Collection<int, UsageFeature> */
		public ?iterable $nin = null
	) {
	}
}
