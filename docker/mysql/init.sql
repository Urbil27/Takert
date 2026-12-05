-- Runs only when the MySQL volume is created for the first time.
CREATE DATABASE IF NOT EXISTS takert_testing;
GRANT ALL PRIVILEGES ON takert_testing.* TO 'takert'@'%';
