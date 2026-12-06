-- Chip Foundry Services Commercial Business Model V1
-- PostgreSQL Schema Migration 001: Inquiries, Events, and Rate Limits

CREATE TABLE IF NOT EXISTS schema_migrations (
    version VARCHAR(64) PRIMARY KEY,
    applied_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
);

CREATE TABLE IF NOT EXISTS inquiries (
    id BIGSERIAL PRIMARY KEY,
    created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    name VARCHAR(100) NOT NULL,
    business_email VARCHAR(160) NOT NULL,
    company VARCHAR(160) NOT NULL,
    role VARCHAR(120) NOT NULL,
    segment VARCHAR(64) NOT NULL,
    problem_category VARCHAR(64) NOT NULL,
    problem_summary TEXT NOT NULL,
    timeline VARCHAR(64) NOT NULL,
    engagement_range VARCHAR(64) NOT NULL,
    consent_version VARCHAR(32) NOT NULL,
    consent_at TIMESTAMPTZ NOT NULL,
    status VARCHAR(32) NOT NULL DEFAULT 'new',
    data_classification VARCHAR(64) NOT NULL DEFAULT 'non-confidential-summary',
    retention_until TIMESTAMPTZ,
    deletion_hold BOOLEAN NOT NULL DEFAULT FALSE,
    deleted_at TIMESTAMPTZ,
    duplicate_key VARCHAR(64) NOT NULL,
    score INTEGER,
    disposition VARCHAR(32),
    reviewed_at TIMESTAMPTZ,
    request_session_id VARCHAR(64)
);

CREATE UNIQUE INDEX IF NOT EXISTS inquiries_duplicate_key_idx
    ON inquiries(duplicate_key)
    WHERE status IN ('new', 'needs_discovery', 'qualified');

CREATE INDEX IF NOT EXISTS inquiries_email_company_idx
    ON inquiries(LOWER(business_email), LOWER(company));

CREATE INDEX IF NOT EXISTS inquiries_status_created_idx
    ON inquiries(status, created_at);

CREATE INDEX IF NOT EXISTS inquiries_disposition_idx
    ON inquiries(disposition);

CREATE TABLE IF NOT EXISTS inquiry_events (
    id BIGSERIAL PRIMARY KEY,
    inquiry_id BIGINT NOT NULL REFERENCES inquiries(id) ON DELETE CASCADE,
    event_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    event_type VARCHAR(64) NOT NULL,
    actor VARCHAR(64) NOT NULL,
    metadata_json JSONB NOT NULL DEFAULT '{}'::jsonb
);

CREATE INDEX IF NOT EXISTS inquiry_events_inquiry_id_idx
    ON inquiry_events(inquiry_id);

CREATE TABLE IF NOT EXISTS rate_limits (
    bucket_key VARCHAR(64) NOT NULL,
    window_start BIGINT NOT NULL,
    request_count INTEGER NOT NULL DEFAULT 1,
    updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
    PRIMARY KEY (bucket_key, window_start)
);

INSERT INTO schema_migrations (version, applied_at)
VALUES ('001_inquiries_pg', NOW())
ON CONFLICT (version) DO NOTHING;
