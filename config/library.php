<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Library System Configuration
    |--------------------------------------------------------------------------
    */

    // Maximum number of books a member can borrow at once (FR-07)
    'max_books_per_member' => env('LIBRARY_MAX_BOOKS_PER_MEMBER', 5),

    // Loan period in days (FR-08)
    'loan_period_days' => env('LIBRARY_LOAN_PERIOD_DAYS', 14),

    // Fine per overdue day in dollars (FR-13)
    'fine_per_day' => env('LIBRARY_FINE_PER_DAY', 1.00),

    // Maximum fine amount before blocking borrowing (FR-07)
    'max_fine_before_block' => env('LIBRARY_MAX_FINE_BEFORE_BLOCK', 50.00),
];
