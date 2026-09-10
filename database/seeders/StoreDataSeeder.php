<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;

class StoreDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. DANH MỤC CHA (Parent Categories)
        $parentBangGia = Category::firstOrCreate(['name' => 'Bảng giá vàng, bạc'], ['parent_id' => null]);
        $parentTichLuy = Category::firstOrCreate(['name' => 'Sản phẩm tích lũy'], ['parent_id' => null]);
        $parentTrangSuc = Category::firstOrCreate(['name' => 'Trang sức'], ['parent_id' => null]);
        $parentDauTu   = Category::firstOrCreate(['name' => 'Đầu tư tích lũy'], ['parent_id' => null]);
        $parentTinTuc  = Category::firstOrCreate(['name' => 'Tin tức & Kiến thức'], ['parent_id' => null]);

        // 2. DANH MỤC CON (Child Categories)

        // 2.1 Con thuộc "Trang sức"
        $catNhan       = Category::firstOrCreate(['name' => 'Nhẫn', 'parent_id' => $parentTrangSuc->id]);
        $catDayChuyen  = Category::firstOrCreate(['name' => 'Dây chuyền', 'parent_id' => $parentTrangSuc->id]);
        $catVongTay    = Category::firstOrCreate(['name' => 'Vòng tay', 'parent_id' => $parentTrangSuc->id]);
        $catBongTai    = Category::firstOrCreate(['name' => 'Bông tai', 'parent_id' => $parentTrangSuc->id]);
        $catLacChan    = Category::firstOrCreate(['name' => 'Lắc chân', 'parent_id' => $parentTrangSuc->id]);
        $catMatDay     = Category::firstOrCreate(['name' => 'Mặt dây chuyền', 'parent_id' => $parentTrangSuc->id]);

        // 2.2 Con thuộc "Sản phẩm tích lũy" -> Vàng tích luỹ & Bạc tích luỹ
        $catVangTichLuy = Category::firstOrCreate(['name' => 'Vàng tích luỹ', 'parent_id' => $parentTichLuy->id]);
        $catBacTichLuy  = Category::firstOrCreate(['name' => 'Bạc tích lũy', 'parent_id' => $parentTichLuy->id]);

        // Các phân loại chi tiết tích lũy
        $catNhanTronEpVi = Category::firstOrCreate(['name' => 'Nhẫn tròn ép vỉ Kim Gia Bảo', 'parent_id' => $catVangTichLuy->id]);
        $catDongVang     = Category::firstOrCreate(['name' => 'Đồng vàng Kim Gia Bảo Hoa Sen', 'parent_id' => $catVangTichLuy->id]);
        $catTuQuy        = Category::firstOrCreate(['name' => 'Kim Gia Bảo Tứ Quý Thịnh Vượng', 'parent_id' => $catVangTichLuy->id]);
        $catNganGiaBao   = Category::firstOrCreate(['name' => 'Ngân Gia Bảo Tứ Quý', 'parent_id' => $catBacTichLuy->id]);

        // 3. SẢN PHẨM MẪU (Products)
        $products = [
            [
                'cat_id' => $catNhan->id,
                'sku' => 'NH0001',
                'name' => 'Nhẫn vàng 18K đính đá',
                'material' => 'Vàng 18K',
                'weight' => 1.200,
                'gemstone' => 'Kim cương',
                'description' => 'Nhẫn nữ thiết kế đơn giản, đính 1 viên kim cương nhỏ.',
                'price' => 8500000,
                'stock' => 12,
                'image' => 'products/Y56QUJCuENmEPo5E1L8uRPPXlp2DmdNTGPZRGyzc.png',
                'sizes' => [
                    ['size' => 'Size 9 (15.5mm)', 'sku' => 'NH0001-S9', 'price' => null, 'stock' => 3],
                    ['size' => 'Size 10 (15.9mm)', 'sku' => 'NH0001-S10', 'price' => null, 'stock' => 4],
                    ['size' => 'Size 11 (16.2mm)', 'sku' => 'NH0001-S11', 'price' => null, 'stock' => 3],
                    ['size' => 'Size 12 (16.5mm)', 'sku' => 'NH0001-S12', 'price' => null, 'stock' => 2],
                ],
                'gallery' => [
                    'products/2spk2LArwWreBv80kSlQ7ioQc5Jj7iclrMsJHnZq.jpg',
                    'products/3LAAP44tgVmjqlQam2RTL0x0D1IKtdSNFmy4EeoO.jpg',
                ]
            ],
            [
                'cat_id' => $catNhanTronEpVi->id,
                'sku' => 'TL0001',
                'name' => 'Nhẫn tròn trơn ép vỉ Kim Gia Bảo 999.9',
                'material' => 'Vàng 24K',
                'weight' => 1.000,
                'gemstone' => null,
                'description' => 'Vàng tích lũy ép vỉ tiêu chuẩn chất lượng cao, dễ dàng mua bán tích trữ.',
                'price' => 7850000,
                'stock' => 50,
                'image' => 'products/3LAAP44tgVmjqlQam2RTL0x0D1IKtdSNFmy4EeoO.jpg',
                'sizes' => [
                    ['size' => '0.5 Chỉ', 'sku' => 'TL0001-05C', 'price' => 3950000, 'stock' => 20],
                    ['size' => '1.0 Chỉ', 'sku' => 'TL0001-10C', 'price' => 7850000, 'stock' => 20],
                    ['size' => '2.0 Chỉ', 'sku' => 'TL0001-20C', 'price' => 15700000, 'stock' => 10],
                ],
                'gallery' => [
                    'products/8GZOmJ0YIvwMtLO8iaPRCXlHdZmV4Xd2aZPFxRLc.jpg',
                ]
            ],
            [
                'cat_id' => $catNhan->id,
                'sku' => 'NH0002',
                'name' => 'Nhẫn cưới vàng 24K trơn',
                'material' => 'Vàng 24K',
                'weight' => 2.000,
                'gemstone' => null,
                'description' => 'Nhẫn cưới trơn, phù hợp cả nam và nữ.',
                'price' => 15200000,
                'stock' => 8,
                'image' => 'products/3LAAP44tgVmjqlQam2RTL0x0D1IKtdSNFmy4EeoO.jpg',
                'sizes' => [
                    ['size' => 'Size 11 (16.2mm)', 'sku' => 'NH0002-S11', 'price' => null, 'stock' => 2],
                    ['size' => 'Size 13 (16.8mm)', 'sku' => 'NH0002-S13', 'price' => null, 'stock' => 3],
                    ['size' => 'Size 16 (17.8mm)', 'sku' => 'NH0002-S16', 'price' => null, 'stock' => 3],
                ],
                'gallery' => [
                    'products/8GZOmJ0YIvwMtLO8iaPRCXlHdZmV4Xd2aZPFxRLc.jpg',
                ]
            ],
            [
                'cat_id' => $catNhan->id,
                'sku' => 'NH0003',
                'name' => 'Nhẫn bạc đính đá Ruby',
                'material' => 'Bạc',
                'weight' => 1.500,
                'gemstone' => 'Ruby',
                'description' => 'Nhẫn bạc phong cách trẻ trung, đá Ruby đỏ nổi bật.',
                'price' => 950000,
                'stock' => 3,
                'image' => 'products/8GZOmJ0YIvwMtLO8iaPRCXlHdZmV4Xd2aZPFxRLc.jpg',
                'sizes' => [
                    ['size' => 'Size 10 (15.9mm)', 'sku' => 'NH0003-S10', 'price' => null, 'stock' => 2],
                    ['size' => 'Size 12 (16.5mm)', 'sku' => 'NH0003-S12', 'price' => null, 'stock' => 1],
                ],
                'gallery' => [
                    'products/CMbbK3ZSK1UaCpQ71M5b6ht2z7j7Ms5ydhZaN1vc.jpg',
                ]
            ],
            [
                'cat_id' => $catDayChuyen->id,
                'sku' => 'DC0001',
                'name' => 'Dây chuyền vàng 18K mặt trái tim',
                'material' => 'Vàng 18K',
                'weight' => 3.500,
                'gemstone' => null,
                'description' => 'Dây chuyền thanh mảnh, mặt hình trái tim.',
                'price' => 12800000,
                'stock' => 15,
                'image' => 'products/CMbbK3ZSK1UaCpQ71M5b6ht2z7j7Ms5ydhZaN1vc.jpg',
                'sizes' => [
                    ['size' => 'Dài 42cm', 'sku' => 'DC0001-42', 'price' => null, 'stock' => 8],
                    ['size' => 'Dài 45cm', 'sku' => 'DC0001-45', 'price' => 13200000, 'stock' => 7],
                ],
                'gallery' => [
                    'products/cXb9FRfz3NGn69QOpLIgkfJ4oJTfd4hjtEiqF8GD.jpg',
                ]
            ],
            [
                'cat_id' => $catDayChuyen->id,
                'sku' => 'DC0002',
                'name' => 'Dây chuyền vàng 24K truyền thống',
                'material' => 'Vàng 24K',
                'weight' => 5.000,
                'gemstone' => null,
                'description' => 'Dây chuyền bản to, kiểu truyền thống.',
                'price' => 38000000,
                'stock' => 4,
                'image' => 'products/cXb9FRfz3NGn69QOpLIgkfJ4oJTfd4hjtEiqF8GD.jpg',
                'sizes' => [
                    ['size' => 'Dài 45cm (5 Chỉ)', 'sku' => 'DC0002-5C', 'price' => null, 'stock' => 4],
                ],
                'gallery' => [
                    'products/o8kWfszZNho6qrR0oZfE2X7frkDM36RIHglJmZ7r.jpg',
                ]
            ],
            [
                'cat_id' => $catVongTay->id,
                'sku' => 'VT0001',
                'name' => 'Vòng tay vàng 18K bản trơn',
                'material' => 'Vàng 18K',
                'weight' => 2.800,
                'gemstone' => null,
                'description' => 'Vòng tay nữ, bản trơn bóng.',
                'price' => 10500000,
                'stock' => 20,
                'image' => 'products/NS3e0vED7On1hQP1AZbgqs9q7asGfQAxemluaZ7w.jpg',
                'sizes' => [
                    ['size' => 'Size 15cm', 'sku' => 'VT0001-15', 'price' => null, 'stock' => 6],
                    ['size' => 'Size 16cm', 'sku' => 'VT0001-16', 'price' => null, 'stock' => 8],
                    ['size' => 'Size 17cm', 'sku' => 'VT0001-17', 'price' => null, 'stock' => 6],
                ],
                'gallery' => [
                    'products/OiegBw8CpYK0stGARYVIJYYWm3MkOe9o2imTOjBt.jpg',
                ]
            ],
            [
                'cat_id' => $catVongTay->id,
                'sku' => 'VT0002',
                'name' => 'Vòng tay bạch kim cao cấp',
                'material' => 'Bạch kim',
                'weight' => 4.200,
                'gemstone' => 'Kim cương',
                'description' => 'Vòng tay bạch kim đính dải kim cương nhỏ.',
                'price' => 45000000,
                'stock' => 2,
                'image' => 'products/o8kWfszZNho6qrR0oZfE2X7frkDM36RIHglJmZ7r.jpg',
                'sizes' => [
                    ['size' => 'Size 16cm', 'sku' => 'VT0002-16', 'price' => null, 'stock' => 2],
                ],
                'gallery' => [
                    'products/Pg2UBHMjpR4OBKkAr81Doofqvz4KOOfNmGIZVyDg.jpg',
                ]
            ],
            [
                'cat_id' => $catBongTai->id,
                'sku' => 'BT0001',
                'name' => 'Bông tai vàng 14K đính ngọc trai',
                'material' => 'Vàng 14K',
                'weight' => 0.800,
                'gemstone' => 'Ngọc trai',
                'description' => 'Bông tai nhỏ xinh, đính ngọc trai tự nhiên.',
                'price' => 4200000,
                'stock' => 30,
                'image' => 'products/OiegBw8CpYK0stGARYVIJYYWm3MkOe9o2imTOjBt.jpg',
                'sizes' => [],
                'gallery' => [
                    'products/pwYVZMee7gGmCtJE83ziiJqelBHfOrWRhbPTLZwQ.webp',
                ]
            ],
            [
                'cat_id' => $catBongTai->id,
                'sku' => 'BT0002',
                'name' => 'Bông tai bạc đính đá CZ',
                'material' => 'Bạc',
                'weight' => 0.500,
                'gemstone' => 'Đá CZ',
                'description' => 'Bông tai bạc phong cách hiện đại.',
                'price' => 650000,
                'stock' => 1,
                'image' => 'products/Pg2UBHMjpR4OBKkAr81Doofqvz4KOOfNmGIZVyDg.jpg',
                'sizes' => [],
                'gallery' => []
            ],
            [
                'cat_id' => $catLacChan->id,
                'sku' => 'LC0001',
                'name' => 'Lắc chân vàng 10K chuông nhỏ',
                'material' => 'Vàng 10K',
                'weight' => 1.000,
                'gemstone' => null,
                'description' => 'Lắc chân đính chuông nhỏ, phong cách dễ thương.',
                'price' => 3100000,
                'stock' => 0,
                'image' => 'products/pwYVZMee7gGmCtJE83ziiJqelBHfOrWRhbPTLZwQ.webp',
                'sizes' => [],
                'gallery' => []
            ],
            [
                'cat_id' => $catMatDay->id,
                'sku' => 'MD0001',
                'name' => 'Mặt dây chuyền vàng 18K hình hoa',
                'material' => 'Vàng 18K',
                'weight' => 1.100,
                'gemstone' => 'Sapphire',
                'description' => 'Mặt dây chuyền hình hoa, đính đá Sapphire xanh.',
                'price' => 6800000,
                'stock' => 6,
                'image' => 'products/RxBUNl4JVQcHpREX4jgFGbYJ5m4Vq8gJ0UdNSu2V.jpg',
                'sizes' => [],
                'gallery' => [
                    'products/wI0vIFMf9QjVGyBxKkeQtHUkvOugg6cHPUwN9JwW.webp',
                ]
            ],
        ];

        foreach ($products as $p) {
            $product = Product::updateOrCreate(
                ['sku' => $p['sku']],
                [
                    'category_id' => $p['cat_id'],
                    'name'        => $p['name'],
                    'material'    => $p['material'],
                    'weight'      => $p['weight'],
                    'gemstone'    => $p['gemstone'],
                    'description' => $p['description'],
                    'price'       => $p['price'],
                    'stock'       => $p['stock'],
                    'image'       => $p['image'],
                ]
            );

            if (!empty($p['sizes'])) {
                foreach ($p['sizes'] as $sz) {
                    ProductVariant::updateOrCreate(
                        ['product_id' => $product->id, 'size' => $sz['size']],
                        [
                            'sku'   => $sz['sku'],
                            'price' => $sz['price'],
                            'stock' => $sz['stock'],
                        ]
                    );
                }
            }

            if (!empty($p['gallery'])) {
                $sort = 1;
                foreach ($p['gallery'] as $imgUrl) {
                    ProductImage::updateOrCreate(
                        ['product_id' => $product->id, 'image_path' => $imgUrl],
                        ['sort_order' => $sort++]
                    );
                }
            }
        }
    }
}
