<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\YooKassaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    /**
     * Страница покупки песен
     */
    public function index(Request $request)
    {
        $user = $request->get('auth_user');
        $packages = YooKassaService::getPackages();

        return view('payment.index', compact('packages', 'user'));
    }

    /**
     * Создание платежа
     */
    public function create(Request $request, YooKassaService $yooKassa)
    {
        $request->validate([
            'songs_count' => 'required|integer|in:2,7,30',
            'contact' => 'nullable|string|max:255',
        ]);

        $user = $request->get('auth_user');
        $songsCount = (int) $request->input('songs_count');
        $contact = $request->input('contact', $user->contact);

        $result = $yooKassa->createPayment($user->user_id, $songsCount, $contact);

        if (!$result['success']) {
            return response()->json(['error' => $result['error']], 400);
        }

        return response()->json([
            'success' => true,
            'payment_url' => $result['payment_url'],
        ]);
    }

    /**
     * Страница после оплаты
     */
    public function success(Request $request, YooKassaService $yooKassa)
    {
        // Пытаемся найти последний pending платёж пользователя
        $user = $request->get('auth_user');
        $processed = false;
        $songsAdded = 0;
        
        if ($user) {
            $payment = Payment::where('user_id', $user->user_id)
                ->where('status', 'pending')
                ->latest()
                ->first();

            if ($payment) {
                $processed = $yooKassa->processSuccessfulPayment($payment->payment_id);
                if ($processed) {
                    $songsAdded = $payment->songs_count;
                }
            }
        }

        return view('payment.success', compact('processed', 'songsAdded'));
    }

    /**
     * Webhook от ЮKassa
     */
    public function webhook(Request $request, YooKassaService $yooKassa)
    {
        $data = $request->all();

        Log::info('YooKassa webhook received', $data);

        if (!isset($data['event']) || !isset($data['object']['id'])) {
            return response()->json(['error' => 'Invalid data'], 400);
        }

        $event = $data['event'];
        $paymentId = $data['object']['id'];

        if ($event === 'payment.succeeded') {
            $yooKassa->processSuccessfulPayment($paymentId);
        }

        return response()->json(['success' => true]);
    }

    /**
     * API: Проверка статуса платежа
     */
    public function checkStatus(Request $request, YooKassaService $yooKassa)
    {
        $request->validate([
            'payment_id' => 'required|string',
        ]);

        $paymentId = $request->input('payment_id');
        $result = $yooKassa->checkPayment($paymentId);

        if ($result['status'] === 'succeeded') {
            $yooKassa->processSuccessfulPayment($paymentId);
        }

        return response()->json($result);
    }
}