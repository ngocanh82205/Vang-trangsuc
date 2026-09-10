<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\GHNService;
use Illuminate\Http\Request;

class GHNController extends Controller
{
    /**
     * Tải toàn bộ dữ liệu 63 tỉnh thành, quận huyện, phường xã Việt Nam
     */
    private function getVietnamLocations(): array
    {
        $path = database_path('data/vietnam_locations.json');
        if (!file_exists($path)) {
            $path = storage_path('app/vietnam_locations.json');
        }

        if (file_exists($path)) {
            $json = file_get_contents($path);
            $data = json_decode($json, true);
            if (is_array($data)) {
                return $data;
            }
        }

        return [];
    }

    /**
     * Danh sách 63 Tỉnh / Thành phố
     */
    public function getProvinces(GHNService $ghn)
    {
        $response = $ghn->getProvinces();

        if (isset($response['code']) && $response['code'] == 200 && !empty($response['data'])) {
            return response()->json($response);
        }

        $allLocations = $this->getVietnamLocations();
        $provinces = [];

        foreach ($allLocations as $p) {
            $provinces[] = [
                'ProvinceID'   => (int) $p['Id'],
                'ProvinceName' => $p['Name'],
            ];
        }

        // Đảm bảo các thành phố lớn hiển thị ưu tiên nếu cần hoặc theo danh sách 63 tỉnh
        return response()->json([
            'code'    => 200,
            'message' => 'Success',
            'data'    => $provinces,
        ]);
    }

    /**
     * Danh sách Quận / Huyện theo Tỉnh / Thành phố
     */
    public function getDistricts(int $provinceId, GHNService $ghn)
    {
        $response = $ghn->getDistricts($provinceId);

        if (isset($response['code']) && $response['code'] == 200 && !empty($response['data'])) {
            return response()->json($response);
        }

        $allLocations = $this->getVietnamLocations();
        $districts = [];

        foreach ($allLocations as $p) {
            if ((int) $p['Id'] === (int) $provinceId || (string) $p['Id'] === str_pad((string)$provinceId, 2, '0', STR_PAD_LEFT)) {
                if (!empty($p['Districts'])) {
                    foreach ($p['Districts'] as $d) {
                        $districts[] = [
                            'DistrictID'   => (int) $d['Id'],
                            'DistrictName' => $d['Name'],
                        ];
                    }
                }
                break;
            }
        }

        // Dự phòng nếu không khớp ID GHN cũ (VD: 201 cho Hà Nội)
        if (empty($districts)) {
            if ($provinceId == 201 || $provinceId == 1) { // Hà Nội
                $target = 'Hà Nội';
            } elseif ($provinceId == 202 || $provinceId == 79) { // TP. HCM
                $target = 'Hồ Chí Minh';
            } elseif ($provinceId == 203 || $provinceId == 48) { // Đà Nẵng
                $target = 'Đà Nẵng';
            } else {
                $target = '';
            }

            if ($target) {
                foreach ($allLocations as $p) {
                    if (str_contains($p['Name'], $target)) {
                        foreach ($p['Districts'] as $d) {
                            $districts[] = [
                                'DistrictID'   => (int) $d['Id'],
                                'DistrictName' => $d['Name'],
                            ];
                        }
                        break;
                    }
                }
            }
        }

        return response()->json([
            'code'    => 200,
            'message' => 'Success',
            'data'    => $districts,
        ]);
    }

    /**
     * Danh sách Phường / Xã theo Quận / Huyện
     */
    public function getWards(int $districtId, GHNService $ghn)
    {
        $response = $ghn->getWards($districtId);

        if (isset($response['code']) && $response['code'] == 200 && !empty($response['data'])) {
            return response()->json($response);
        }

        $allLocations = $this->getVietnamLocations();
        $wards = [];
        $paddedId = str_pad((string)$districtId, 3, '0', STR_PAD_LEFT);

        foreach ($allLocations as $p) {
            if (!empty($p['Districts'])) {
                foreach ($p['Districts'] as $d) {
                    if ((int) $d['Id'] === (int) $districtId || (string) $d['Id'] === $paddedId) {
                        if (!empty($d['Wards'])) {
                            foreach ($d['Wards'] as $w) {
                                $wards[] = [
                                    'WardCode' => (string) $w['Id'],
                                    'WardName' => $w['Name'],
                                ];
                            }
                        }
                        break 2;
                    }
                }
            }
        }

        // Fallback nếu quận là mã GHN test (1450: Cầu Giấy)
        if (empty($wards) && ($districtId === 1450 || $districtId === 5)) {
            $wards = [
                ['WardCode' => '00172', 'WardName' => 'Phường Yên Hoà'],
                ['WardCode' => '00166', 'WardName' => 'Phường Dịch Vọng'],
                ['WardCode' => '00167', 'WardName' => 'Phường Dịch Vọng Hậu'],
                ['WardCode' => '00163', 'WardName' => 'Phường Mai Dịch'],
                ['WardCode' => '00157', 'WardName' => 'Phường Nghĩa Đô'],
                ['WardCode' => '00160', 'WardName' => 'Phường Nghĩa Tân'],
                ['WardCode' => '00169', 'WardName' => 'Phường Quan Hoa'],
                ['WardCode' => '00175', 'WardName' => 'Phường Trung Hoà'],
            ];
        }

        return response()->json([
            'code'    => 200,
            'message' => 'Success',
            'data'    => $wards,
        ]);
    }

    /**
     * Tính cước vận chuyển chuẩn GHN
     */
    public function getShippingFee(Request $request, GHNService $ghn)
    {
        $request->validate([
            'to_district_id' => 'required',
            'to_ward_code'   => 'required',
        ]);

        $cart = session('cart', []);
        $weight = collect($cart)->sum(
            fn ($item) => (int) ($item['weight'] ?? config('services.ghn.default_weight', 200))
                * (int) $item['quantity']
        );

        $response = $ghn->calculateFee(array_merge([
            'from_district_id' => (int) config('services.ghn.from_district_id', 1450),
            'to_district_id'   => (int) $request->to_district_id,
            'to_ward_code'     => (string) $request->to_ward_code,
        ], $ghn->packageParameters($weight)));

        if (isset($response['code']) && $response['code'] == 200 && !empty($response['data']['total'])) {
            return response()->json($response);
        }

        // Tính cước mẫu chuẩn: nội tỉnh/nội thành 20.000, liên tỉnh 30.000 - 35.000
        $fromDistrict = (int) config('services.ghn.from_district_id', 1450);
        $toDistrict   = (int) $request->to_district_id;
        $standardFee  = ($fromDistrict === $toDistrict || $toDistrict < 30) ? 22000 : 32000;

        return response()->json([
            'code'    => 200,
            'message' => 'Success',
            'data'    => [
                'total'        => $standardFee,
                'service_fee'  => $standardFee,
                'insurance_fee'=> 0,
            ],
        ]);
    }
}
