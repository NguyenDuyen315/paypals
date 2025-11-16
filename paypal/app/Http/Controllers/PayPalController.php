<?php

namespace App\Http\Controllers;

use Srmklive\PayPal\Services\PayPal as PayPalClient;
use Illuminate\Http\Request;

class PayPalController extends Controller
{
    /**
     * Hiển thị trang chọn sản phẩm
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        return view('paypal');
    }

    /**
     * Tạo thanh toán PayPal dựa trên product_id
     *
     * @param \Illuminate\Http\Request $request
     * @param int|null $product_id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function payment(Request $request, $product_id = null)
    {
        // Danh sách sản phẩm giả lập (nên thay bằng DB sau)
        $products = [
            1 => ['name' => 'Tai nghe Bluetooth', 'price' => 49.99],
            2 => ['name' => 'Ốp lưng iPhone', 'price' => 19.99],
            3 => ['name' => 'Sạc dự phòng 10000mAh', 'price' => 29.99],
            4 => ['name' => 'Chuột không dây', 'price' => 35.50],
        ];

        // Kiểm tra product_id hợp lệ
        if (!$product_id || !isset($products[$product_id])) {
            return redirect()
                ->route('paypal')
                ->with('error', 'Sản phẩm không hợp lệ.');
        }

        $product = $products[$product_id];

        // Khởi tạo PayPal client
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        // Tạo order với giá sản phẩm
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('paypal.payment.success'),
                "cancel_url" => route('paypal.payment.cancel'),
            ],
            "purchase_units" => [
                0 => [
                    "description" => $product['name'], // Thêm mô tả sản phẩm
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => number_format($product['price'], 2, '.', '') // Giá chính xác
                    ]
                ]
            ]
        ]);

        // Xử lý response từ PayPal
        if (isset($response['id']) && $response['id'] != null) {
            foreach ($response['links'] as $link) {
                if ($link['rel'] == 'approve') {
                    return redirect()->away($link['href']);
                }
            }

            return redirect()
                ->route('paypal')
                ->with('error', 'Có lỗi xảy ra khi tạo thanh toán.');
        } else {
            return redirect()
                ->route('paypal')
                ->with('error', $response['message'] ?? 'Có lỗi xảy ra.');
        }
    }

    /**
     * Xử lý khi hủy thanh toán
     *
     * @return \Illuminate\Http\RedirectResponse
     */
    public function paymentCancel()
    {
        return redirect()
            ->route('paypal')
            ->with('error', 'Bạn đã hủy giao dịch.');
    }

    /**
     * Xử lý khi thanh toán thành công
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function paymentSuccess(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request['token']);

        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            return redirect()
                ->route('paypal')
                ->with('success', 'Giao dịch thành công!');
        } else {
            return redirect()
                ->route('paypal')
                ->with('error', $response['message'] ?? 'Có lỗi xảy ra khi xác nhận thanh toán.');
        }
    }
}