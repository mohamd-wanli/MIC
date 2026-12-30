#Requires -RunAsAdministrator
param([switch]$Undo)
$ErrorActionPreference = 'Stop'
$php = 'C:\xampp\php\php.exe'
$tag = 'MIC-Hotspot-8000'
$address = '192.168.137.1'
$phone = '192.168.137.207'
$state = Join-Path $env:ProgramData 'MIC-Hotspot-8000.json'
if ($Undo) {
    if (!(Test-Path -LiteralPath $state)) { throw 'No saved MIC firewall settings.' }
    $previous = Get-Content -Raw -LiteralPath $state | ConvertFrom-Json
    foreach ($name in $previous.Blocks) {
        Set-NetFirewallRule -Name $name -LocalPort Any
    }
    Get-NetFirewallRule -Group $tag -ErrorAction SilentlyContinue | Remove-NetFirewallRule
    Remove-Item -LiteralPath $state
    return
}
if (Test-Path -LiteralPath $state) { throw 'Already configured. Run with -Undo before changing settings.' }
Get-NetIPAddress -IPAddress $address -ErrorAction Stop | Out-Null
$blocks = @(Get-NetFirewallRule -DisplayName CLI -Direction Inbound -Action Block -Enabled True -ErrorAction SilentlyContinue |
    Where-Object {
        $_.Profile -eq 'Public' -and ($_ | Get-NetFirewallApplicationFilter).Program -eq $php -and
        ($_ | Get-NetFirewallPortFilter).Protocol -eq 'TCP' -and
        ($_ | Get-NetFirewallPortFilter).LocalPort -eq 'Any'
    })
@{ Blocks = @($blocks | ForEach-Object { $_.Name }) } | ConvertTo-Json | Set-Content -LiteralPath $state
$rule = @{ Group=$tag; Program=$php; Direction='Inbound'; Profile='Public'; Protocol='TCP'; LocalPort=8000 }
# Keep the existing PHP block on every other address and port.
if ($blocks.Count) {
    New-NetFirewallRule @rule -DisplayName "$tag other interfaces" -Action Block -LocalAddress '0.0.0.0-192.168.137.0','192.168.137.2-255.255.255.255','::/0' | Out-Null
    New-NetFirewallRule @rule -DisplayName "$tag other clients" -Action Block -LocalAddress $address -RemoteAddress '0.0.0.0-192.168.137.206','192.168.137.208-255.255.255.255' | Out-Null
}
New-NetFirewallRule @rule -DisplayName "$tag phone" -Action Allow -LocalAddress $address -RemoteAddress $phone | Out-Null
foreach ($block in $blocks) {
    Set-NetFirewallRule -Name $block.Name -LocalPort '1-7999','8001-65535'
}
