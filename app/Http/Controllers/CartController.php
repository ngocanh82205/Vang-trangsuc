<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    /**
     * Hiển thị giỏ hàng
     */
    public function index()
    {
        $cart = session()->get('cart', []);
        return view('cart.index', compact('cart'));
    }

    /**
     * Thêm sản phẩm vào giỏ hàng
     */
    public function add(Request $request, Product $product)
    {
        $cart = session()->get('cart', []);
        $quantity = (int) $request->input('quantity', 1);
        if ($quantity < 1) {
            $quantity = 1;
        }

        // Xử lý phân loại (size / kích cỡ)
        $variant = $request->input('variant');
        if (empty($variant)) {
            if ($product->variants && $product->variants->count() > 0) {
                $variant = 'Chưa chọn phân loại';
            } else {
                $variant = 'Tiêu chuẩn';
            }
        }

        // Tạo key phân biệt sản phẩm cùng loại khác variant trong giỏ
        $cartKey = $product->id . ($variant ? '_' . md5($variant) : '');

        $mainImg = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset('storage/' . $product->image)) : ($product->images->first() ? (str_starts_with($product->images->first()->image_path, 'http') ? $product->images->first()->image_path : asset('storage/' . $product->images->first()->image_path)) : null);

        // Lấy giá theo variant nếu có
        $itemPrice = $product->price;
        if ($variant !== 'Chưa chọn phân loại' && $variant !== 'Tiêu chuẩn') {
            $matchedVariant = $product->variants->firstWhere('size', $variant);
            if ($matchedVariant && $matchedVariant->price) {
                $itemPrice = $matchedVariant->price;
            }
        }

        if (isset($cart[$cartKey])) {
            $cart[$cartKey]['quantity'] += $quantity;
        } else {
            $cart[$cartKey] = [
                'id'       => $product->id,
                'cart_key' => $cartKey,
                'name'     => $product->name,
                'variant'  => $variant,
                'quantity' => $quantity,
                'price'    => $itemPrice,
                'category' => $product->category->name ?? 'Trang sức',
                'sku'      => $product->sku,
                'image'    => $mainImg,
            ];
        }

        session()->put('cart', $cart);

        if ($request->ajax() || $request->wantsJson()) {
            $totalCount = array_sum(array_column($cart, 'quantity'));
            return response()->json([
                'status'     => 'success',
                'message'    => 'Đã thêm "' . $product->name . '" (' . $variant . ') vào giỏ hàng!',
                'cart_count' => $totalCount,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Sản phẩm đã được thêm vào giỏ hàng.');
    }

    /**
     * Cập nhật số lượng sản phẩm trong giỏ hàng
     */
    public function update(Request $request, $id)
    {
        if ($request->has('quantity') && (int)$request->quantity > 0) {
            $cart = session()->get('cart', []);
            if (isset($cart[$id])) {
                $cart[$id]['quantity'] = (int)$request->quantity;
                session()->put('cart', $cart);

                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json([
                        'status'     => 'success',
                        'message'    => 'Cập nhật số lượng thành công!',
                        'item_total' => number_format($cart[$id]['price'] * $cart[$id]['quantity'], 0, ',', '.') . ' đ',
                        'cart_total' => number_format(array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart)), 0, ',', '.') . ' đ',
                    ]);
                }

                return redirect()->route('cart.index')->with('success', 'Giỏ hàng đã được cập nhật!');
            }
        }

        return redirect()->route('cart.index')->with('error', 'Cập nhật thất bại!');
    }

    /**
     * Xoá sản phẩm khỏi giỏ hàng
     */
    public function remove($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Sản phẩm đã được xoá khỏi giỏ hàng.');
    }

    /**
     * Trang thanh toán (Checkout View)
     */
    public function checkout(Request $request)
    {
        $cart = session()->get('cart', []);
        $selectedIds = $request->input('selected_items', []);

        // Nếu có chọn checkbox cụ thể thì chỉ thanh toán các món được chọn
        $checkoutItems = [];
        if (!empty($selectedIds)) {
            foreach ($selectedIds as $id) {
                if (isset($cart[$id])) {
                    $checkoutItems[$id] = $cart[$id];
                }
            }
        } else {
            $checkoutItems = $cart;
        }

        $totalPrice = 0;
        foreach ($checkoutItems as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }
        $cart = $checkoutItems;

        return view('user.payment.index', compact('cart', 'totalPrice'));
    }
}
