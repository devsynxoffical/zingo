# Usage: python3 scripts/minify_css.py public/assets/css/style.css public/assets/css/style.min.css
# The site loads style.min.css. After editing style.css, run this to regenerate it.
# Conservative CSS minifier: removes comments and redundant whitespace only.
# Never touches ':' (descendant + pseudo selectors) or content inside strings.
import re, sys
src = open(sys.argv[1], encoding='utf-8').read()
out, i, n = [], 0, len(src)
while i < n:
    c = src[i]
    if c in '"\'':                      # copy strings verbatim
        j = i + 1
        while j < n and src[j] != c:
            j += 2 if src[j] == '\\' else 1
        out.append(src[i:j+1]); i = j + 1; continue
    if src.startswith('/*', i):         # drop comments (keep /*! license */)
        j = src.find('*/', i + 2); j = n if j < 0 else j + 2
        if src.startswith('/*!', i): out.append(src[i:j])
        i = j; continue
    out.append(c); i += 1
s = ''.join(out)
# split on strings again so whitespace collapsing never touches them
parts = re.split(r'("(?:\\.|[^"\\])*"|\'(?:\\.|[^\'\\])*\')', s)
for k in range(0, len(parts), 2):
    t = re.sub(r'\s+', ' ', parts[k])
    t = re.sub(r'\s*([{};,>])\s*', r'\1', t)   # safe around these
    t = t.replace(';}', '}')
    parts[k] = t
open(sys.argv[2], 'w', encoding='utf-8').write(''.join(parts).strip() + '\n')
