<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\OneTimeAuth;
use App\Models\OutMessage;
use App\Models\Wallet;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PainterSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $painters = json_decode(file_get_contents(database_path('seeders/Files/painters.json')));

        foreach ($painters as $painter) {

            if ($painter->Contact == null) {
                continue;
            }

            $contacts = explode('/', $painter->Contact);

            foreach ($contacts as $contact) {
                $phone = $this->formatPhoneNumber($contact);
                if ($phone === false) {
                    continue;
                }
                //Check if the customer exists
                if (Customer::where('msisdn', $phone)->exists()) {
                    $this->command->info($painter->Name . ' => Customer already exists: => ' . $phone);
                    continue;
                }

                $otp = rand(11111, 99999);
                $customer_reg = Customer::create([
                    'name' => $painter->Name,
                    'msisdn' => $phone,
                    'location' => $painter->District,
                    'district' => $painter->District,
                    'group' => $painter->Group,
                    'password' => bcrypt($otp),
                    'status' => 'approved',
                    'approved_by' => null,
                    'otp' => $otp,
                ]);

                //Create customer wallet
                $wallet = Wallet::create([
                    'user_reference' => $customer_reg->id,
                    'wallet_category' => 'customer',
                    'wallet_identifier' => $phone,
                    'wallet_balance' => 0,
                    'accessible_balance' => 0,
                    'status' => 'active',
                ]);


                //Save OTP in One Time Password table
                $reg = OneTimeAuth::create([
                    'phone' => $wallet->wallet_identifier,
                    'otp' => $otp,
                    'status' => 'new',
                    'auth_token' => md5($otp . $wallet->wallet_identifier),
                    'auth_token_expiry' => Carbon::now()->addDays(3),
                    'auth_token_status' => 'pending',
                ]);

                //SEND OTP SMS TO CUSTOMER
                $outMessage = OutMessage::create([
                    'message' => 'Welcome to Kansai Plascon Loyalty Program. Please enter the following code: ' . $otp . ' to complete your registration',
                    'to' => $phone,
                    'in_message_id' => (int) (microtime(true) * 1000),
                    'status' => 'Pending',
                ]);
            }





        }
    }

    public function formatPhoneNumber($phone)
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);

        if (strlen($phone) < 9) {
            return false;
        }
        if (strpos($phone, '0') === 0) {
            $phone = '256' . substr($phone, 1);
        }
        if (strpos($phone, '256') !== 0) {
            $phone = '256' . $phone;
        }
        if (strlen($phone) !== 12) {
            $phone = '256' . substr($phone, 1);
        }


        return $phone;
    }
}
