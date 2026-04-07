<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\GatewayPayment;
use App\Models\Payment;

class PaymentSeeder extends Seeder
{
    private const int INSERTING_COUNT = 16;
    private const string CONFIGS_NAMESPACE = 'App\Http\Services\Gateways\Config\\';

    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $users = User::all();
        $gateways = [];

        foreach (config("gateway") as $key => $config) {
            $className = self::CONFIGS_NAMESPACE . ucfirst($key);
            $gateways[] = new $className;
        }

        foreach ($gateways as $gateway) {
            $gatewayId = $gateway->getId();

            for ($i = 0; $i <= self::INSERTING_COUNT; $i++) {
                $gatewayPaymentId = rand(1, 1000000);
                $payment = rand(1, 100);
                $gatewayName = $gateway->getName();

                GatewayPayment::create([
                    'payment_id' => $gatewayPaymentId,
                    'status' => GatewayPayment::STATUSES[$gatewayName][0],
                    'amount' => $payment,
                    'amount_paid' => $payment,
                    'status_updated_at' => now(),
                    'gateway' => $gatewayName,
                ]);

                Payment::create([
                    'payment_id' => $gatewayPaymentId,
                    'merchant_id' => $gatewayId,
                    'status' => GatewayPayment::STATUSES[$gatewayName][0],
                    'amount' => $payment,
                    'amount_paid' => $payment,
                    'status_updated_at' => now(),
                    'gateway' => $gatewayName,
                    'user_id' => $users->random()->id,
                ]);
            }
        }
    }
}
