<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GHNService
{
    protected string $baseUrl;
    protected string $token;
    protected int $shopId;

    public function __construct()
    {
        $this->baseUrl = config('services.ghn.base_url') ?? 'https://dev-online-gateway.ghn.vn/shiip/public-api';
        $this->token = (string) (config('services.ghn.token') ?? '');
        $this->shopId = (int) config('services.ghn.shop_id', 0);
    }

    protected function client()
    {
        return Http::baseUrl($this->baseUrl)
            ->withOptions([
                'verify' => filter_var(config('services.ghn.verify_ssl', false), FILTER_VALIDATE_BOOLEAN),
            ])
            ->acceptJson()
            ->timeout(15)
            ->withHeaders([
                'Token'        => $this->token,
                'ShopId'       => $this->shopId,
                'Content-Type' => 'application/json',
            ]);
    }

    public function hasValidToken(): bool
    {
        return !empty($this->token) && !str_contains($this->token, '*');
    }

    /**
     * Lấy danh sách Tỉnh / Thành phố
     */
    public function getProvinces(): array
    {
        if (!$this->hasValidToken()) {
            return ['code' => 401, 'message' => 'GHN token chưa được cấu hình hoặc là token mẫu.', 'data' => null];
        }
        return $this->get('/master-data/province');
    }

    /**
     * Lấy danh sách Quận / Huyện theo Tỉnh
     */
    public function getDistricts(int $provinceId): array
    {
        if (!$this->hasValidToken()) {
            return ['code' => 401, 'message' => 'GHN token chưa được cấu hình hoặc là token mẫu.', 'data' => null];
        }
        return $this->get('/master-data/district', [
            'province_id' => $provinceId,
        ]);
    }

    /**
     * Lấy danh sách Phường / Xã theo Quận
     */
    public function getWards(int $districtId): array
    {
        if (!$this->hasValidToken()) {
            return ['code' => 401, 'message' => 'GHN token chưa được cấu hình hoặc là token mẫu.', 'data' => null];
        }
        return $this->get('/master-data/ward', [
            'district_id' => $districtId,
        ]);
    }

    /**
     * Tính phí giao hàng GHN
     */
    public function calculateFee(array $params): array
    {
        return $this->post('/v2/shipping-order/fee', array_merge([
            'shop_id' => $this->shopId,
        ], $params));
    }

    /**
     * Tạo đơn giao hàng GHN
     */
    public function createOrder(array $orderData): array
    {
        return $this->post('/v2/shipping-order/create', array_merge([
            'shop_id' => $this->shopId,
        ], $orderData));
    }

    /**
     * Hủy đơn hàng GHN
     */
    public function cancelOrder(array $orderCodes): array
    {
        return $this->post('/v2/switch-status/cancel', [
            'order_codes' => $orderCodes,
            'shop_id'     => $this->shopId,
        ]);
    }

    /**
     * Thông số đóng gói tiêu chuẩn
     */
    public function packageParameters(int $weight = 200): array
    {
        return [
            'service_type_id' => 2,
            'weight'          => $weight > 0 ? $weight : 200,
            'length'          => 15,
            'width'           => 15,
            'height'          => 10,
        ];
    }

    /**
     * Khối lượng mặc định sản phẩm (gram)
     */
    public function productWeight(): int
    {
        return (int) config('services.ghn.default_weight', 200);
    }

    protected function get(string $uri, array $query = []): array
    {
        try {
            $response = $this->client()->get($uri, $query);

            if (!$response->successful()) {
                Log::warning('GHN GET request failed', [
                    'uri'    => $uri,
                    'status' => $response->status(),
                    'body'   => $response->json(),
                ]);

                return ['code' => $response->status(), 'message' => 'GHN API request failed.', 'data' => null];
            }

            return $response->json() ?? ['code' => -1, 'message' => 'GHN returned an empty response.'];
        } catch (ConnectionException $exception) {
            Log::error('Unable to connect to GHN', ['uri' => $uri, 'error' => $exception->getMessage()]);
            return ['code' => -1, 'message' => 'Unable to connect to GHN.'];
        } catch (\Throwable $exception) {
            Log::error('GHN Exception', ['uri' => $uri, 'error' => $exception->getMessage()]);
            return ['code' => -1, 'message' => $exception->getMessage()];
        }
    }

    protected function post(string $uri, array $payload): array
    {
        try {
            $response = $this->client()->post($uri, $payload);

            if (!$response->successful()) {
                Log::warning('GHN POST request failed', [
                    'uri'    => $uri,
                    'status' => $response->status(),
                    'body'   => $response->json(),
                ]);

                return ['code' => $response->status(), 'message' => 'GHN API request failed.', 'data' => null];
            }

            return $response->json() ?? ['code' => -1, 'message' => 'GHN returned an empty response.'];
        } catch (ConnectionException $exception) {
            Log::error('Unable to connect to GHN', ['uri' => $uri, 'error' => $exception->getMessage()]);
            return ['code' => -1, 'message' => 'Unable to connect to GHN.'];
        } catch (\Throwable $exception) {
            Log::error('GHN Exception', ['uri' => $uri, 'error' => $exception->getMessage()]);
            return ['code' => -1, 'message' => $exception->getMessage()];
        }
    }
}
