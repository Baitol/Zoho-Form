<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ZohoService;
class ZohoController extends Controller
{
    private $zohoService;
    public function __construct(ZohoService $zohoService)
    {
        $this->zohoService = $zohoService;
    }
    public function submitForm(Request $request)
    {

        $account = $this->zohoService->storeAccount($request->account);

        if ($account['status'] === 'error') {
            return response()->json($account, 422);
        }

        // 🔹 Забираємо Account ID з Zoho
        $accountId = $account['zoho']['data'][0]['details']['id'];
        $deals = $this->zohoService->storeDeals(
            $request->input('deals', []),
            $accountId
        );

        return response()->json([
            'account' => $account,
            'deals' => $deals
        ]);
    }
}
