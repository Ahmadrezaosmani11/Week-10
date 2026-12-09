<?php
declare(strict_types=1);

namespace App\Models;

use App\Traits\Logger;
use InvalidArgumentException;

class Course
{
    use Logger;   // the same trait reused in a second, unrelated class

    public function __construct(private string $code, private string $title, private int $credits)
    {
        if ($credits < 1 || $credits > 6) {
            throw new InvalidArgumentException('Credits must be between 1 and 6.');
        }
        $this->log("Course created: {$code} - {$title} ({$credits} credits)");
    }

    public function getCode(): string { return $this->code; }
    public function getTitle(): string { return $this->title; }
    public function getCredits(): int { return $this->credits; }
}
