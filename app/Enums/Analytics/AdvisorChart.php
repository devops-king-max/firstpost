<?php

declare(strict_types=1);

namespace App\Enums\Analytics;

/** The charts the performance chatbot may show under an answer. The model only names one; its numbers are read on the server. */
enum AdvisorChart: string
{
    case Overview = 'overview';
    case Trend = 'trend';
    case Weekdays = 'weekdays';
    case Formats = 'formats';
    case Goals = 'goals';
    case Audience = 'audience';
    case Sources = 'sources';
    case TopPosts = 'top_posts';

    /** What the chart shows, for the model to pick from. */
    public function promptDescription(): string
    {
        return match ($this) {
            self::Overview => 'views, viewers, engagements and new follows against the previous period',
            self::Trend => 'views day by day',
            self::Weekdays => 'average views on each weekday',
            self::Formats => 'average engagements per post for each format',
            self::Goals => 'how much of each KPI goal is reached',
            self::Audience => 'share of views from followers and from people who do not follow',
            self::Sources => 'where clicks on post links came from',
            self::TopPosts => 'the posts with the most engagements',
        };
    }
}
