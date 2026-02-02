<?php
namespace App\Services;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
class ZohoService
{
    public function storeAccount(array $account)
    {
        $accessToken = $this->getAccessToken();
        $validator = Validator::make($account, [
            'name' => 'required|string|max:255',
            'website' => 'sometimes|nullable|url',
            'phone' => 'sometimes|nullable|string',
        ]);

        if ($validator->fails()) {
            return [
                'status' => 'error',
                'errors' => $validator->errors()
            ];
        }

        $validated = $validator->validated();
        $data = [
            'Account_Name' => $validated['name'],
        ];

        if (!empty($validated['website'])) {
            $data['Website'] = $validated['website'];
        }

        if (!empty($validated['phone']) ) {
            $data['Phone'] = $validated['phone'];
        }
        $payload = [
            'data' => [$data],
        ];
        $response = Http::withToken($accessToken)
            ->post(env('ZOHO_BASE_URL') . '/Accounts', $payload);
        if ($response->successful()) {
            return [
                'status' => 'success',
                'zoho' => $response->json()
            ];
        }

        return [
            'status' => 'error',
            'zoho' => $response->json()
        ];
    }
    public function storeDeals(array $deals, string $accountId)
    {
        $accessToken = $this->getAccessToken();
        $zohoDeals = [];

        foreach ($deals as $deal) {
            $validator = Validator::make($deal, [
                'name' => 'required|string|max:255',
                'stage' => 'required|string',
                'closing_date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return [
                    'status' => 'error',
                    'errors' => $validator->errors()
                ];
            }

            $validated = $validator->validated();

            $zohoDeals[] = [
                'Deal_Name' => $validated['name'],
                'Stage' => $validated['stage'],
                'Closing_Date' => $validated['closing_date'],
                'Account_Name' => [
                    'id' => $accountId
                ]
            ];
        }
        $payload = [
            'data' => $zohoDeals
        ];
        $response = Http::withToken($accessToken)
            ->post(env('ZOHO_BASE_URL') . '/Deals', $payload);
        return $response->successful()
            ? ['status' => 'success', 'zoho' => $response->json()]
            : ['status' => 'error', 'zoho' => $response->json()];
    }

    public function getAccessToken(): ?string
    {
        $response = Http::asForm()->post(env('ZOHO_OAUTH_URL'), [
            'refresh_token' => env('ZOHO_REFRESH_TOKEN'),
            'client_id' => env('ZOHO_CLIENT_ID'),
            'client_secret' => env('ZOHO_CLIENT_SECRET'),
            'grant_type' => 'refresh_token',
        ]);
        if (!$response->successful() || !isset($response['access_token'])) {
            throw new \Exception('Failed to get Zoho access token');
        }

        return $response['access_token'];

        return null;
    }
}
