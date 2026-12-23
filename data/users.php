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

return [
    'admin@example.com' => [
        'password' => password_hash('admin123', PASSWORD_DEFAULT)
    ],

    'user1@example.com' => [
        'password' => password_hash('user123', PASSWORD_DEFAULT)
    ],

    'user2@example.com' => [
        'password' => password_hash('user456', PASSWORD_DEFAULT)
    ]
];