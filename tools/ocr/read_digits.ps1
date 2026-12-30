$ErrorActionPreference='Stop'
Add-Type -AssemblyName System.Runtime.WindowsRuntime
$null=[Windows.Media.Ocr.OcrEngine,Windows.Foundation,ContentType=WindowsRuntime]
$null=[Windows.Graphics.Imaging.BitmapDecoder,Windows.Foundation,ContentType=WindowsRuntime]
$null=[Windows.Graphics.Imaging.SoftwareBitmap,Windows.Foundation,ContentType=WindowsRuntime]
$null=[Windows.Globalization.Language,Windows.Foundation,ContentType=WindowsRuntime]
$asTask=[System.WindowsRuntimeSystemExtensions].GetMethods() | Where-Object { $_.Name -eq 'AsTask' -and $_.IsGenericMethod -and $_.GetParameters().Count -eq 1 -and $_.GetGenericArguments().Count -eq 1 } | Select-Object -First 1
function Read-Operation($op,$type) {
 $task=$asTask.MakeGenericMethod($type).Invoke($null,@($op))
 return ,$task.GetAwaiter().GetResult()
}
$bytes=[Convert]::FromBase64String([Console]::In.ReadToEnd())
$stream=[System.IO.WindowsRuntimeStreamExtensions]::AsRandomAccessStream([IO.MemoryStream]::new($bytes))
$decoder=Read-Operation ([Windows.Graphics.Imaging.BitmapDecoder]::CreateAsync($stream)) ([Windows.Graphics.Imaging.BitmapDecoder])
$bmp=Read-Operation ($decoder.GetSoftwareBitmapAsync()) ([Windows.Graphics.Imaging.SoftwareBitmap])
$engine=[Windows.Media.Ocr.OcrEngine]::TryCreateFromLanguage([Windows.Globalization.Language]::new('en-US'))
$result=Read-Operation ($engine.RecognizeAsync($bmp)) ([Windows.Media.Ocr.OcrResult])
foreach($line in $result.Lines) {
 $box=@($line.Words)[0].BoundingRect
 $digits=$line.Text -replace '[^0-9./ -]',''
 if($digits -match '[0-9]'){Write-Output ("{0}|{1}" -f [int]($box.Y+$box.Height/2),$digits)}
}
