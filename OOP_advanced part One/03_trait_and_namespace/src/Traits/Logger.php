<?php
declare(strict_types=1);

namespace App\Traits;

/**
 * Reusable logging behaviour that can be added to any class with "use Logger;".
 */
trait Logger
{
    /** @var string[] */
    private array $logs = [];

    public function log(string $message): void
    {
        $this->logs[] = sprintf('[%s] %s: %s', date('H:i:s'), static::class, $message);
    }

    /** @return string[] */
    public function getLogs(): array
    {
        return $this->logs;
    }
}
