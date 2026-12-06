# Chat Session Context - Chip Foundry Services Website

## Date: December 19, 2025

---

## PROJECT OVERVIEW

Building and maintaining a semiconductor knowledge base website at **chipfoundryservices.com**

---

## SERVER ACCESS

```bash
# SSH to server
ssh -i /home/m/Downloads/LightsailDefaultKey-us-east-1.pem bitnami@98.86.220.145

# Server details
- Platform: Bitnami/nginx on AWS Lightsail
- IP: 98.86.220.145
- Web root: /opt/bitnami/nginx/html/
- Main file: /opt/bitnami/nginx/html/index.html
```

---

## DATABASE ACCESS

```bash
# MySQL connection
mysql -u root -p'fOm7eS:DyRW0' chipfoundry

# Database: chipfoundry
# Table: qa_responses
# Key columns: id, keyword, response
```

### Important Database IDs:
- **ID 5**: "How to make a chip" - full chip manufacturing guide
- **ID 37**: "transformer architecture"
- **ID 68**: "math,mathematics" - advanced_topics.md (deployed Dec 19, 2025)
- **ID 1708**: "photolithography"
- **ID 2247**: "epitaxy"

---

## DEPLOYMENT WORKFLOW

### To update content in database:

```bash
# 1. Create SQL file from markdown
cd /home/m/Desktop/cfsSetup
python3 << 'PYEOF'
with open('keywords/YOUR_FILE.md', 'r') as f:
    content = f.read()
escaped = content.replace("\\", "\\\\").replace("'", "\\'").replace('"', '\\"')
sql = f"UPDATE qa_responses SET response = '{escaped}' WHERE id = YOUR_ID;"
with open('/tmp/update.sql', 'w') as f:
    f.write(sql)
PYEOF

# 2. Upload and execute
scp -i /home/m/Downloads/LightsailDefaultKey-us-east-1.pem /tmp/update.sql bitnami@98.86.220.145:/tmp/
ssh -i /home/m/Downloads/LightsailDefaultKey-us-east-1.pem bitnami@98.86.220.145 "mysql -u root -p'fOm7eS:DyRW0' chipfoundry < /tmp/update.sql"
```

### To update index.html:

```bash
# Download
scp -i /home/m/Downloads/LightsailDefaultKey-us-east-1.pem bitnami@98.86.220.145:/opt/bitnami/nginx/html/index.html /tmp/index.html

# Edit locally, then upload
scp -i /home/m/Downloads/LightsailDefaultKey-us-east-1.pem /tmp/index.html bitnami@98.86.220.145:/opt/bitnami/nginx/html/index.html
```

---

## COMPLETED FEATURES

1. **LaTeX Math Rendering** - Uses KaTeX with base64 encoding
   - Display math: `$$...$$` → `<span class="math-display" data-latex="base64">`
   - Inline math: `$...$` → `<span class="math-inline" data-latex="base64">`

2. **Markdown Table Support** - Converts `| col | col |` to HTML tables

3. **ASCII Diagram Detection** - Lines with box-drawing characters (`┌┐└┘│─▼` etc.) rendered in monospace with grey background

4. **Apple-Style Typography**:
   ```css
   font-family: -apple-system, BlinkMacSystemFont, 'SF Pro Display', 'SF Pro Text', 'Helvetica Neue', 'Helvetica', 'Arial', sans-serif;
   ```

5. **"How to make a chip"** - 18-step manufacturing flowchart (clean Apple-style, no outer border)

---

## NEXT TASK: Deploy additional mathematics content

Other math-related markdown files available for deployment:
- `mathematics.md`
- `numerical_methods.md`
- `quantum_mechanics.md`
- `fourier_optics.md`
- etc.

---

## LOCAL FILE STRUCTURE

```
/home/m/Desktop/cfsSetup/
├── keywords/
│   ├── howToMakeAChip.md    (deployed to ID 5)
│   ├── epi.md               (deployed to ID 2247)
│   └── ...
├── advanced_topics.md        (READY TO DEPLOY)
├── datasets/
└── ...
```

---

## KEY JAVASCRIPT FUNCTIONS (in index.html)

- `formatResponse(text)` - Converts markdown to HTML, handles math, tables, diagrams
- `renderMath()` - Renders KaTeX from base64-encoded data-latex attributes
- ASCII diagram detection regex: `/[┌┐└┘├┤┬┴┼─│╭╮╰╯┏┓┗┛┣┫┳┻╋━┃╔╗╚╝║═▼▲►◄●○]/`

---

## TROUBLESHOOTING NOTES

- If `&amp;` shows instead of `&`: HTML is being double-escaped
- If LaTeX backslashes disappear: Use base64 encoding
- If ASCII diagrams break into multiple blocks: Check regex includes all box-drawing chars
- If raw HTML tags show: Content has embedded HTML that needs cleaning

---

## RESUME INSTRUCTIONS FOR NEW CHAT

Say: "Deploy advanced_topics.md to the chipfoundryservices.com database. The file is at /home/m/Desktop/cfsSetup/advanced_topics.md. Use the deployment workflow documented above."
