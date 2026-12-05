<?php
date_default_timezone_set('Asia/Manila');
// PayMongo secret key (free test key from dashboard.paymongo.com, starts with sk_test_).
// Leave empty to use DEMO payment mode.
define('PAYMONGO_SECRET', '');
// Reservation fee in pesos (never more than the service price).
define('RESERVATION_FEE', 100);
