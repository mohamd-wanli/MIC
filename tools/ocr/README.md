# Phone scan test on this Windows laptop

The phone joins the Windows mobile hotspot. The laptop runs both services.
Use fictional ID details on this HTTP test connection. The full application
below can write to the configured database. Scanning alone does not save a student.

Run each command block in a separate PowerShell terminal from the project root.
Skip a service if already running. Stop a foreground process with Ctrl+C.

```powershell
$env:PADDLE_PDX_DISABLE_MODEL_SOURCE_CHECK = 'True'
C:\ocr\.venv\Scripts\python.exe -B -m uvicorn ocr_service:app --app-dir tools/ocr --host 127.0.0.1 --port 8766
```

```powershell
$env:APP_DEBUG = 'false'
$env:APP_URL = 'http://192.168.137.1:8000'
php artisan serve --host=192.168.137.1 --port=8000
```

Open http://192.168.137.1:8000/login on the phone and sign in.
Check http://192.168.137.1:8000/up to diagnose phone connectivity.
Do not run the limited mobile.php router alongside Artisan on port 8000.
If the hotspot address changes, replace it in both PowerShell settings and the URL.
Keep Laravel's MIC_OCR_URL set to http://127.0.0.1:8766/ocr.
Only Laravel communicates with PaddleOCR. The laptop has cached Arabic models
and an existing virtual environment. The optional Windows digit reader uses
the installed English OCR language and receives the image in memory.

The health endpoint indicates service availability. Check actual recognition
using a clear, upright, tightly framed image. Review all values before saving
in the normal app. Gender is manual. No images are saved by the OCR controller.
