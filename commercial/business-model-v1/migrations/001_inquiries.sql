CREATE TABLE IF NOT EXISTS inquiries (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  created_at TEXT NOT NULL,
  updated_at TEXT NOT NULL,
  name TEXT NOT NULL,
  business_email TEXT NOT NULL,
  company TEXT NOT NULL,
  role TEXT NOT NULL,
  segment TEXT NOT NULL,
  problem_category TEXT NOT NULL,
  problem_summary TEXT NOT NULL,
  timeline TEXT NOT NULL,
  engagement_range TEXT NOT NULL,
  consent_version TEXT NOT NULL,
  consent_at TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'new',
  data_classification TEXT NOT NULL DEFAULT 'non-confidential-summary',
  retention_until TEXT,
  deletion_hold INTEGER NOT NULL DEFAULT 0,
  deleted_at TEXT,
  duplicate_key TEXT NOT NULL,
  score INTEGER,
  disposition TEXT,
  reviewed_at TEXT
);
CREATE UNIQUE INDEX IF NOT EXISTS inquiries_duplicate_key
  ON inquiries(duplicate_key) WHERE status IN ('new', 'needs_discovery', 'qualified');
CREATE INDEX IF NOT EXISTS inquiries_status_created ON inquiries(status, created_at);
CREATE TABLE IF NOT EXISTS inquiry_events (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  inquiry_id INTEGER NOT NULL REFERENCES inquiries(id),
  event_at TEXT NOT NULL,
  event_type TEXT NOT NULL,
  actor TEXT NOT NULL,
  metadata_json TEXT NOT NULL DEFAULT '{}'
);
CREATE TABLE IF NOT EXISTS rate_limits (
  bucket_key TEXT NOT NULL,
  window_start INTEGER NOT NULL,
  request_count INTEGER NOT NULL,
  PRIMARY KEY (bucket_key, window_start)
);
