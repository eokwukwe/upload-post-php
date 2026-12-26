<?php

declare(strict_types=1);

namespace Softgeng\UploadPost\Enums;

enum TotalImpressionsMetric: string
{
    case Followers = 'followers';
    case Reach = 'reach';
    case Views = 'views';
    case Impressions = 'impressions';
    case Likes = 'likes';
    case Comments = 'comments';
    case Shares = 'shares';
    case Saves = 'saves';
    case ProfileViews = 'profileViews';
    case VideoCount = 'video_count';
    case Following = 'following';
    case PinClicks = 'pin_clicks';
    case OutboundClicks = 'outbound_clicks';
}
