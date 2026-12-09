<?php
declare(strict_types=1);

namespace App\Models;

use App\Traits\Logger;

class Student
{
    use Logger;   // the trait's properties and methods become part of this class

    /** @var Course[] */
    private array $courses = [];

    public function __construct(private int $id, private string $name)
    {
        $this->log("Student created: {$name} (ID {$id})");
    }

    public function getName(): string { return $this->name; }

    public function enroll(Course $course): void
    {
        $this->courses[] = $course;
        $this->log("Enrolled in {$course->getCode()}");
    }

    /** @return Course[] */
    public function getCourses(): array { return $this->courses; }
}
