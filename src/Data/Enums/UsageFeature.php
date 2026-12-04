<?php

namespace Glhd\Linearavel\Data\Enums;

/** @see https://studio.apollographql.com/public/Linear-API/variant/current/schema/reference/enums/UsageFeature */
enum UsageFeature: string
{
	case codingAgent = 'codingAgent';
	case agentAutomation = 'agentAutomation';
	case triageAutopilot = 'triageAutopilot';
	case linearReview = 'linearReview';
}
