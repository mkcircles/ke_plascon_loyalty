<?php
    namespace App\Traits;

    use App\Models\OneTimeAuth;
    use Carbon\Carbon;
    use Illuminate\Http\JsonResponse;
    use Illuminate\Support\Facades\Http;

    trait HelperTrait{
        //Validate token
        public function validateToken($headers) : JsonResponse{
            //Get the token from the headers
            $token = $headers['authorization'][0];
            //Check if the token exists
            if(!$token){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Token not found',
                    'data' => null,
                ]);
            }
            $token = explode(' ', $token);
            //Check if the token[1] exists
            if(!isset($token[1])){
                return response()->json([
                    'status' => 'error',
                    'message' => 'Token not found',
                    'data' => null,
                ]);
            }
            $token = $token[1];

            //Get the token from the database
            $token = OneTimeAuth::where('auth_token', $token)
                ->where('auth_token_status', 'active')
                ->first();
            //Check if the token exists
            if ($token) {
                //Check if the token is expired
                if ($token->auth_token_expiry < Carbon::now()) {
                    //Delete the token
                    $token->delete();
                    //Return error
                    return response()->json([
                        'status' => 'error',
                        'message' => 'Token expired',
                        'data' => null,
                    ]);
                } else {
                    //Return success
                    return response()->json([
                        'status' => 'success',
                        'message' => 'Token validated',
                        'data' => $token,
                    ]);
                }
            } else {
                //Return error
                return response()->json([
                    'status' => 'error',
                    'message' => 'Token invalid',
                    'data' => null,
                ]);
            }
        }


        public function formatPhoneNumber(float|int|string $int)
        {
            //check if number starts with 0 and length is 10 characters and replace with 256
            if (strlen($int) == 10 && substr($int, 0, 1) == '0') {
                return '256' . substr($int, 1);
            }
            //check if number starts with 7 and length is 9 characters preppend a 256
            if (strlen($int) == 9 && substr($int, 0, 1) == '7') {
                return '256' . $int;
            }
            //check if number starts with 256 and length is 12 characters
            if (strlen($int) == 12 && substr($int, 0, 3) == '256') {
                return $int;
            }
            return $int;

        }

        public function getEtheroneToken()
        {
            //print_r("Current Token: ".cache()->has('ether_token'));
            //Check if token is in cache
            if (cache()->has('ether_token')) {
                return cache('ether_token');
            }else{
                //Get new token
                $token = $this->generateEtheroneToken();
                //Store token in cache
                cache(['ether_token' => $token], now()->addMinutes(2));
                //print_r("Created Token: ".cache('ether_token'));
                return $token;
            }
        }
        private function generateEtheroneToken()
        {
            $clientId = env('ETHERONE_APP_KEY');
            $clientSecret = env('ETHERONE_APP_SECRET');

            $data = [
                'appKey' => $clientId,
                'appSecret' => $clientSecret
            ];
            $headers = [
                'Content-Type: application/json',
            ];
            $response = Http::withHeaders($headers)->post(env('ETHERONE_API_URL').'authenticate', $data);
            $response = json_decode($response);
            print_r($response);
            return 'Bearer '.$response->access_token;
        }
    }
