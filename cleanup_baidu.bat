@echo off
:: 调用百度网盘清理API
curl -s "http://127.0.0.1/api/transfer/cleanup?threshold=4000&target_free=2000"
