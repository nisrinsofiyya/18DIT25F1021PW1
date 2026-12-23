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

use App\Booking\FeeCalculator;

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['removeBooking'])) {
        $index = (int) $_POST['removeBooking'];

        if (isset($_SESSION['cart'][$index])) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }

    } elseif (isset($_POST['courtId'])) {
        $_SESSION['cart'][] = [
            'courtId' => $_POST['courtId'],
            'date' => $_POST['date'],
            'startTime' => $_POST['startTime'],
            'hours' => (int) $_POST['hours']
        ];
    }

    header('Location: cart.php');
    exit;
}

$calculator = new FeeCalculator($courts);
$totalFee = 0.0;

$pageTitle = 'My Booking Cart';
require_once __DIR__ . '/includes/header.php';
?>

<?php if (empty($_SESSION['cart'])): ?>

    <p>Your cart is empty.</p>

<?php else: ?>

    <?php foreach ($_SESSION['cart'] as $index => $item): ?>

        <?php
        $fee = $calculator->calculateBookingFee(
            $item['courtId'],
            $item['startTime'],
            (int) $item['hours']
        );

        $totalFee += $fee;
        ?>

        <div class="card mb-3">
            <div class="card-body">

                <h5>Booking <?= $index + 1 ?></h5>

                <p>
                    Court: <?= htmlspecialchars($item['courtId']) ?><br>
                    Date: <?= htmlspecialchars($item['date']) ?><br>
                    Start Time: <?= htmlspecialchars($item['startTime']) ?><br>
                    Hours: <?= htmlspecialchars((string) $item['hours']) ?><br>
                    Fee: RM <?= number_format($fee, 2) ?>
                </p>

                <form method="POST" action="cart.php">
                    <button
                        type="submit"
                        name="removeBooking"
                        value="<?= $index ?>"
                        class="btn btn-danger">
                        Remove
                    </button>
                </form>

            </div>
        </div>

    <?php endforeach; ?>

    <h4>Total Fee: RM <?= number_format($totalFee, 2) ?></h4>

<?php endif; ?>

<a href="booking_form.php" class="btn btn-primary">
    Add Another Booking
</a>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
