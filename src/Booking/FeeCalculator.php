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

namespace App\Booking;
use InvalidArgumentException;
class FeeCalculator
{
    private array $courts;

    public function __construct(array $courts)
    {
        $this->courts = $courts;
    }

    public function calculateBookingFee(
        string $courtId,
        string $startTime,
        int $hours
    ): float {

        if (!isset($this->courts[$courtId])) {
            throw new InvalidArgumentException('Invalid court ID.');
        }

        if ($hours < 1 || $hours > 4) {
            throw new InvalidArgumentException('Hours must be between 1 and 4.');
        }

        if (!preg_match('/^(?:[01]\d|2[0-3]):00$/', $startTime)) {
            throw new InvalidArgumentException('Invalid start time.');
        }

        $startHour = (int) substr($startTime, 0, 2);

        if ($startHour < 8 || $startHour + $hours > 22) {
            throw new InvalidArgumentException('Invalid booking time.');
        }

        $court = $this->courts[$courtId];
        $totalFee = 0.0;

        for ($i = 0; $i < $hours; $i++) {
            $currentHour = $startHour + $i;

            if ($currentHour >= 17) {
                $totalFee += $court['peakRate'];
            } else {
                $totalFee += $court['normalRate'];
            }
        }

        if ($hours >= 3) {
            $totalFee *= 0.90;
        }
        return round($totalFee, 2);
    }
}
