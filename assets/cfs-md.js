/* Shared CFS Markdown-to-HTML renderer for simulator KB & dynamic prose */
(function (global) {
  'use strict';

  function escHtml(s) {
    return String(s)
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;');
  }

  function escAttr(s) {
    return escHtml(s).replace(/"/g, '&quot;').replace(/'/g, '&#39;');
  }

  function defaultFlowchart(src) {
    var spec;
    try { spec = JSON.parse(src); } catch (e) {
      return '<pre class="kb-pre"><code>' + escHtml(src) + '</code></pre>';
    }
    var rows = Array.isArray(spec && spec.rows) ? spec.rows : [];
    if (!rows.length) return '<pre class="kb-pre"><code>' + escHtml(src) + '</code></pre>';
    var html = '<div class="kb-flow">';
    function node(it) {
      var tone = String((it && it.tone) || 'neutral').replace(/[^a-z]/gi, '').toLowerCase();
      return '<div class="kb-fn t-' + tone + '"><b>' + escHtml(String((it && it.title) || '')) + '</b>' +
        (it && it.sub ? '<span>' + escHtml(String(it.sub)) + '</span>' : '') + '</div>';
    }
    rows.forEach(function (r) {
      if (!r) return;
      if (r.type === 'arrow') {
        html += '<div class="kb-fa" aria-hidden="true">&#8595;</div>';
        return;
      }
      var items = (r.items || []).map(node).join('');
      if (r.type === 'group') {
        html += '<div class="kb-fg"><div class="kb-fgh"><b>' + escHtml(String(r.title || '')) + '</b>' +
          (r.note ? '<span>' + escHtml(String(r.note)) + '</span>' : '') + '</div><div class="kb-fr">' + items + '</div>' +
          (r.loop ? '<div class="kb-fl">&#8635; ' + escHtml(String(r.loop)) + '</div>' : '') + '</div>';
      } else {
        html += '<div class="kb-fr">' + items + '</div>';
      }
    });
    return html + '</div>';
  }

  function renderInline(t) {
    var codes = [];
    // 1. Protect inline code spans (`...`) first so * / _ inside code are untouched
    t = t.replace(/`([^`\n]+)`/g, function (_, code) {
      var i = codes.length;
      codes.push('<code>' + code + '</code>');
      return '\u0001C' + i + '\u0001';
    });
    // 2. Markdown links [text](url) for safe protocols / relative paths
    t = t.replace(/\[([^\]]+)\]\(((?:https?:\/\/|\/|#)[^)\s]+)\)/g, function (_, label, url) {
      var safeUrl = url.replace(/&amp;/g, '&');
      var ext = /^https?:\/\//i.test(safeUrl) ? ' target="_blank" rel="noopener noreferrer"' : '';
      return '<a href="' + escAttr(safeUrl) + '"' + ext + '>' + label + '</a>';
    });
    // 3. Bold + italic, bold, italic
    t = t.replace(/\*\*\*([^*\n]+?)\*\*\*/g, '<strong><em>$1</em></strong>');
    t = t.replace(/\*\*([\s\S]+?)\*\*/g, '<strong>$1</strong>');
    t = t.replace(/__([^_\n]+?)__/g, '<strong>$1</strong>');
    t = t.replace(/\*\*/g, '');
    // Safe italic: require non-space inside and avoid mid-word or math multiplication
    t = t.replace(/(^|[\s([{\u2014-])\*([^\s*](?:[^*\n]*?[^\s*])?)\*(?=$|[\s.,;:!?)\]}'"])/g, '$1<em>$2</em>');
    // 4. Restore inline code spans
    t = t.replace(/\u0001C(\d+)\u0001/g, function (_, i) { return codes[+i]; });
    return t;
  }

  function isTableRow(line) {
    var tr = line.trim();
    return tr.indexOf('|') !== -1 && (tr.charAt(0) === '|' || tr.split('|').length >= 3);
  }

  function isTableSep(line) {
    var tr = line.trim();
    return tr.indexOf('-') !== -1 && /^\|?[\s:|-]+\|?$/.test(tr);
  }

  function splitCells(line) {
    var clean = line.trim().replace(/\|\|+/g, '|').replace(/^\|/, '').replace(/\|$/, '');
    return clean.split('|').map(function (c) { return renderInline(c.trim()); });
  }

  function cfsMdToHtml(s, flowchartFn) {
    s = String(s || '');
    // Restore literal escaped newlines/tabs without clobbering LaTeX commands (\nabla, \nu, \text, \times)
    s = s.replace(/\r\n?/g, '\n');
    s = s.replace(/\\r\\n|\\r(?![a-zA-Z])/g, '\n');
    s = s.replace(/(?:\\n){2,}/g, '\n\n');
    s = s.replace(/\\n(?![a-zA-Z])/g, '\n');
    s = s.replace(/\\t(?![a-zA-Z])/g, '  ');
    // Repair DB entries where an old import stripped backslashes from \n\n and |\n|
    s = s.replace(/([.!?…)"'\]|]|\*\*|__)nn(?=\s*(?:\*\*|#{1,6}\s|\||[-*]\s|\d+\.\s|```|<svg|[A-Z]))/g, '$1\n\n');
    s = s.replace(/(```|<\/svg>)nn(?=\s*(?:\*\*|#{1,6}\s|\||[-*]\s|\d+\.\s|[A-Z]))/gi, '$1\n\n');
    s = s.replace(/\|n(?=\|)/g, '|\n');

    var raw = [];
    var RSENT = '\u0001R';
    var flowRenderer = typeof flowchartFn === 'function' ? flowchartFn : defaultFlowchart;

    // 1. Hold aside fenced flowcharts, SVG/HTML diagrams, bare SVGs, and fenced code blocks
    s = s.replace(/```flowchart[ \t]*\n([\s\S]*?)```/gi, function (_, code) {
      var i = raw.length;
      raw.push({ html: flowRenderer(code.trim()), figure: true });
      return '\n\n' + RSENT + i + '\u0001\n\n';
    });
    s = s.replace(/```(?:svg|html)[ \t]*\n([\s\S]*?)```/gi, function (_, code) {
      var i = raw.length;
      raw.push({ html: code.trim(), figure: true });
      return '\n\n' + RSENT + i + '\u0001\n\n';
    });
    s = s.replace(/<svg[\s\S]*?<\/svg>/gi, function (m) {
      var i = raw.length;
      raw.push({ html: m, figure: true });
      return '\n\n' + RSENT + i + '\u0001\n\n';
    });
    s = s.replace(/```[a-zA-Z0-9_+-]*[ \t]*\n([\s\S]*?)```/g, function (_, code) {
      var i = raw.length;
      raw.push({ html: '<pre class="kb-pre"><code>' + escHtml(code.replace(/\n$/, '')) + '</code></pre>', figure: false });
      return '\n\n' + RSENT + i + '\u0001\n\n';
    });
    // Strip any dangling unterminated fence marker
    s = s.replace(/```[a-zA-Z0-9_+-]*[ \t]*\n?/g, '');

    // 2. Hold aside math spans before escaping & Markdown parsing
    var math = [];
    var MSENT = '\u0001M';
    s = s.replace(/\$\$[\s\S]+?\$\$|\\\[[\s\S]+?\\\]/g, function (m) {
      var i = math.length;
      math.push(m);
      return '\n\n' + MSENT + i + '\u0001\n\n';
    });
    s = s.replace(/\\\([\s\S]+?\\\)|(?<!\$)\$(?!\$)([^$\n\r]+?)(?<!\$)\$(?!\$)/g, function (m, inner) {
      if (inner !== undefined && /^\s*\d+([.,]\d+)?\s*(k|m|b|million|billion|trillion)?\s*$/i.test(inner)) {
        return m;
      }
      var i = math.length;
      math.push(m);
      return MSENT + i + '\u0001';
    });

    // 3. Escape remaining HTML
    s = escHtml(s);

    // 4. Line-by-line block parser (handles single-newline transitions cleanly!)
    var lines = s.split('\n');
    var out = [];
    var para = [];
    var listTag = null;

    function flushPara() {
      if (para.length) {
        var joined = para.join('<br>').replace(/\|\|+/g, ' ');
        out.push('<p>' + renderInline(joined) + '</p>');
        para = [];
      }
    }
    function closeList() {
      if (listTag) {
        out.push('</' + listTag + '>');
        listTag = null;
      }
    }

    for (var i = 0; i < lines.length; i++) {
      var rawLine = lines[i];
      var tr = rawLine.trim();

      if (!tr) {
        flushPara();
        closeList();
        continue;
      }

      // Lone raw diagram/code sentinel
      if (/^\u0001R\d+\u0001$/.test(tr)) {
        flushPara();
        closeList();
        out.push(tr);
        continue;
      }

      // Lone display math sentinel
      if (/^\u0001M\d+\u0001$/.test(tr)) {
        flushPara();
        closeList();
        out.push('<div class="kb-math">' + tr + '</div>');
        continue;
      }

      // Horizontal rule: ---, ***, ___
      if (/^(?:-{3,}|\*{3,}|_{3,})$/.test(tr.replace(/\s+/g, ''))) {
        flushPara();
        closeList();
        out.push('<hr>');
        continue;
      }

      // ATX Heading (#..###### -> h2..h5)
      var hm = tr.match(/^(#{1,6})\s+(.+?)\s*#*$/);
      if (hm) {
        flushPara();
        closeList();
        var lv = Math.min(5, Math.max(2, hm[1].length + 1));
        out.push('<h' + lv + '>' + renderInline(hm[2]) + '</h' + lv + '>');
        continue;
      }

      // Pipe table
      if (isTableRow(tr) && i + 1 < lines.length && isTableSep(lines[i + 1])) {
        flushPara();
        closeList();
        var th = splitCells(tr).map(function (c) { return '<th>' + c + '</th>'; }).join('');
        i += 2;
        var rowsHtml = '';
        while (i < lines.length && lines[i].trim() && isTableRow(lines[i])) {
          rowsHtml += '<tr>' + splitCells(lines[i]).map(function (c) { return '<td>' + c + '</td>'; }).join('') + '</tr>';
          i++;
        }
        i--;
        out.push('<div class="kb-tablewrap"><table class="kb-table"><thead><tr>' + th + '</tr></thead><tbody>' + rowsHtml + '</tbody></table></div>');
        continue;
      }

      // Blockquote (&gt; ...)
      var bqm = tr.match(/^&gt;\s?(.*)$/);
      if (bqm) {
        flushPara();
        closeList();
        var bqLines = [bqm[1]];
        while (i + 1 < lines.length) {
          var nextBq = lines[i + 1].trim().match(/^&gt;\s?(.*)$/);
          if (!nextBq) break;
          bqLines.push(nextBq[1]);
          i++;
        }
        out.push('<blockquote><p>' + renderInline(bqLines.join('<br>')) + '</p></blockquote>');
        continue;
      }

      // Unordered list (-, *, +, •)
      var ulm = rawLine.match(/^\s*(?:[-*+•])\s+(.+)$/);
      if (ulm) {
        flushPara();
        if (listTag !== 'ul') {
          closeList();
          out.push('<ul>');
          listTag = 'ul';
        }
        out.push('<li>' + renderInline(ulm[1].trim()) + '</li>');
        continue;
      }

      // Ordered list (1. or 1))
      var olm = rawLine.match(/^\s*\d+[.)]\s+(.+)$/);
      if (olm) {
        flushPara();
        if (listTag !== 'ol') {
          closeList();
          out.push('<ol>');
          listTag = 'ol';
        }
        out.push('<li>' + renderInline(olm[1].trim()) + '</li>');
        continue;
      }

      // Regular paragraph line
      closeList();
      para.push(tr);
    }
    flushPara();
    closeList();

    var html = out.join('');

    // 5. Restore math spans (repair known FinFET/epsilon DB artifacts too)
    html = html.replace(/\u0001M(\d+)\u0001/g, function (_, idx) {
      var code = math[+idx]
        .replace(/F\s*\\in\s*\\mathrm\{FET\}/g, '\\mathrm{FinFET}')
        .replace(/(?<![a-zA-Z\\])silon(?=[_\s}])/g, '\\epsilon');
      return escHtml(code);
    });

    // 6. Restore raw diagram/code blocks
    html = html.replace(/<p>\s*\u0001R(\d+)\u0001\s*<\/p>/g, function (_, idx) {
      var e = raw[+idx];
      return e.figure ? '<figure class="kb-figure">' + e.html + '</figure>' : e.html;
    });
    html = html.replace(/\u0001R(\d+)\u0001/g, function (_, idx) {
      var e = raw[+idx];
      return e.figure ? '<figure class="kb-figure">' + e.html + '</figure>' : e.html;
    });

    return html;
  }

  global.cfsMdToHtml = cfsMdToHtml;
})(window);
