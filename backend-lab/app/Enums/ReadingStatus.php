<?php

namespace App\Enums;

enum ReadingStatus: string
{
    case WantToRead = 'want_to_read';
    case Reading = 'reading';
    case Completed = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::WantToRead => 'Want to read',
            self::Reading => 'Reading',
            self::Completed => 'Completed',
        };
    }
}
