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

session_start();

if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/includes/config.php';

$pageTitle = 'Court List';

require_once __DIR__ . '/includes/header.php';
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-3">Available Courts</h2>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Court ID</th>
                        <th>Court Name</th>
                        <th>Type</th>
                        <th>Normal Rate (RM)</th>
                        <th>Peak Rate (RM)</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($courts as $court): ?>
                        <tr>
                            <td><?= htmlspecialchars($court['id']) ?></td>
                            <td><?= htmlspecialchars($court['name']) ?></td>
                            <td><?= htmlspecialchars($court['type']) ?></td>
                            <td><?= number_format($court['normalRate'], 2) ?></td>
                            <td><?= number_format($court['peakRate'], 2) ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<a href="booking_form.php" class="btn btn-primary mt-3">Book a Court</a>

<a href="logout.php" class="btn btn-danger mt-3"> Logout</a>
    
<h2 class="mt-4">Calculate Booking Fee</h2>

<form method="post" class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Select Court</label>
        <select name="courtId" class="form-select" required>
            <?php foreach ($courts as $court): ?>
                <option value="<?= htmlspecialchars($court['id']) ?>">
                    <?= htmlspecialchars($court['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Start Time</label>
        <input type="time" name="startTime"
               class="form-control" required>
    </div>

    <div class="col-md-4">
        <label class="form-label">Hours</label>
        <input type="number" name="hours"
               class="form-control" min="1" max="4" required>
    </div>

    <div class="col-12">
        <button type="submit" name="calculate"
                class="btn btn-primary">
            Calculate Fee
        </button>
    </div>
</form>

<?php
if (isset($_POST['calculate'])) {
    try {
        $calculator = new \App\Booking\FeeCalculator($courts);

        $totalFee = $calculator->calculateBookingFee(
            (string) $_POST['courtId'],
            (string) $_POST['startTime'],
            (int) $_POST['hours']
        );

        echo '<div class="alert alert-success mt-3">';
        echo 'Total Booking Fee: RM ' . number_format($totalFee, 2);
        echo '</div>';

    } catch (\InvalidArgumentException $e) {
        error_log(
            date('Y-m-d H:i:s') . ' - ' . $e->getMessage() . PHP_EOL,
            3,
            __DIR__ . '/logs/app.log'
        );

        echo '<div class="alert alert-danger mt-3">';
        echo htmlspecialchars($e->getMessage());
        echo '</div>';
    }
}
?>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
