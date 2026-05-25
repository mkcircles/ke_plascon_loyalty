<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use App\Models\Code;
use App\Models\Customer;
use App\Models\InMessage;
use App\Models\Product;
use App\Models\Trained;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AggregationController extends BaseController
{
    //
    function DashboardSummaries()
    {
        $summary = [];
        $painterSummary = [];
        $painterSummary['total'] = number_format(Customer::count());
        $painterSummary['trained'] = number_format(Trained::count());
        $painterSummary['trained_areas'] = number_format(DB::table('traineds')->distinct()->count('district'));
        $painterSummary['painter_areas'] = number_format(DB::table('customers')->distinct()->count('district'));


        array_push($summary, $painterSummary);

        $programSummary = [];
        $programSummary['products'] = number_format(Product::count());
        $programSummary['codes'] = number_format(Code::count());
        $programSummary['redeemed'] = number_format(Code::where('status', true)->count());
        $programSummary['inmessages'] = number_format(InMessage::count());

        array_push($summary, $programSummary);

        //Create array of dates for the last 7 days
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $dates[] = date('Y-m-d', strtotime('-' . $i . ' days'));
        }

        $summaryData = [];
        foreach ($dates as $date) {
            $dateData = [];
            $dateData['dates'] = $date;
            $dateData['inmessages'] = InMessage::whereDate('created_at', $date)->count();
            $dateData['valid'] = InMessage::where('status', 'valid')->whereDate('created_at', $date)->count();
            $dateData['registrations'] = Customer::whereDate('created_at', $date)->count();

            array_push($summaryData, $dateData);
        }
        $summary['datesData'] = $summaryData;
        //Select distinct district values in customers and count number of occurances
        $districts = Customer::select('district')->where('district', '!=', '')->distinct()->get();

        $districtData = [];
        foreach ($districts as $district) {
            $count = Customer::where('district', $district->district)->count();
            array_push($districtData, ['district' => $district->district, 'count' => $count]);
        }
        $summary['districtData'] = $districtData;

        return $this->sendResponse($summary, 'Codes retrieved successfully.');

    }
}
