<?php

namespace LakM\CommentsAdminPanel\Console;

enum PublishStatus: string
{
    case Published = 'published';
    case Overwritten = 'overwritten';
    case Skipped = 'skipped';

    public function label(): string
    {
        return match ($this) {
            self::Published => '<fg=green;options=bold>PUBLISHED</>',
            self::Overwritten => '<fg=green;options=bold>OVERWRITTEN</>',
            self::Skipped => '<fg=yellow;options=bold>SKIPPED</>',
        };
    }
}
