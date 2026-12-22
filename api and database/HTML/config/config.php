<?php
// Database settings for future API integration. Views do not open a connection.
return [
    'host' => getenv('BROKERHUB_DB_HOST') ?: 'localhost',
    'port' => getenv('BROKERHUB_DB_PORT') ?: '3306',
    'database' => getenv('BROKERHUB_DB_NAME') ?: 'brokerhub',
    'username' => getenv('BROKERHUB_DB_USER') ?: '',
    'password' => getenv('BROKERHUB_DB_PASSWORD') ?: '',
];
