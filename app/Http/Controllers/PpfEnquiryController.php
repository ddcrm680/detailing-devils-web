<?php

namespace App\Http\Controllers;

use App\Services\Franchise\PhoneNumberNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PpfEnquiryController extends Controller
{
    public function store(Request $request, PhoneNumberNormalizer $phones): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:50'],
            'car' => ['nullable', 'string', 'max:120'],
            'message' => ['nullable', 'string', 'max:4000'],
            'service' => ['required', 'in:PPF'],
            'gclid' => ['nullable', 'string', 'max:500'],
            'source' => ['nullable', 'string', 'max:2048'],
            'page' => ['required', 'in:PPF'],
            'timestamp' => ['required', 'date'],
        ]);
        $digits = preg_replace('/\s+/', '', $data['phone']);
        if (preg_match('/\A[6-9][0-9]{9}\z/', $digits)) {
            $digits = '+91'.$digits;
        } elseif (preg_match('/\A91[6-9][0-9]{9}\z/', $digits)) {
            $digits = '+'.$digits;
        }
        $phone = $phones->normalizeMobile($digits);
        if ($phone === null) {
            throw ValidationException::withMessages(['phone' => 'Enter a valid mobile number, including its country code when outside India.']);
        }
        $data['phone'] = $phone;
        $data['name'] = trim($data['name']);
        if ($data['name'] === '') {
            throw ValidationException::withMessages(['name' => 'Enter your name.']);
        }
        try {
            $summary = [];
            foreach ([
                'Vehicle' => $data['car'] ?? null,
                'Interested in' => 'PPF',
                'Message' => $data['message'] ?? null,
                'Campaign source' => $data['source'] ?? null,
                'GCLID' => $data['gclid'] ?? null,
                'Page' => $data['page'] ?? null,
                'Timestamp' => $data['timestamp'] ?? null,
            ] as $label => $value) {
                if (filled($value)) {
                    $value = str_replace(["\r\n", "\r"], "\n", trim($value));
                    // Indent continuation lines so customer text cannot become another field.
                    $summary[] = $label.': '.str_replace("\n", "\n  ", $value);
                }
            }
            $inserted = DB::table('tbl_SaveContactForm7_8')->insert([
                'first_name' => $data['name'],
                'last_name' => null,
                'your_phone' => $data['phone'],
                'city' => $data['city'] ?? null,
                'car_model' => $data['car'] ?? null,
                'interested_in' => 'PPF',
                'TypeMessage' => implode("\n", $summary),
                'source' => 'website-ppf',
                'query_type' => 'service-enquiry',
                'created_on' => now()->toDateTimeString(),
            ]);
            if (! $inserted) {
                throw new RuntimeException('PPF enquiry insert returned false.');
            }

            return response()->json(['success' => true, 'created' => true]);
        } catch (Throwable $exception) {
            Log::warning('PPF website save failed.', ['exception' => $exception::class]);

            return response()->json(['success' => false, 'message' => 'Your website copy could not be saved. Please contact us before submitting again.'], 503);
        }
    }
}
