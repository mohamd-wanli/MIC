<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;

class StudentOcrController extends Controller
{
    public function scan(Request $request)
    {
        $request->validate([
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:8192',
            ],
        ]);

        $ocrUrl = config('services.mic_ocr.url');

        if (!$ocrUrl) {
            Log::error('MIC OCR URL is not configured.');

            return response()->json([
                'success' => false,
                'message' => 'خدمة قراءة الهوية غير مهيأة.',
            ], 500);
        }

        try {
            $image = $request->file('image');

            $response = Http::timeout(120)
                ->connectTimeout(10)
                ->acceptJson()
                ->attach(
                    'file',
                    file_get_contents($image->getRealPath()),
                    $image->getClientOriginalName(),
                    [
                        'Content-Type' => $image->getMimeType(),
                    ]
                )
                ->post($ocrUrl);

            if (!$response->successful()) {
                // Do not log the response body: it may contain personal data.
                Log::error('OCR service returned an error', [
                    'status' => $response->status(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'فشل استخراج البيانات من البطاقة.',
                ], 502);
            }

            $result = $response->json();

            if (
                !is_array($result) ||
                !($result['success'] ?? false) ||
                !isset($result['fields'])
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'لم يتمكن النظام من قراءة البطاقة.',
                ], 422);
            }

            return response()->json([
                'success' => true,
                'fields' => $result['fields'],
            ]);

        } catch (ConnectionException $e) {

            Log::error('OCR connection failed', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'تعذر الاتصال بخدمة قراءة البطاقات. تأكد من تشغيل OCR.',
            ], 503);

        } catch (\Throwable $e) {

            Log::error('Student OCR failed', [
                'exception' => get_class($e),
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'حدث خطأ أثناء معالجة صورة البطاقة.',
            ], 500);
        }
    }
}
