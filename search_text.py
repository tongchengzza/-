# -*- coding: utf-8 -*-
import os
import sys

search_terms = ['\u5e7f\u6cdb', '\u95f2\u9c7c']  # 广泛, 闲鱼

results = []
for root, dirs, files in os.walk(os.path.join('D:', os.sep, 'phpstudy_pro', 'WWW', 'public', 'views')):
    for f in files:
        if f.endswith('.html'):
            path = os.path.join(root, f)
            try:
                with open(path, 'r', encoding='utf-8') as file:
                    content = file.read()
                    for term in search_terms:
                        if term in content:
                            results.append(path)
                            break
            except Exception as e:
                pass

for r in results:
    print(r)
if not results:
    print('NONE FOUND')
