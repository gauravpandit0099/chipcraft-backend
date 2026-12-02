<?php

namespace App\Http\Controllers\Api\User;

use App\Helpers\ResponseHelper;
use App\Http\Controllers\Controller;
use App\Http\Requests\User\StoreProductReviewRequest;
use App\Services\User\UserDashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserDashboardController extends Controller
{
    /* inject public storefront service */
    public function __construct(private UserDashboardService $storefrontService)
    {
    }

    /* return public storefront home data */
    public function home(): JsonResponse
    {
        try {
            $data = $this->storefrontService->getHomeData();
            return ResponseHelper::success($data, 'Storefront home loaded');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 500);
        }
    }

    /* return paginated public products */
    public function products(Request $request): JsonResponse
    {
        try {
            $data = $this->storefrontService->getProducts($request->only(['search', 'category', 'in_stock', 'per_page']));
            return ResponseHelper::success($data, 'Products loaded');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 500);
        }
    }

    /* return public product detail */
    public function productDetail(int $id): JsonResponse
    {
        try {
            $data = $this->storefrontService->getProductDetail($id);
            if (!$data) {
                return ResponseHelper::error('Product not found', 404);
            }
            return ResponseHelper::success($data, 'Product detail loaded');
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 500);
        }
    }

    /* store customer rating and review */
    public function storeReview(StoreProductReviewRequest $request, int $id): JsonResponse
    {
        try {
            $review = $this->storefrontService->addReview($id, $request->user()->id, $request->validated());
            if (!$review) {
                return ResponseHelper::error('Product not found', 404);
            }
            return ResponseHelper::success($review, 'Review submitted successfully', 201);
        } catch (\Exception $e) {
            return ResponseHelper::error($e->getMessage(), 500);
        }
    }
}