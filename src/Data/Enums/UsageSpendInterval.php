<?php

namespace Glhd\Linearavel\Data\Enums;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/enums/UsageSpendInterval */
enum UsageSpendInterval: string
{
	case none = 'none';
	case day = 'day';
	case week = 'week';
	case month = 'month';
}
