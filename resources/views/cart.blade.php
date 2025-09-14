<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cart | Chica</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    @include('components.header')
    <div class="max-w-4xl mx-auto p-6 font-sans">
    <h1 class="text-3xl font-bold mb-6">Your Cart</h1>

    @if(empty($cart))
        <p class="text-gray-600">Your cart is empty.</p>
    @else
        <div class="bg-white shadow rounded-lg p-4">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Product</th>
                        <th class="py-2">Size</th>
                        <th class="py-2">Quantity</th>
                        <th class="py-2">Price</th>
                        <th class="py-2">Total</th>
                        <th class="py-2">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php $grandTotal = 0; @endphp
                    @foreach($cart as $id => $item)
                        @php $itemTotal = $item['price'] * $item['quantity']; @endphp
                        @php $grandTotal += $itemTotal; @endphp
                        <tr class="border-b">
                            <td class="py-2">{{ $item['name'] }}</td>
                            <td class="py-2">{{ $item['size'] }}</td>
                            <td class="py-2">{{ $item['quantity'] }}</td>
                            <td class="py-2">{{ number_format($item['price'], 2) }} DA</td>
                            <td class="py-2">{{ number_format($itemTotal, 2) }} DA</td>
                            <td class="py-2">
                                <form method="POST" action="{{ route('cart.remove', $id)}}">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                        Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="flex justify-end mt-6">
                <div class="text-lg font-bold">
                    Total: <span class="text-green-600">{{ number_format($grandTotal, 2) }} DA</span>
                </div>
            </div>

            <div class="flex justify-end mt-4">
                <a href="#" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Proceed to Checkout</a>
            </div>
        </div>
    @endif
</div>
    @include('components.footer')
</body>
</html>