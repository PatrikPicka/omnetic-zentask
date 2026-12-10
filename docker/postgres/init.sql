-- Separate database for the automated test suite (Doctrine appends "_test" in APP_ENV=test, see api/config/packages/doctrine.yaml).
CREATE DATABASE zentask_test OWNER zentask;
