<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tích hợp PayPal - Chọn sản phẩm để thanh toán</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container">
    <div class="row mt-5 mb-5">
        <div class="col-10 offset-1 mt-5">

            <!-- Thông báo thành công -->
            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>{{ $message }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Thông báo lỗi -->
            @if ($message = Session::get('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>{{ $message }}</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header bg-primary">
                    <h3 class="text-white">Chọn sản phẩm để thanh toán bằng PayPal</h3>
                </div>
                <div class="card-body">

                    <!-- Danh sách sản phẩm giả lập -->
                    <div class="row">
                        @php
                            $products = [
                                ['id' => 1, 'name' => 'Tai nghe Bluetooth', 'price' => 49.99, 'image' => 'https://phukiengiare.com/images/detailed/63/tai-nghe-bluetooth-baseus-w04-pro-1.jpg'],
                                ['id' => 2, 'name' => 'Ốp lưng iPhone', 'price' => 19.99, 'image' => 'https://static.thegioiphukien.vn/uploads/2023/12/op-likgus-trong-magsafe-iphone-13-pro-max-3-1200x1200.jpg'],
                                ['id' => 3, 'name' => 'Sạc dự phòng 10000mAh', 'price' => 29.99, 'image' => 'https://tse1.mm.bing.net/th/id/OIP.n3LwQR8zRnZunEL9IVlTjgHaHa?pid=Api&P=0&h=220'],
                                ['id' => 4, 'name' => 'Chuột không dây', 'price' => 35.50, 'image' => 'https://vitinhtranphu.com/uploads/logitech_b175.png'],
                            ];
                        @endphp

                        @foreach($products as $product)
                            <div class="col-md-3 mb-4">
                                <div class="card h-100 text-center">
                                    <img src="{{ $product['image'] }}" class="card-img-top" alt="{{ $product['name'] }}" style="height: 200px; object-fit: cover;">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">{{ $product['name'] }}</h5>
                                        <p class="card-text text-success fw-bold">${{ number_format($product['price'], 2) }}</p>
                                        <a href="{{ route('paypal.payment', ['product_id' => $product['id']]) }}"
                                           class="btn btn-success mt-auto">
                                            Thanh toán ngay
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>