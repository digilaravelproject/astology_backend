<?php

namespace App\Http\Controllers\Api;

use App\Helpers\ApiResponse;
use App\Http\Controllers\Controller;
use App\Services\ContactService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    /**
     * Handle Contact Us form submission.
     */
    public function store(Request $request, ContactService $contactService): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'phone' => 'required|string|max:20',
                'message' => 'required|string|max:5000',
            ]);

            $contactService->sendContactEmails($validated);

            return ApiResponse::success(
                null,
                'Thank you for contacting us. We have received your query and will get back to you soon.',
                200
            );
        } catch (ValidationException $e) {
            return ApiResponse::error('Validation failed', 422, $e->errors());
        } catch (\Exception $e) {
            return ApiResponse::error('Failed to send contact inquiry: ' . $e->getMessage(), 500);
        }
    }
}
