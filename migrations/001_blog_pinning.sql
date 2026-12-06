-- Migration 001: Add blog pinning, pin ordering, and static article path support.
-- All database comments and metadata are strictly in English.

ALTER TABLE blog_posts
  ADD COLUMN pinned TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'Whether the post is pinned to top (1 = pinned, 0 = normal)' AFTER approved,
  ADD COLUMN pin_order INT NOT NULL DEFAULT 0 COMMENT 'Ascending display rank among pinned posts (1 = first)' AFTER pinned,
  ADD COLUMN custom_url VARCHAR(255) DEFAULT NULL COMMENT 'Optional static article URL path (NULL for database-rendered posts)' AFTER pin_order,
  ADD INDEX idx_blog_listing (approved, pinned, pin_order, created_at, id);

INSERT INTO blog_posts (slug, title, category, author_name, excerpt, body, approved, pinned, pin_order, custom_url, created_at)
VALUES
(
  'what-is-euv-lithography',
  'What is EUV Lithography? Complete Guide',
  'Semiconductor',
  'Kun Liu',
  'Learn how Extreme Ultraviolet (EUV) lithography works, why ASML is the only manufacturer, and how it enables 3nm and 2nm chips at TSMC, Intel, and Samsung.',
  'Static editorial guide hosted at /blog/what-is-euv-lithography.php.',
  1,
  0,
  0,
  '/blog/what-is-euv-lithography.php',
  '2026-12-03 10:00:00'
),
(
  'how-to-train-llm',
  'How to Train an LLM: Step-by-Step Guide',
  'Generative AI',
  'Michael Qiao',
  'Complete guide to training Large Language Models from scratch. Covers pre-training, fine-tuning, RLHF, data preparation, and infrastructure requirements.',
  'Static editorial guide hosted at /blog/how-to-train-llm.php.',
  1,
  0,
  0,
  '/blog/how-to-train-llm.php',
  '2026-12-03 09:00:00'
),
(
  'tsmc-vs-intel-vs-samsung',
  'TSMC vs Intel vs Samsung: Foundry Comparison',
  'Semiconductor',
  'Kun Liu',
  'Compare the top 3 semiconductor foundries: TSMC, Intel, and Samsung. Process nodes, technology, customers, market share, and the 2nm transition.',
  'Static editorial guide hosted at /blog/tsmc-vs-intel-vs-samsung.php.',
  1,
  0,
  0,
  '/blog/tsmc-vs-intel-vs-samsung.php',
  '2026-12-02 10:00:00'
)
ON DUPLICATE KEY UPDATE
  custom_url = VALUES(custom_url);
