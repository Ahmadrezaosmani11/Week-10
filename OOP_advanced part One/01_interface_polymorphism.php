<?php
// Week 6 – Interface and Polymorphism: one contract (Notifier), different behaviours
declare(strict_types=1);

function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }

interface Notifier
{
    public function send(string $message): string;     // contract: every notifier can send a message
    public function channel(): string;
}

class EmailNotifier implements Notifier
{
    public function __construct(private string $address = 'student@example.com') {}

    public function channel(): string { return 'Email'; }

    public function send(string $message): string
    {
        return "Email to {$this->address}: {$message}";
    }
}

class SmsNotifier implements Notifier
{
    public function __construct(private string $phone = '+93700123456') {}

    public function channel(): string { return 'SMS'; }

    public function send(string $message): string
    {
        $short = mb_strlen($message) > 60 ? mb_substr($message, 0, 57) . '...' : $message;   // SMS is short
        return "SMS to {$this->phone}: {$short}";
    }
}

// Polymorphism: this function depends on the Notifier interface, not on a concrete class.
function notifyUser(Notifier $notifier, string $message): string
{
    return $notifier->send($message);
}

$message = isset($_POST['message']) && is_string($_POST['message']) ? trim($_POST['message']) : '';
$error = '';
$outputs = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($message === '') {
        $error = 'Please type a message.';
    } elseif (mb_strlen($message) > 300) {
        $error = 'Message is too long (maximum 300 characters).';
    } else {
        // The same function works with both implementations
        foreach ([new EmailNotifier(), new SmsNotifier()] as $notifier) {
            $outputs[] = [$notifier->channel(), notifyUser($notifier, $message)];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Interface and Polymorphism</title>
    <link rel="stylesheet" href="../assets/style.css">
</head>
<body>
<main class="card">
    <p class="back"><a href="../index.php">← All labs</a></p>
    <h1>Interface and Polymorphism</h1>
    <p class="muted"><code>EmailNotifier</code> and <code>SmsNotifier</code> both <code>implements Notifier</code>. <code>notifyUser(Notifier $n, ...)</code> accepts either one.</p>

    <?php if ($error !== ''): ?><div class="error"><?= e($error) ?></div><?php endif; ?>
    <form method="post" action="">
        <label for="message">Message</label>
        <textarea id="message" name="message" rows="3"><?= e($message) ?></textarea>
        <button type="submit">Send through all notifiers</button>
    </form>

    <?php if ($outputs !== []): ?>
        <h2>Result</h2>
        <table>
            <tr><th>Channel</th><th>Output of <code>notifyUser()</code></th></tr>
            <?php foreach ($outputs as [$channel, $text]): ?>
                <tr><td><?= e($channel) ?></td><td><?= e($text) ?></td></tr>
            <?php endforeach; ?>
        </table>
    <?php endif; ?>

    <h2>Explanation</h2>
    <div class="note">
        <strong>Polymorphism</strong> means "many forms": the caller uses one contract (<code>Notifier::send()</code>) and each object responds in its own way.
        A new class such as <code>PushNotifier</code> could be added without changing <code>notifyUser()</code> – this is loose coupling.
    </div>
</main>
</body>
</html>
