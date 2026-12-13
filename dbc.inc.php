<?php
/**
 * Database connection.
 *
 * The application requires the mysqli extension. The removed ext/mysql
 * fallback is intentionally not used on supported PHP versions.
 */
if (!extension_loaded('mysqli')) {
    throw new RuntimeException(
        'The mysqli PHP extension is required. Please enable mysqli in PHP.'
    );
}

// Keep mysqli errors in the application's existing false/error handling flow.
mysqli_report(MYSQLI_REPORT_OFF);

$dbs = mysqli_init();
if ($dbs === false) {
    throw new RuntimeException('Unable to initialize the MySQLi driver.');
}

if (!$dbs->real_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DB_NAME, (int) DB_PORT)) {
    $error = $dbs->connect_error ?: 'Unknown database connection error';
    throw new RuntimeException('Error connecting to database: ' . $error);
}

if (!$dbs->set_charset('utf8mb4')) {
    $error = $dbs->error ?: 'Unable to set the database character set';
    throw new RuntimeException($error);
}
