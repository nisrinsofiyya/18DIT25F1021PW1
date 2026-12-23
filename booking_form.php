<?php
/*
 * Full Name: Nurnisrin Sofiyya binti Hasan
 * Student Reg. Number: 18DIT25F1021
 * Class: DIT4B
 * Track & Group: SW4_G1
 * Course: DFP40443 - Full Stack Web Development
 * Assessment: Practical Work 1
 * Academic Session: Session II : 2026/2027
 */

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/config.php';

if (
    $_SERVER['REQUEST_METHOD'] === 'POST' &&
    isset($_POST['courtId']) &&
    isset($courts[$_POST['courtId']])
) {
    setcookie('preferred_court', $_POST['courtId'], [
        'expires' => time() + (30 * 24 * 60 * 60),
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
}
$errors = [];
$success = false;

$courtId = '';
$bookingDate = '';
$startTime = '';
$hours = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $courtId = trim((string) filter_input(INPUT_POST, 'courtId'));
    $bookingDate = trim((string) filter_input(INPUT_POST, 'date'));
    $startTime = trim((string) filter_input(INPUT_POST, 'startTime'));

    $hours = filter_input(INPUT_POST, 'hours', FILTER_VALIDATE_INT);

    if (!isset($courts[$courtId])) {
        $errors[] = 'Please select a valid court.';
    }

    $dateObject = DateTime::createFromFormat('!Y-m-d', $bookingDate);

    if (
        !$dateObject ||
        $dateObject->format('Y-m-d') !== $bookingDate ||
        $bookingDate < date('Y-m-d')
    ) {
        $errors[] = 'Please select a valid date that is not in the past.';
    }

    if (!preg_match('/^(?:0[8-9]|1[0-9]|2[0-2]):00$/', $startTime)) {
        $errors[] = 'Start time must be a full hour between 08:00 and 22:00.';
    }

    if ($hours === false || $hours === null || $hours < 1 || $hours > 4) {
        $errors[] = 'Booking hours must be between 1 and 4.';
    }

    if (
        preg_match('/^(?:0[8-9]|1[0-9]|2[0-2]):00$/', $startTime) &&
        is_int($hours) &&
        $hours >= 1 &&
        $hours <= 4
    ) {
        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour + $hours > 22) {
            $errors[] = 'Booking must end by 22:00.';
        }
    }

    $success = empty($errors);
}

$pageTitle = 'Booking Form';
require_once __DIR__ . '/includes/header.php';
?>

<?php if (!empty($errors)): ?>
    <div class="alert alert-danger">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?= htmlspecialchars($error) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div class="alert alert-success">
        Booking details are valid!
    </div>

    <form action="cart.php" method="POST">
        <input type="hidden" name="courtId"
               value="<?= htmlspecialchars($courtId) ?>">

        <input type="hidden" name="date"
               value="<?= htmlspecialchars($bookingDate) ?>">

        <input type="hidden" name="startTime"
               value="<?= htmlspecialchars($startTime) ?>">

        <input type="hidden" name="hours"
               value="<?= htmlspecialchars((string) $hours) ?>">

        <button type="submit" class="btn btn-success">
            Add to Cart
        </button>
    </form>
<?php endif; ?>

<form method="post">

    <div class="mb-3">
        <label class="form-label">Select Court</label>

        <select name="courtId" class="form-select" required>
            <option value="">Choose Court</option>

            <?php foreach ($courts as $court): ?>
       <option
             value="<?= htmlspecialchars($court['id']) ?>"
             <?= $courtId !== ''
             ? ($courtId === $court['id'] ? 'selected' : '')
             : (($_COOKIE['preferred_court'] ?? '') === $court['id'] ? 'selected' : '') ?>>
             <?= htmlspecialchars($court['name']) ?>
       </option>
            <?php endforeach; ?>

        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Booking Date</label>
        <input type="date"
               name="date"
               class="form-control"
               value="<?= htmlspecialchars($bookingDate) ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Start Time</label>
        <input type="time"
               name="startTime"
               class="form-control"
               step="3600"
               value="<?= htmlspecialchars($startTime) ?>"
               required>
    </div>

    <div class="mb-3">
        <label class="form-label">Number of Hours</label>
        <input type="number"
               name="hours"
               class="form-control"
               min="1"
               max="4"
               value="<?= htmlspecialchars((string) $hours) ?>"
               required>
    </div>

    <button type="submit" class="btn btn-primary">
        Validate Booking
    </button>

</form>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
