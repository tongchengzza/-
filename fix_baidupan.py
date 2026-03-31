#!/usr/bin/env python3
import re

filepath = r'D:\phpstudy_pro\WWW\extend\netdisk\pan\BaiduPan.php'

with open(filepath, 'rb') as f:
    content = f.read()

# Decode as gbk
text = content.decode('gbk', errors='ignore')

# Fix 1: Add initialization of allFilesAreAds and adFilePaths
# Find the line with folderName default
marker = "$folderName = '/\u9ed8\u8ba4\u8f6c\u5b58\u6587\u4ef6';"
if marker in text:
    idx = text.index(marker)
    # Find the closing brace after this
    end_idx = text.index('}', idx)
    insert_after = end_idx + 1
    init_code = """

        // init ad detection vars
        $allFilesAreAds = true;
        $adFilePaths = [];"""
    text = text[:insert_after] + init_code + text[insert_after:]
    print("Fix 1 applied")
else:
    print("Marker not found, searching...")
    # Search for something similar
    idx = text.find('\u9ed8\u8ba4\u8f6c\u5b58')
    print(f"Found at idx {idx}: {repr(text[idx:idx+100] if idx >= 0 else 'NOT FOUND')}")

with open(filepath, 'wb') as f:
    f.write(text.encode('gbk'))

print("Done")
