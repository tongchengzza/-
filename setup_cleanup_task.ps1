# 百度网盘自动清理任务设置脚本
# 以管理员身份运行此脚本

$taskName = "百度网盘自动清理"
$scriptPath = "D:\phpstudy_pro\WWW\cleanup_baidu.bat"

# 检查是否已存在同名任务
$existingTask = Get-ScheduledTask -TaskName $taskName -ErrorAction SilentlyContinue
if ($existingTask) {
    Write-Host "任务已存在，正在删除旧任务..."
    Unregister-ScheduledTask -TaskName $taskName -Confirm:$false
}

# 创建动作 - 执行批处理文件
$action = New-ScheduledTaskAction -Execute "cmd.exe" -Argument "/c `"$scriptPath`""

# 创建触发器 - 每天凌晨3点执行
$trigger = New-ScheduledTaskTrigger -Daily -At "3:00AM"

# 创建任务设置
$settings = New-ScheduledTaskSettingsSet -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries -StartWhenAvailable

# 注册任务
Register-ScheduledTask -TaskName $taskName -Action $action -Trigger $trigger -Settings $settings -Description "百度网盘空间不足时自动清理最老文件，阈值4000GB，释放2000GB"

Write-Host ""
Write-Host "任务设置完成！"
Write-Host "任务名称: $taskName"
Write-Host "执行时间: 每天凌晨3点"
Write-Host "脚本路径: $scriptPath"
Write-Host ""
Write-Host "如需修改执行时间，可使用以下命令查看:"
Write-Host "  Get-ScheduledTask -TaskName '$taskName' | Get-ScheduledTaskTrigger"
Write-Host ""
Write-Host "如需立即执行清理，可运行:"
Write-Host "  Start-ScheduledTask -TaskName '$taskName'"
Write-Host "或直接运行:"
Write-Host "  $scriptPath"
