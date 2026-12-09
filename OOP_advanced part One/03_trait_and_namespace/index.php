<?php
// Week 6 – Trait and Namespace: a Logger trait used by two classes inside the App namespace
declare(strict_types=1);

require __DIR__ . '/src/autoload.php';   // classes are loaded automatically when first used

use App\Models\Course;
use App\Models\Student;

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

$student = new Student(1001, 'Sara Rahimi');
$web  = new Course('CS-524', 'Web Development II', 3);
$db   = new Course('CS-420', 'Database Systems', 4);
$student->enroll($web);
$student->enroll($db);

$error = '';
try {
    new Course('CS-000', 'Invalid course', 12);   // rejected by the constructor
} catch (InvalidArgumentException $ex) {
    $error = $ex->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Trait and Namespace</title>
    <link rel="stylesheet" href="../../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../../index.php">← All labs</a></p>
    <h1>Trait and Namespace</h1>
    <p class="muted">Project structure:</p>
<pre>03_trait_and_namespace/
├── index.php
└── src/
    ├── autoload.php
    ├── Traits/Logger.php        (namespace App\Traits)
    └── Models/
        ├── Student.php          (namespace App\Models, uses Logger)
        └── Course.php           (namespace App\Models, uses Logger)</pre>

    <h2>Student <?= e($student->getName()) ?> is enrolled in:</h2>
    <ul>
        <?php foreach ($student->getCourses() as $c): ?>
            <li><?= e($c->getCode()) ?> – <?= e($c->getTitle()) ?> (<?= $c->getCredits() ?> credits)</li>
        <?php endforeach; ?>
    </ul>

    <h2>Logs written by the <code>Logger</code> trait</h2>
    <table>
        <tr><th>Student object</th></tr>
        <?php foreach ($student->getLogs() as $line): ?><tr><td><code><?= e($line) ?></code></td></tr><?php endforeach; ?>
    </table>
    <table>
        <tr><th>Course CS-524 object</th></tr>
        <?php foreach ($web->getLogs() as $line): ?><tr><td><code><?= e($line) ?></code></td></tr><?php endforeach; ?>
    </table>
    <table>
        <tr><th>Course CS-420 object</th></tr>
        <?php foreach ($db->getLogs() as $line): ?><tr><td><code><?= e($line) ?></code></td></tr><?php endforeach; ?>
    </table>

    <?php if ($error !== ''): ?><div class="note">Validation example – creating a course with 12 credits failed: <?= e($error) ?></div><?php endif; ?>
</main>
</body>
</html>
