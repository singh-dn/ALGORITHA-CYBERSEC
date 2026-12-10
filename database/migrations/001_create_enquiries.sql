CREATE TABLE IF NOT EXISTS {{enquiries_table}} (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    submission_key CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(254) NOT NULL,
    organisation VARCHAR(160) NOT NULL DEFAULT '',
    service VARCHAR(64) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY enquiries_submission_key (submission_key),
    KEY enquiries_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
